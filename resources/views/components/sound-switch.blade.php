<button
    type="button"
    wire:ignore
    x-data="{ on: localStorage.getItem('sound') === 'on' }"
    x-on:click="on = ! on; localStorage.setItem('sound', on ? 'on' : 'off'); sounds.play('switch')"
    x-bind:aria-pressed="on"
    aria-pressed="false"
    {{ $attributes->class('min-h-11 cursor-pointer rounded-lg px-3 font-bold transition-colors ease-settle hover:bg-ink/25 aria-pressed:bg-mist aria-pressed:text-ink') }}
>{{ __('Sound') }}</button>
