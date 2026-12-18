@use('App\Services\Game')

@php
    $round = $room->round();
@endphp

<x-plates>
    <x-slot:top>
        @include('game.question')
    </x-slot:top>

    @if ($isReady)
        <h1 tabindex="-1" class="text-4xl leading-none title">{{ __('Your fake is in.') }}</h1>
    @else
        <form wire:submit="write">
            <label for="answer" class="block text-4xl leading-none title">{{ __('Write a fake answer') }}</label>
            <input id="answer" wire:model="answer" lang="{{ $room->locale }}" maxlength="{{ Game::MAX_ANSWER_LENGTH }}" autocomplete="off" required class="field mt-4" @error('answer') aria-invalid="true" aria-describedby="answer-error" @enderror>
            <x-field-error for="answer" />
            <button class="btn btn-primary mt-3 w-full">{{ __('Send the fake') }}</button>
        </form>
    @endif

    @include('game.waiting')
    @include('game.seat')
</x-plates>
