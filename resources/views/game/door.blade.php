@use('App\Enums\Phase')

@php
    $seatId = session("seats.{$room->id}");
@endphp

<x-plates>
    <x-slot:top>
        <x-site-header />
        <x-plate-title shape="square">
            {{ $room->is_public ? __('Public game') : __('Room :code', ['code' => $room->code]) }}
            @if (! $room->is_public && $host = $room->host())
                <x-slot:note>{{ __('Host: :name.', ['name' => $host->nickname]) }}</x-slot:note>
            @endif
        </x-plate-title>
    </x-slot:top>

    @if ($room->is_public)
        <p class="text-3xl leading-tight font-medium tracking-[-0.02em]">
            @if ($seatId === null)
                {{ __('Seats in public games are given out one by one.') }}
            @elseif ($room->players()->whereKey($seatId)->exists())
                {{ __('Other players reported you, so you are out of this game.') }}
            @else
                {{ __('You were away for a while, so your seat was freed.') }}
            @endif
        </p>
        <a href="{{ route('play', ['locale' => $room->locale]) }}" class="btn btn-primary mt-6">{{ __('Find a game') }}</a>
    @elseif ($seatId !== null)
        <p class="text-3xl leading-tight font-medium tracking-[-0.02em]">{{ __('The host removed you from this room.') }}</p>
        <a href="{{ route('home') }}" class="btn mt-6">{{ __('Back to the start') }}</a>
    @elseif ($room->phase === Phase::Lobby)
        @php($seated = $room->seatedPlayers()->get())

        <p>{{ __('Already here: :names.', ['names' => $seated->pluck('nickname')->join(', ')]) }}</p>
        <ul class="mt-3 flex flex-wrap gap-1.5" aria-hidden="true">
            @foreach ($seated as $seat)
                <li wire:key="door-{{ $seat->id }}"><x-bird :bird="$seat->bird" class="size-10 bg-blue" /></li>
            @endforeach
        </ul>
        <p class="mt-3 text-base text-graphite">{{ __(':count rounds. Questions: :language.', ['count' => $room->round_count, 'language' => config("app.locales.{$room->locale}")]) }}</p>

        <form wire:submit="join" class="mt-7 grid gap-5">
            <x-nickname-field />
            <button class="btn btn-primary">{{ __('Take a seat') }}</button>
        </form>
    @else
        <p class="text-3xl leading-tight font-medium tracking-[-0.02em]">{{ __('This game has already started.') }}</p>
        <a href="{{ route('home') }}" class="btn mt-6">{{ __('Back to the start') }}</a>
    @endif
</x-plates>
