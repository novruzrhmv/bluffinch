@use('App\Services\Game')

@php
    [$players, $host, $link] = [$room->seatedPlayers()->get(), null, route('play', ['locale' => $room->locale])];
@endphp

<x-plates>
    <x-slot:top>
        <x-site-header sound />

        <div class="px-[max(1.5rem,env(safe-area-inset-left),env(safe-area-inset-right))] pt-7 pb-7 short:pt-3 short:pb-5 lg:my-auto lg:px-10">
            @if ($room->phase_ends_at)
                <h1 class="text-xl font-semibold lowercase">{{ __('The game starts in') }}</h1>
                <p wire:key="clock-{{ $room->phase_ends_at->timestamp }}" wire:ignore x-data="countdown({{ $milliseconds }})" role="timer" class="mt-3 grid size-[min(9rem,32vw)] place-items-center rounded-full bg-red pt-[0.12em] text-6xl leading-none font-semibold text-sheet tabular-nums lg:size-56 lg:text-9xl">
                    <span x-text="left">{{ (int) ceil($milliseconds / 1000) }}</span><span class="sr-only"> {{ __('seconds left') }}</span>
                </p>
            @else
                <h1 class="text-5xl leading-[0.9] title lg:text-8xl">{{ __('Looking for players') }}</h1>
                <p class="mt-3">{{ __('The game starts once :count people are here.', ['count' => Game::MIN_PLAYERS]) }}</p>
                <button type="button" x-show="navigator.share || navigator.clipboard" class="btn mt-4 w-full max-w-md short:mt-3" x-on:click="share('{{ $link }}')">
                    <span x-show="! copied">{{ __('Invite someone') }}</span>
                    <span x-show="copied" x-cloak>{{ __('Link copied') }}</span>
                </button>
            @endif
        </div>
    </x-slot:top>

    @include('game.seats')
    <x-field-error for="start" />
    @include('game.how-to-play')
    @include('game.seat')
</x-plates>
