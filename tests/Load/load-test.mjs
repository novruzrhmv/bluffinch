// Plays whole private games the way phones do: real page loads, Livewire requests, the 20 s safety tick,
// the countdown tick and one live-push connection per player. Needs Node 22 or newer and no packages.
//
//   node tests/Load/load-test.mjs --url=https://example.com --ws=wss://example.com --key=<REVERB_APP_KEY>
//
// One address may open 20 rooms an hour, so a second run within the hour needs `php artisan cache:clear` on the
// server. The server needs at least --rounds approved questions in English.

import { parseArgs } from 'node:util';

const { values: options } = parseArgs({
    options: {
        url: { type: 'string' },
        ws: { type: 'string' },
        key: { type: 'string' },
        rooms: { type: 'string', default: '20' },
        players: { type: 'string', default: '12' },
        rounds: { type: 'string', default: '3' },
        minutes: { type: 'string', default: '20' },
        p95: { type: 'string', default: '1000' },
    },
});

if (!options.url || !options.ws || !options.key) {
    console.error('Usage: node tests/Load/load-test.mjs --url=https://host --ws=wss://host --key=REVERB_APP_KEY [--rooms=20]');
    process.exit(2);
}

const sleep = (ms) => new Promise((resolve) => setTimeout(resolve, ms));
const between = (min, max) => min + Math.random() * (max - min);
const decode = (text) => text.replace(/&quot;/g, '"').replace(/&#0?39;/g, "'").replace(/&lt;/g, '<').replace(/&gt;/g, '>').replace(/&amp;/g, '&');

const timings = {};
const failures = {};
const sockets = { open: 0, peak: 0, dropped: 0 };

function record(kind, ms, status) {
    (timings[kind] ??= []).push(ms);

    if (status !== 'ok' && (status === 'network' || status >= 400)) {
        failures[`${kind} ${status}`] = (failures[`${kind} ${status}`] ?? 0) + 1;
    }
}

class Phone {
    cookies = new Map();
    queue = Promise.resolve();
    timers = [];
    acted = null;
    stage = '';

    constructor(name) {
        this.name = name;
        this.finished = new Promise((resolve) => (this.finish = resolve));
    }

    async request(path, init, kind) {
        const started = performance.now();
        const cookie = [...this.cookies].map(([name, value]) => `${name}=${value}`).join('; ');
        let response;

        try {
            response = await fetch(new URL(path, options.url), { ...init, redirect: 'manual', headers: { ...init.headers, cookie } });
        } catch (error) {
            record(kind, performance.now() - started, 'network');
            throw error;
        }

        for (const line of response.headers.getSetCookie()) {
            const pair = line.split(';')[0];
            this.cookies.set(pair.slice(0, pair.indexOf('=')), pair.slice(pair.indexOf('=') + 1));
        }

        record(kind, performance.now() - started, response.status);

        return response;
    }

    async open(path) {
        let response = await this.request(path, {}, 'page');

        while (response.status >= 300 && response.status < 400) {
            path = new URL(response.headers.get('location'), options.url).pathname;
            response = await this.request(path, {}, 'page');
        }

        const html = await response.text();

        if (!response.ok) {
            throw new Error(`${this.name}: ${path} answered ${response.status}`);
        }

        this.path = path;
        this.csrf = html.match(/data-csrf="([^"]+)"/)[1];
        this.updateUri = decode(html.match(/data-update-uri="([^"]+)"/)[1]);
        this.snapshot = decode(html.match(/wire:snapshot="([^"]+)"/)[1]);
        this.read(html);
    }

    /** Livewire sends one request at a time per component, so a phone does too. */
    call(method, updates = {}) {
        this.queue = this.queue.then(() => this.send(method, updates)).catch((error) => console.error(this.name, method, error.message));

        return this.queue;
    }

    async send(method, updates) {
        const body = { _token: this.csrf, components: [{ snapshot: this.snapshot, updates, calls: [{ method, params: [], metadata: {} }] }] };
        const response = await this.request(this.updateUri, {
            method: 'POST',
            headers: { 'content-type': 'application/json', 'x-livewire': '1' },
            body: JSON.stringify(body),
        }, method);

        if (!response.ok) {
            return;
        }

        const [component] = (await response.json()).components;
        this.snapshot = component.snapshot;

        if (component.effects?.redirect) {
            await this.open(new URL(component.effects.redirect, options.url).pathname);
        } else if (component.effects?.html) {
            this.read(component.effects.html);
        }
    }

    read(html) {
        this.channel = html.match(/room\('([^']+)'\)/)?.[1] ?? this.channel;
        this.seated = Number(html.match(/data-seated="(\d+)"/)?.[1] ?? this.seated);
        this.options = [...html.matchAll(/<input type="radio" name="position" value="(\d+)"([^>]*)>/g)]
            .filter((match) => !match[2].includes('disabled'))
            .map((match) => Number(match[1]));

        const stage = html.match(/data-stage="([^"]+)"/)?.[1];

        if (stage && stage !== this.stage) {
            this.stage = stage;
            this.arrive(stage, Number(html.match(/countdown\((\d+)/)?.[1] ?? 0));
        }
    }

    arrive(stage, countdown) {
        const phase = stage.split('-')[1];

        if (countdown > 0) {
            this.later(countdown + 300, () => this.call('tick'));
        }

        if (phase === 'writing' && this.acted !== stage) {
            this.acted = stage;
            this.later(between(5000, 30000), () => this.call('write', { answer: `bot fake ${Math.random().toString(36).slice(2, 10)}` }));
        } else if (phase === 'picking' && this.acted !== stage) {
            this.acted = stage;
            this.later(between(3000, 12000), () => this.call('pick', { position: this.options[Math.floor(Math.random() * this.options.length)] }));
        } else if (phase === 'finished') {
            this.stop();
        }
    }

    later(ms, action) {
        this.timers.push(setTimeout(action, ms));
    }

    connect() {
        this.socket = new WebSocket(`${options.ws}/app/${options.key}?protocol=7&client=js&version=8.4.0&flash=false`, {
            headers: { origin: new URL(options.url).origin },
        });
        this.socket.onopen = () => (sockets.peak = Math.max(sockets.peak, ++sockets.open));
        this.socket.onclose = () => {
            sockets.open--;
            this.done || sockets.dropped++;
        };
        this.socket.onmessage = ({ data }) => {
            const message = JSON.parse(data);

            if (message.event === 'pusher:connection_established') {
                this.socket.send(JSON.stringify({ event: 'pusher:subscribe', data: { channel: `room.${this.channel}` } }));
            } else if (message.event === 'pusher:ping') {
                this.socket.send(JSON.stringify({ event: 'pusher:pong', data: {} }));
            } else if (message.event === 'pusher_internal:subscription_succeeded') {
                this.subscribed = true;
            } else if (message.event === 'moved') {
                this.moved(JSON.parse(message.data));
            }
        };
        this.timers.push(setInterval(() => this.call('tick'), 20000));
    }

    /** The same rule as room.js: reload only for another stage, a lobby change or a change in seats. */
    moved(progress) {
        const isSameStage = `${progress.game}-${progress.phase}-${progress.round}` === this.stage;

        if (!isSameStage || progress.phase === 'lobby' || progress.seated !== this.seated) {
            this.call('$refresh');
        }
    }

    stop() {
        this.done = true;
        this.timers.forEach((timer) => clearTimeout(timer) || clearInterval(timer));
        this.socket?.close();
        this.finish();
    }
}

