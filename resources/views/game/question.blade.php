@use('App\Enums\Phase')

@php($isReveal = $room->phase === Phase::Reveal)

<div @class([
    'px-[max(1.5rem,env(safe-area-inset-left),env(safe-area-inset-right))] pt-[max(1.25rem,env(safe-area-inset-top))] lg:px-10',
    'pb-7 short:pb-5 lg:my-auto' => ! $isReveal,
    'flex h-full flex-col' => $isReveal,
])>
    <div class="flex items-baseline justify-between gap-4">
        <div class="flex items-baseline gap-2">
            <p class="font-bold">{{ __('Round :number of :count', ['number' => $room->current_round, 'count' => $room->round_count]) }}</p>
            <x-sound-switch class="-my-2.5 text-base" />
        </div>

        <p wire:ignore x-data="countdown({{ $milliseconds }}, {{ $isReveal ? 'false' : 'true' }})" role="timer" @class(['text-4xl leading-none font-black tabular-nums', 'sr-only' => $isReveal])>
            <span x-text="left">{{ (int) ceil($milliseconds / 1000) }}</span><span class="sr-only"> {{ __('seconds left') }}</span>
        </p>
    </div>

    @if ($room->current_round === $room->round_count)
        <p class="text-base">{{ __('Last round. Points count double.') }}</p>
    @endif

    @if ($isReveal)
        @include('game.stage')
    @else
        <x-prompt :tabindex="$room->phase === Phase::Writing && ! $isReady ? -1 : false" :text="$round->question->prompt" lang="{{ $room->locale }}" class="mt-4 short:mt-3" />
    @endif
</div>
