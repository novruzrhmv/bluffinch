@use('App\Enums\Bird')
@use('App\Enums\Phase')

@php
    $seatId = session("seats.{$room->id}");
@endphp

@if (! $room->is_public && $seatId === null && $room->phase === Phase::Lobby)
    @php([$seated, $host] = [$room->seatedPlayers()->get(), $room->host()])

    <form wire:submit="join" class="flex flex-1 flex-col lg:mx-auto lg:w-full lg:max-w-md lg:flex-none lg:pt-10">
        <x-page-title :bird="$host?->bird ?? Bird::Robin" mood="happy">
            {{ __('Room :code', ['code' => $room->code]) }}
            @if ($host)
                <x-slot:note>{{ __('Host: :name.', ['name' => $host->nickname]) }}</x-slot:note>
            @endif
        </x-page-title>

        <div class="panel mb-5 px-4.5 pt-4 pb-7">
            <ul class="flex flex-wrap gap-1.5" aria-hidden="true">
                @foreach ($seated as $seat)
                    <li wire:key="door-{{ $seat->id }}"><x-face :bird="$seat->bird" /></li>
                @endforeach
            </ul>
            <p class="mt-2">{{ __('Already here: :names.', ['names' => $seated->pluck('nickname')->join(', ')]) }}</p>
            <p class="mt-1 text-base">{{ __(':count rounds. Questions: :language.', ['count' => $room->round_count, 'language' => config("app.locales.{$room->locale}")]) }}</p>
        </div>

        <x-nickname-field />

        <div class="action-bar">
            <button class="btn btn-primary">{{ __('Take a seat') }}</button>
        </div>
    </form>
@else
    <div class="flex flex-1 flex-col items-center justify-center gap-6 text-center">
        <x-nest :bird="Bird::Puffin" mood="shocked" class="[--egg:min(13rem,30dvh)]" />
        <h1 tabindex="-1" class="title max-w-[18ch] text-3xl">
            @if ($room->is_public)
                @if ($seatId === null)
                    {{ __('Seats in public games are given out one by one.') }}
                @elseif ($room->players()->whereKey($seatId)->exists())
                    {{ __('Other players reported you, so you are out of this game.') }}
                @else
                    {{ __('You were away for a while, so your seat was freed.') }}
                @endif
            @elseif ($seatId !== null)
                {{ __('The host removed you from this room.') }}
            @else
                {{ __('This game has already started.') }}
            @endif
        </h1>
    </div>

    <div class="action-bar lg:mx-auto lg:w-full lg:max-w-md lg:pb-24">
        @if ($room->is_public)
            <a href="{{ route('play', ['locale' => $room->locale]) }}" class="btn btn-primary">{{ __('Find a game') }}</a>
        @else
            <a href="{{ route('home') }}" class="btn btn-primary">{{ __('Back to the start') }}</a>
        @endif
    </div>
@endif
