@use('App\Enums\Phase')

@php($isReveal = $room->phase === Phase::Reveal)

<div @class([
    'px-[max(1.5rem,env(safe-area-inset-left),env(safe-area-inset-right))] pt-[max(1.25rem,env(safe-area-inset-top))] lg:px-10',
    'pb-7 short:pb-5 lg:my-auto' => ! $isReveal,
    'flex h-full flex-col' => $isReveal,
])>
    <div class="flex items-end justify-between gap-4">
        <div class="flex items-center gap-1">
            {{-- One point per round: done in ink, this one as the red circle, the rest still open. --}}
            <p class="sr-only">{{ __('Round :number of :count', ['number' => $room->current_round, 'count' => $room->round_count]) }}</p>
            <ol class="mr-2 flex flex-wrap items-center gap-1.5" aria-hidden="true">
                @for ($number = 1; $number <= $room->round_count; $number++)
                    <li @class([
                        'size-3 lg:size-4',
                        'bg-ink' => $number < $room->current_round,
                        'size-4 rounded-full bg-red lg:size-5' => $number === $room->current_round,
                        'border-2 border-ink' => $number > $room->current_round,
                    ])></li>
                @endfor
            </ol>
            <x-sound-switch class="text-base" />
        </div>

        <p
            wire:ignore
            x-data="countdown({{ $milliseconds }}, {{ $isReveal ? 'false' : 'true' }})"
            x-bind:class="{ 'is-urgent': left <= 10 }"
            role="timer"
            @class(['timer -mb-1 text-5xl leading-none font-semibold tabular-nums short:text-4xl', 'sr-only' => $isReveal])
        >
            <span x-text="left">{{ (int) ceil($milliseconds / 1000) }}</span><span class="sr-only"> {{ __('seconds left') }}</span>
        </p>
    </div>

    @if ($room->current_round === $room->round_count)
        <p class="alert mt-2 w-fit">{{ __('Last round. Points count double.') }}</p>
    @endif

    @if ($isReveal)
        @include('game.stage')
    @else
        <x-prompt :tabindex="$room->phase === Phase::Writing && ! $isReady ? -1 : false" :text="$round->question->prompt" lang="{{ $room->locale }}" class="mt-5 short:mt-3" />
        <div aria-hidden="true" class="mt-10 hidden h-0.5 bg-ink lg:block"></div>
    @endif
</div>
