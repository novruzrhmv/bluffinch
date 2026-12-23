@use('App\Services\Game')

@php
    [$players, $host, $link] = [$room->seatedPlayers()->get(), null, route('play', ['locale' => $room->locale])];
@endphp

<div class="flex flex-1 flex-col lg:grid lg:flex-none lg:grid-cols-2 lg:gap-x-14 lg:pt-12">
    <section class="panel mt-2 px-5 pt-5 pb-7 text-center lg:mt-0 lg:self-start lg:px-8">
        @if ($room->phase_ends_at)
            <h2 class="subtitle">{{ __('The game starts in') }}</h2>
            <p wire:key="clock-{{ $room->phase_ends_at->timestamp }}" wire:ignore x-data="countdown({{ $milliseconds }})" x-bind:style="{ '--left': left / 60 }" role="timer" class="clock mx-auto mt-3 size-32 text-6xl">
                <span x-text="left">{{ (int) ceil($milliseconds / 1000) }}</span><span class="sr-only"> {{ __('seconds left') }}</span>
            </p>
        @else
            <h2 class="subtitle text-3xl">{{ __('Looking for players') }}</h2>
            <p class="mt-1 mb-3 text-balance">{{ __('The game starts once :count people are here.', ['count' => Game::MIN_PLAYERS]) }}</p>
            @include('game.share', ['label' => __('Invite someone')])
        @endif
        <x-field-error for="start" />
    </section>

    @include('game.seats')
</div>
