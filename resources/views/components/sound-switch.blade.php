<button
    type="button"
    wire:ignore
    x-data="{ on: localStorage.getItem('sound') === 'on' }"
    x-on:click="on = ! on; localStorage.setItem('sound', on ? 'on' : 'off'); sounds.play('switch')"
    x-bind:aria-pressed="on"
    aria-pressed="false"
    {{ $attributes->class('min-h-11 cursor-pointer border-2 border-ink px-2.5 font-semibold lowercase transition-colors ease-straight hover:border-ink aria-pressed:bg-ink aria-pressed:text-sheet') }}
>{{ __('Sound') }}</button>
