@use('App\Services\Game')

@php
    [$players, $host, $link] = [$room->seatedPlayers()->get(), null, route('play', ['locale' => $room->locale])];
@endphp

<x-plates>
    <x-slot:top>
        <x-site-header sound />

        <div class="px-[max(1.5rem,env(safe-area-inset-left),env(safe-area-inset-right))] pt-6 pb-7 short:pt-3 short:pb-5 lg:my-auto lg:px-10">
            @if ($room->phase_ends_at)
                <h1 class="font-bold">{{ __('The game starts in') }}</h1>
                <p wire:key="clock-{{ $room->phase_ends_at->timestamp }}" wire:ignore x-data="countdown({{ $milliseconds }})" role="timer" class="text-7xl leading-none font-black tabular-nums lg:text-9xl">
                    <span x-text="left">{{ (int) ceil($milliseconds / 1000) }}</span><span class="sr-only"> {{ __('seconds left') }}</span>
                </p>
            @else
                <h1 class="text-4xl leading-none title lg:text-7xl">{{ __('Looking for players') }}</h1>
                <p class="mt-2">{{ __('The game starts once :count people are here.', ['count' => Game::MIN_PLAYERS]) }}</p>
                <button type="button" x-show="navigator.share || navigator.clipboard" class="btn mt-4 w-full max-w-md short:mt-3" x-on:click="share('{{ $link }}')">
                    <span x-show="! copied">{{ __('Invite someone') }}</span>
                    <span x-show="copied" x-cloak>{{ __('Link copied') }}</span>
                </button>
            @endif
        </div>
    </x-slot:top>

    @include('game.seats')
    <x-field-error for="start" />
    @include('game.seat')
</x-plates>