async function playRoom(number) {
    const host = new Phone(`Host ${number}`);
    await host.open('/start');
    await host.call('open', { nickname: host.name, rounds: Number(options.rounds), locale: 'en' });
    const code = host.path.match(/\/r\/(\w+)/)?.[1];

    if (!code) {
        throw new Error(`room ${number} did not open: ${JSON.stringify(failures)}`);
    }

    const guests = Array.from({ length: Number(options.players) - 1 }, (_, index) => new Phone(`Bird ${number}-${index + 2}`));
    await Promise.all(guests.map(async (guest) => {
        await sleep(between(0, 5000));
        await guest.open(`/r/${code}`);
        await guest.call('join', { nickname: guest.name });
    }));

    const phones = [host, ...guests];
    phones.forEach((phone) => phone.connect());

    while (!phones.every((phone) => phone.subscribed)) {
        await sleep(200);
    }

    await host.call('start');
    await Promise.all(phones.map((phone) => phone.finished));
}

const percentile = (values, share) => values.toSorted((a, b) => a - b)[Math.min(values.length - 1, Math.floor(values.length * share))];
const started = Date.now();
let finishedRooms = 0;

const games = Array.from({ length: Number(options.rooms) }, async (_, index) => {
    await sleep(index * 1500);
    await playRoom(index + 1);
    finishedRooms++;
    console.log(`room ${index + 1} finished after ${Math.round((Date.now() - started) / 1000)} s`);
});

const deadline = sleep(Number(options.minutes) * 60000).then(() => 'deadline');
const outcome = await Promise.race([Promise.allSettled(games), deadline]);

if (outcome === 'deadline') {
    console.log(`stopped after ${options.minutes} minutes`);
} else {
    outcome.filter((result) => result.status === 'rejected').forEach((result) => console.log('failed:', result.reason.message));
}

const all = Object.values(timings).flat();
console.log(`\nrooms finished: ${finishedRooms} of ${options.rooms}`);
console.log(`live connections at peak: ${sockets.peak}, dropped mid-game: ${sockets.dropped}`);
console.log(`requests: ${all.length}, failed: ${JSON.stringify(failures)}`);
console.log('milliseconds          count   median      p95      max');

for (const [kind, values] of Object.entries(timings)) {
    console.log(`${kind.padEnd(20)}${String(values.length).padStart(7)}${percentile(values, 0.5).toFixed(0).padStart(9)}${percentile(values, 0.95).toFixed(0).padStart(9)}${Math.max(...values).toFixed(0).padStart(9)}`);
}

const passed = finishedRooms === Number(options.rooms) && Object.keys(failures).length === 0 && sockets.dropped === 0
    && percentile(all, 0.95) <= Number(options.p95);
console.log(passed ? '\nPASSED' : '\nFAILED');
process.exit(passed ? 0 : 1);
