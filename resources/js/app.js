import { play } from './sounds';

window.sounds = { play };

navigator.serviceWorker?.register('/sw.js');

const showSound = () => {
    for (const button of document.querySelectorAll('[data-sound]')) {
        button.setAttribute('aria-pressed', localStorage.getItem('sound') === 'on');
    }
};

showSound();

// One listener for the whole page, so it also serves buttons that Livewire adds later.
document.addEventListener('click', ({ target }) => {
    const opener = target.closest('[data-opens]');

    if (opener) {
        opener.closest('dialog')?.close();
        document.getElementById(opener.dataset.opens).showModal();
    }

    // The dialog itself is only hit when the tap lands beside its content.
    if (target.matches('dialog') || target.closest('[data-closes]')) {
        target.closest('dialog').close();
    }

    if (target.closest('[data-sound]')) {
        localStorage.setItem('sound', localStorage.getItem('sound') === 'on' ? 'off' : 'on');
        showSound();
        play('switch');
    }

    target.closest('[data-egg]')?.classList.toggle('is-open');
});
