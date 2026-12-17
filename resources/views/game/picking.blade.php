@php
    $round = $room->round();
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
                @foreach ($round->answers()->get() as $option)
                    <label wire:key="option-{{ $option->position }}" class="option">
                        <input type="radio" name="position" value="{{ $option->position }}" wire:model="position" class="sr-only" @disabled($option->player_id === $player->id)>
                        <span class="answer min-w-0" lang="{{ $room->locale }}">{{ $option->text }}</span>
                        @if ($option->player_id === $player->id)
                            <span class="ml-auto shrink-0 text-base font-medium">{{ __('yours') }}</span>
                        @endif
                    </label>
                @endforeach
            </fieldset>

            <div class="action-bar">
                <x-field-error for="pick" />
                <button class="btn btn-primary w-full">{{ __('Lock it in') }}</button>
                @include('game.ready-count')
            </div>
        </form>
    @endif
</x-plates>
