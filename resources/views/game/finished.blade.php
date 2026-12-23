@php
    $winners = $room->players()->where('score', $room->players()->max('score'))->get();
    // Units of the 390 wide board. Five or more tied winners share two rows of small eggs.
    $eggSize = $winners->count() > 4 ? 78 : min(290, intdiv(400, $winners->count()));
@endphp

<div class="flex flex-1 flex-col lg:grid lg:flex-none lg:grid-cols-2 lg:gap-x-14 lg:pt-6">
    <div class="flex min-h-[62dvh] flex-col text-center lg:h-[78dvh]">
        <h1 tabindex="-1" class="title relative z-10 pt-3 text-5xl">{{ $winners->pluck('nickname')->join(', ') }}</h1>
        <p class="relative z-10 mt-1 text-xl font-extrabold">{{ $winners->count() === 1 ? __('Won the game.') : __('Won the game together.') }}</p>

        <x-stage>
            <span class="rays"></span>
            <x-art name="plinth" class="plinth" />
            <div class="inset-x-[6%] bottom-[calc(var(--u)*128)] flex flex-wrap-reverse items-end justify-center" style="--egg: calc(var(--u) * {{ $eggSize }})">
                @foreach ($winners as $winner)
                    <x-nest :bird="$winner->bird" mood="happy" shell="gold" :lid="false" class="mx-[calc(var(--egg)*-0.14)]" />
                @endforeach
            </div>
        </x-stage>
    </div>

    <div class="relative z-10 lg:self-center">
        @include('game.scores', ['points' => []])

        <div class="action-bar">
            @if ($room->is_public)
                <a href="{{ route('play', ['locale' => $room->locale]) }}" class="btn btn-primary">{{ __('Play again') }}</a>
            @elseif ($room->host()->is($player))
                <button type="button" wire:click="playAgain" class="btn btn-primary">{{ __('Play again') }}</button>
            @else
                <p class="pt-1 text-center text-xl font-extrabold">{{ __('Waiting for :name to start another game.', ['name' => $room->host()->nickname]) }}</p>
            @endif
        </div>
    </div>
</div>
