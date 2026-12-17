import './echo';

document.addEventListener('alpine:init', () => {
    Alpine.data('room', (channel) => ({
        ready: 0,
        copied: false,

        init() {
            Echo.channel(`room.${channel}`).listen('.moved', (progress) => this.moved(progress));
        },

        destroy() {
            Echo.leave(`room.${channel}`);
        },

        moved(progress) {
            const { stage, seated } = this.$root.dataset;
            const isSameStage = `${progress.game}-${progress.phase}-${progress.round}` === stage;

            // Pushes can arrive late. One about another phase says nothing about this one.
            this.ready = isSameStage ? progress.ready : 0;

            if (!isSameStage || progress.phase === 'lobby' || progress.seated !== Number(seated)) {
                this.$wire.$refresh();
            }
        },

        /** Each new screen replaces the old one, so keyboard and screen reader users are taken to what is new. */
        arrive(screen) {
            scrollTo({ top: 0, behavior: 'instant' });
            screen.querySelector('[tabindex="-1"]').focus({ preventScroll: true });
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

    Alpine.data('countdown', (milliseconds) => ({
        left: Math.ceil(milliseconds / 1000),
        timer: null,

        init() {
            const endsAt = Date.now() + milliseconds;
            let nextReportAt = endsAt;

            this.timer = setInterval(async () => {
                this.left = Math.max(0, Math.ceil((endsAt - Date.now()) / 1000));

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
