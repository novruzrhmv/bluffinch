@php
    $round = $room->round();
    $answers = $round->answers()->get();
@endphp

<x-plates>
    <x-slot:top>
        @include('game.question')
    </x-slot:top>

    @if ($isReady)
        <h1 tabindex="-1" class="text-3xl title">{{ __('Your pick is in.') }}</h1>
        @include('game.ready-count')
    @else
        <form wire:submit="pick">
            <fieldset class="grid gap-2">
                <legend tabindex="-1" class="mb-2 text-2xl title">{{ __('Which one is true?') }}</legend>
                @foreach ($answers as $option)
                    <label wire:key="option-{{ $option->position }}" class="option">
                        <input type="radio" name="position" value="{{ $option->position }}" wire:model="position" class="sr-only" @disabled($option->player_id === $player->id)>
                        <span class="min-w-0 break-words" lang="{{ $room->locale }}">{{ $option->shown($room->locale) }}</span>
                        @if ($option->player_id === $player->id)
                            <span class="ml-auto shrink-0 text-base font-medium">{{ __('yours') }}</span>
                        @endif
                    </label>
                @endforeach
            </fieldset>

            @unless ($room->is_public)
                <fieldset class="mt-7" aria-describedby="tag-note">
                    <legend class="text-2xl title">{{ __('Catch a liar') }}</legend>
                    <p id="tag-note" class="mt-1 text-base">{{ __('Optional. Guess who wrote one of these answers for a bonus point. If you are wrong, its author gets the point.') }}</p>

                    <label for="tagged-answer" class="mt-3 block text-base font-bold">{{ __('Answer') }}</label>
                    <select id="tagged-answer" wire:model="taggedPosition" lang="{{ $room->locale }}" class="field mt-1">
                        <option value="" lang="{{ app()->getLocale() }}">{{ __('No guess') }}</option>
                        @foreach ($answers->where('player_id', '!==', $player->id) as $option)
                            <option value="{{ $option->position }}">{{ $option->shown($room->locale) }}</option>
                        @endforeach
                    </select>

                    <label for="tagged-player" class="mt-3 block text-base font-bold">{{ __('Written by') }}</label>
                    <select id="tagged-player" wire:model="taggedPlayerId" class="field mt-1">
                        <option value="">{{ __('No guess') }}</option>
                        @foreach ($room->players()->whereKeyNot($player->id)->get() as $suspect)
                            <option value="{{ $suspect->id }}">{{ $suspect->nickname }}</option>
                        @endforeach
                    </select>
                </fieldset>
            @endunless

            <div class="action-bar mt-2">
                <x-field-error for="pick" />
                <x-field-error for="tag" />
                <button class="btn btn-primary w-full">{{ __('Lock it in') }}</button>
                @include('game.ready-count')
            </div>
        </form>
    @endif

    @include('game.seat')
</x-plates>
