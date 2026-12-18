@php
    $winners = $room->players()->where('score', $room->players()->max('score'))->get();
@endphp

<x-plates drawing>
    <x-slot:top>
        <x-site-header sound />
        <x-plate-title>
            <span class="normal-case">{{ $winners->pluck('nickname')->join(', ') }}</span>
            <x-slot:note>{{ $winners->count() === 1 ? __('Won the game.') : __('Won the game together.') }}</x-slot:note>
        </x-plate-title>

        {{-- The winners stand on the line where the sheet begins, the red circle rising behind them. --}}
        <div class="relative mt-auto flex items-end justify-center gap-3 px-6 pt-6">
            <x-shape kind="circle" class="settle absolute top-0 right-[calc(50%-4rem)] size-[min(13rem,30dvh)]" style="--from: -48px 0" />
            @foreach ($winners as $winner)
                <x-bird :bird="$winner->bird" class="relative aspect-square bg-blue" style="width: min(10rem, 24dvh, {{ intdiv(80, $winners->count()) }}vw)" />
            @endforeach
        </div>
    </x-slot:top>

    @include('game.scores', ['points' => []])

    @if ($room->is_public)
        <a href="{{ route('play', ['locale' => $room->locale]) }}" class="btn btn-primary mt-8">{{ __('Play again') }}</a>
    @elseif ($room->host()->is($player))
        <button type="button" wire:click="playAgain" class="btn btn-primary mt-8 w-full">{{ __('Play again') }}</button>
    @else
        <p class="mt-8 text-xl font-semibold">{{ __('Waiting for :name to start another game.', ['name' => $room->host()->nickname]) }}</p>
    @endif

    @include('game.seat')
</x-plates>
