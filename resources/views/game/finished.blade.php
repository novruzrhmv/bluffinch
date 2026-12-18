@php
    $winners = $room->players()->where('score', $room->players()->max('score'))->get();
@endphp

<x-plates drawing>
    <x-slot:top>
        <x-site-header sound />
        <x-plate-title>
            {{ $winners->pluck('nickname')->join(', ') }}
            <x-slot:note>{{ $winners->count() === 1 ? __('Won the game.') : __('Won the game together.') }}</x-slot:note>
        </x-plate-title>

        {{-- The winners stand on the edge of the sun plate. --}}
        <div class="mt-auto flex items-end justify-center gap-3 px-6">
            @foreach ($winners as $winner)
                <x-bird :bird="$winner->bird" class="aspect-square" style="width: min(10rem, 24dvh, {{ intdiv(80, $winners->count()) }}vw)" />
            @endforeach
        </div>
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
