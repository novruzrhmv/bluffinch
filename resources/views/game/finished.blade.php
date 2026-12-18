@php
    $winners = $room->players()->where('score', $room->players()->max('score'))->pluck('nickname');
@endphp

<x-plates>
    <x-slot:top>
        <x-site-header />
        <x-plate-title>
            {{ $winners->join(', ') }}
            <x-slot:note>{{ $winners->count() === 1 ? __('Won the game.') : __('Won the game together.') }}</x-slot:note>
        </x-plate-title>
    </x-slot:top>

    @include('game.scores', ['points' => []])

    @if ($room->is_public)
        <a href="{{ route('play', ['locale' => $room->locale]) }}" class="btn btn-primary mt-7">{{ __('Play again') }}</a>
    @elseif ($room->host()->is($player))
        <button type="button" wire:click="playAgain" class="btn btn-primary mt-7 w-full">{{ __('Play again') }}</button>
    @else
        <p class="mt-7 text-xl font-bold">{{ __('Waiting for :name to start another game.', ['name' => $room->host()->nickname]) }}</p>
    @endif

    @include('game.seat')
</x-plates>
