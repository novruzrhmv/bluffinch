@use('App\Services\Game')

@php
    [$players, $host, $link] = [$room->seatedPlayers()->get(), $room->host(), route('room', $room->code)];
@endphp

<div class="flex flex-1 flex-col lg:grid lg:flex-none lg:grid-cols-2 lg:gap-x-14 lg:pt-12">
    <section class="panel mt-2 px-5 pt-4 pb-6 text-center lg:col-start-1 lg:mt-0 lg:self-start lg:px-8 lg:pt-6">
        <h2 class="leading-tight font-extrabold">{{ __('Room code') }}</h2>
        <p class="sr-only">{{ $room->code }}</p>
        <p aria-hidden="true" class="my-2 grid grid-cols-4 gap-2">
            @foreach (str_split($room->code) as $letter)
                <span class="field px-0 pt-2.5 pb-4 font-display text-5xl leading-none font-normal text-berry [--k:0.24] lg:text-7xl">{{ $letter }}</span>
            @endforeach
        </p>
        @include('game.share', ['label' => __('Share the link')])
        <p class="mt-2 text-base break-all select-all">{{ Str::after($link, '://') }}</p>
    </section>

    <div class="lg:col-start-2 lg:row-span-2 lg:row-start-1">
        @include('game.seats')
    </div>

    <div class="action-bar lg:col-start-1">
        @if ($host->isNot($player))
            <p class="pt-1 text-center text-xl font-extrabold">{{ __('Waiting for :name to start.', ['name' => $host->nickname]) }}</p>
        @elseif ($players->count() < Game::MIN_PLAYERS)
            <p id="start-note" class="mb-1.5 text-center text-base">{{ __('You need at least :count players.', ['count' => Game::MIN_PLAYERS]) }}</p>
            <button type="button" wire:key="start-closed" disabled aria-describedby="start-note" class="btn btn-primary">{{ __('Start the game') }}</button>
        @else
            <button type="button" wire:key="start-open" wire:click="start" class="btn btn-primary">{{ __('Start the game') }}</button>
        @endif
        <x-field-error for="start" />
    </div>
</div>
