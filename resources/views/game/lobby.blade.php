@use('App\Services\Game')

@php
    [$players, $host, $link] = [$room->seatedPlayers()->get(), $room->host(), route('room', $room->code)];
@endphp

<x-plates>
    <x-slot:top>
        <x-site-header sound />

        <div class="px-[max(1.5rem,env(safe-area-inset-left),env(safe-area-inset-right))] pt-7 pb-7 short:pt-3 short:pb-5 lg:my-auto lg:px-10">
            <h1 class="text-xl font-semibold lowercase">{{ __('Room code') }}</h1>
            <div class="mt-3">
                @include('game.code')
            </div>
            <p class="mt-4 text-base break-all select-all">{{ Str::after($link, '://') }}</p>
            <button type="button" x-show="navigator.share || navigator.clipboard" class="btn mt-3 w-full max-w-md" x-on:click="share('{{ $link }}')">
                <span x-show="! copied">{{ __('Share the link') }}</span>
                <span x-show="copied" x-cloak>{{ __('Link copied') }}</span>
            </button>
        </div>
    </x-slot:top>

    @include('game.seats')

    @include('game.how-to-play')

    @include('game.seat')

    <div class="action-bar mt-2">
        @if ($host->isNot($player))
            <p class="text-xl font-semibold">{{ __('Waiting for :name to start.', ['name' => $host->nickname]) }}</p>
        @elseif ($players->count() < Game::MIN_PLAYERS)
            <p id="start-note" class="text-base">{{ __('You need at least :count players.', ['count' => Game::MIN_PLAYERS]) }}</p>
            <button type="button" wire:key="start-closed" disabled aria-describedby="start-note" class="btn mt-2 w-full">{{ __('Start the game') }}</button>
        @else
            <button type="button" wire:key="start-open" wire:click="start" class="btn btn-primary w-full">{{ __('Start the game') }}</button>
        @endif
        <x-field-error for="start" />
    </div>
</x-plates>
