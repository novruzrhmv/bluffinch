@use('App\Services\Game')

@php
    [$players, $host, $link] = [$room->seatedPlayers()->get(), $room->host(), route('room', $room->code)];
@endphp

<x-plates>
    <x-slot:top>
        <x-site-header />

        <div class="px-[max(1.5rem,env(safe-area-inset-left),env(safe-area-inset-right))] pt-6 pb-7 short:pt-3 short:pb-5 lg:my-auto lg:px-10">
            <h1 class="font-bold">{{ __('Room code') }}</h1>
            <p class="text-7xl leading-none font-black tracking-[0.08em] lg:text-9xl">{{ $room->code }}</p>
            <p class="mt-3 text-base break-all select-all">{{ Str::after($link, '://') }}</p>
            <button type="button" x-show="navigator.share || navigator.clipboard" class="btn mt-4 w-full max-w-md short:mt-3" x-on:click="share('{{ $link }}')">
                <span x-show="! copied">{{ __('Share the link') }}</span>
                <span x-show="copied" x-cloak>{{ __('Link copied') }}</span>
            </button>
        </div>
    </x-slot:top>

    <h2 tabindex="-1" class="text-3xl title">{{ __(':count of :max seats taken', ['count' => $players->count(), 'max' => Game::MAX_PLAYERS]) }}</h2>

    <ul class="mt-3 grid grid-cols-2 gap-x-4 gap-y-3">
        @foreach ($players as $seated)
            <li wire:key="player-{{ $seated->id }}" class="min-w-0 leading-tight">
                <p class="truncate text-xl font-bold">{{ $seated->nickname }}</p>
                <p class="text-base">{{ $seated->bird->label() }}@if ($seated->is($player)), {{ __('you') }}@elseif ($seated->is($host)), {{ __('host') }}@endif</p>
            </li>
        @endforeach
    </ul>

    <p class="mt-6 text-base">{{ __(':count rounds. Questions: :language.', ['count' => $room->round_count, 'language' => config("app.locales.{$room->locale}")]) }}</p>

    @include('game.seat')

    <div class="action-bar mt-1">
        @if ($host->isNot($player))
            <p class="text-xl font-bold">{{ __('Waiting for :name to start.', ['name' => $host->nickname]) }}</p>
        @elseif ($players->count() < Game::MIN_PLAYERS)
            <p id="start-note" class="text-base font-bold">{{ __('You need at least :count players.', ['count' => Game::MIN_PLAYERS]) }}</p>
            <button type="button" wire:key="start-closed" disabled aria-describedby="start-note" class="btn mt-2 w-full">{{ __('Start the game') }}</button>
        @else
            <button type="button" wire:key="start-open" wire:click="start" class="btn btn-primary w-full">{{ __('Start the game') }}</button>
        @endif
        <x-field-error for="start" />
    </div>
</x-plates>
