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

    <a href="{{ route('start') }}" class="btn btn-primary mt-7">{{ __('Start a room') }}</a>
</x-plates>
