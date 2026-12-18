import './echo';

document.addEventListener('alpine:init', () => {
    Alpine.data('room', (channel) => ({
        ready: [],
        copied: false,
        heardStage: null,

        wakeLock: null,

        init() {
            Echo.channel(`room.${channel}`).listen('.moved', (progress) => this.moved(progress));
            this.stayAwake();
        },

        destroy() {
            Echo.leave(`room.${channel}`);
            this.wakeLock?.release();
        },

        /** A phone that dims mid-round drops the player out of the game. The lock ends when the tab is hidden, so it is asked for again on return. */
        async stayAwake() {
            if (document.visibilityState === 'visible') {
                this.wakeLock = await navigator.wakeLock?.request('screen').catch(() => null);
            }
        },

        moved(progress) {
            const { stage, seated } = this.$root.dataset;
            const isSameStage = `${progress.game}-${progress.phase}-${progress.round}` === stage;

            // Pushes can arrive late. One about another phase says nothing about this one.
            this.ready = isSameStage ? progress.ready : [];

            if (!isSameStage || progress.phase === 'lobby' || progress.seated !== Number(seated)) {
                this.$wire.$refresh();
            }
        },

        /** Each new screen replaces the old one, so keyboard and screen reader users are taken to what is new. */
        arrive(screen) {
            scrollTo({ top: 0, behavior: 'instant' });
            screen.querySelector('[tabindex="-1"]').focus({ preventScroll: true });

            // A screen also comes back when the player is ready. Only a new stage makes a sound.
            const { stage } = this.$root.dataset;

            if (stage !== this.heardStage) {
                this.heardStage = stage;
                const tune = { writing: 'question', picking: 'pick', finished: 'finish' }[stage.split('-')[1]];
                tune && sounds.play(tune);
            }
        },

        revealed(event) {
            if (!event.target.matches('.reveal-step')) {
                return;
            }

            event.target.scrollIntoView({ block: 'nearest' });

            // A phone that reconnects mid-reveal opens with earlier steps already shown. Those stay quiet.
            if (event.elapsedTime < 0.5 && event.target.dataset.answer) {
                sounds.play(event.target.dataset.answer);
            }
        },

        async share(url) {
            if (navigator.share) {
                return navigator.share({ url }).catch(() => {});
            }

            await navigator.clipboard?.writeText(url);
            this.copied = Boolean(navigator.clipboard);
            setTimeout(() => (this.copied = false), 2000);
        },
    }));

    /** Readiness only grows within a stage, so the list from the render and the pushed one are joined. */
    Alpine.data('waiting', (players, readyAtRender, me, locale, messages) => ({
        isReady(id, ready) {
            return readyAtRender.includes(id) || ready.includes(id);
        },

        note(ready) {
            const names = players.filter(({ id }) => id !== me && !this.isReady(id, ready)).map(({ name }) => name);

            if (names.length > 0) {
                return messages.waiting.replace(':names', new Intl.ListFormat(locale, { type: 'conjunction' }).format(names));
            }

            return this.isReady(me, ready) ? '' : messages.rest;
        },
    }));

    // The clock shows zero a second early, so an answer sent at "1" still reaches the server before its deadline.
    const MARGIN = 1000;

    Alpine.data('countdown', (milliseconds, ticks = true) => ({
        left: Math.max(0, Math.ceil((milliseconds - MARGIN) / 1000)),
        timer: null,

        init() {
            const endsAt = Date.now() + milliseconds;
            let nextReportAt = endsAt;

            this.timer = setInterval(async () => {
                const left = Math.max(0, Math.ceil((endsAt - MARGIN - Date.now()) / 1000));

                if (ticks && left !== this.left && left > 0 && left <= 5) {
                    sounds.play('tick');
                }

                this.left = left;

                if (Date.now() >= nextReportAt) {
                    nextReportAt = Infinity;
                    await this.$wire.tick().catch(() => {});
                    nextReportAt = Date.now() + 1500;
                }
            }, 250);
        },

        destroy() {
            clearInterval(this.timer);
        },
    }));
});
