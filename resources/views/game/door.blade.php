@use('App\Enums\Phase')

@php
    $seatId = session("seats.{$room->id}");
@endphp

<x-plates>
    <x-slot:top>
        <x-site-header />
        <x-plate-title>
            {{ $room->is_public ? __('Public game') : __('Room :code', ['code' => $room->code]) }}
            @if (! $room->is_public && $host = $room->host())
                <x-slot:note>{{ __('Host: :name.', ['name' => $host->nickname]) }}</x-slot:note>
            @endif
        </x-plate-title>
    </x-slot:top>

    @if ($room->is_public)
        <p class="text-2xl title">
            @if ($seatId === null)
                {{ __('Seats in public games are given out one by one.') }}
            @elseif ($room->players()->whereKey($seatId)->exists())
                {{ __('Other players reported you, so you are out of this game.') }}
            @else
                {{ __('You were away for a while, so your seat was freed.') }}
            @endif
        </p>
        <a href="{{ route('play', ['locale' => $room->locale]) }}" class="btn btn-primary mt-5">{{ __('Find a game') }}</a>
    @elseif ($seatId !== null)
        <p class="text-2xl title">{{ __('The host removed you from this room.') }}</p>
        <a href="{{ route('home') }}" class="btn mt-5">{{ __('Back to the start') }}</a>
    @elseif ($room->phase === Phase::Lobby)
        <form wire:submit="join" class="grid gap-5">
            <x-nickname-field />
            <button class="btn btn-primary">{{ __('Take a seat') }}</button>
        </form>
    @else
        <p class="text-2xl title">{{ __('This game has already started.') }}</p>
        <a href="{{ route('home') }}" class="btn mt-5">{{ __('Back to the start') }}</a>
    @endif
</x-plates>
