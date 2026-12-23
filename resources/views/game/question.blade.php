<div class="shrink-0">
    <div class="relative mt-9">
        <p
            wire:ignore
            x-data="countdown({{ $milliseconds }})"
            x-bind:class="{ 'is-urgent': left <= 10 }"
            x-bind:style="{ '--left': left / 60 }"
            role="timer"
            class="clock absolute -top-9 left-1/2 z-10 -ml-7.5"
        >
            <span x-text="left">{{ (int) ceil($milliseconds / 1000) }}</span><span class="sr-only"> {{ __('seconds left') }}</span>
        </p>
        <div class="panel px-5 pt-8 pb-8 lg:px-8 lg:pt-10 lg:pb-9">
            <x-prompt :text="$round->question->prompt" :fill="$fill ?? null" :live="$live ?? null" lang="{{ $room->locale }}" />
        </div>
    </div>

    @if ($room->current_round === $room->round_count)
        <p class="alert mt-2 text-center">{{ __('Last round. Points count double.') }}</p>
    @endif
</div>
