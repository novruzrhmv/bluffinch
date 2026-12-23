@use('App\Services\Game')

@php
    $round = $room->round();
@endphp

<div x-data class="flex flex-1 flex-col lg:grid lg:flex-none lg:grid-cols-2 lg:items-start lg:gap-x-14 lg:pt-8">
    @include('game.question', $isReady ? ['fill' => $round->answers()->whereBelongsTo($player)->value('text')] : ['live' => '$wire.answer.trim()'])

    <div class="flex flex-1 flex-col">
        @if ($isReady)
            <h1 tabindex="-1" class="title mt-5 text-center lg:text-left">{{ __('Your fake is in.') }}</h1>
        @else
            <form wire:submit="write" class="mt-5">
                <h1 tabindex="-1"><label for="answer" class="title">{{ __('Write a fake answer') }}</label></h1>
                <p id="answer-hint" class="mt-0.5">{{ __('Make it sound true.') }}</p>
                <input id="answer" wire:model="answer" lang="{{ $room->locale }}" maxlength="{{ Game::MAX_ANSWER_LENGTH }}" autocomplete="off" required class="field mt-2" aria-describedby="answer-hint answer-error" @error('answer') aria-invalid="true" @enderror>
                <x-field-error for="answer" />
                <button class="btn btn-primary mt-2.5">{{ __('Send the fake') }}</button>
            </form>
        @endif

        @include('game.waiting')
    </div>
</div>
