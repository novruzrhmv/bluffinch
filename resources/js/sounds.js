// Every sound is made here in the browser, so the game ships no audio files. Each note: [from Hz, start s, length s, to Hz].
const tunes = {
    switch: [[880, 0, 0.07, 1320]],
    question: [[660, 0, 0.09, 990], [880, 0.12, 0.12, 1320]],
    pick: [[440, 0, 0.08, 392]],
    fake: [[190, 0, 0.05, 90], [260, 0.05, 0.16, 880]],
    truth: [[523, 0, 0.1], [659, 0.1, 0.1], [784, 0.2, 0.26]],
    tick: [[1568, 0, 0.03]],
    finish: [[523, 0, 0.1], [659, 0.1, 0.1], [784, 0.2, 0.1], [1047, 0.3, 0.36]],
};

let context;

export function play(name) {
    if (localStorage.getItem('sound') !== 'on') {
        return;
    }

    context ??= new AudioContext();

    // Before the first tap a browser keeps sound paused. Notes queued then would all play late, at once.
    if (context.state !== 'running') {
        context.resume();

        return;
    }

    const now = context.currentTime;

    for (const [from, start, length, to = from] of tunes[name]) {
        const tone = context.createOscillator();
        const volume = context.createGain();

        tone.type = 'triangle';
        tone.frequency.setValueAtTime(from, now + start);
        tone.frequency.exponentialRampToValueAtTime(to, now + start + length);
        volume.gain.setValueAtTime(0.0001, now + start);
        volume.gain.exponentialRampToValueAtTime(0.12, now + start + 0.01);
        volume.gain.exponentialRampToValueAtTime(0.0001, now + start + length);

        tone.connect(volume).connect(context.destination);
        tone.start(now + start);
        tone.stop(now + start + length + 0.02);
    }
}
