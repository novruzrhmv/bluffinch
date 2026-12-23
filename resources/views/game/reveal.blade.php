@use('App\Models\Round')

@php
    $round = $room->round();
    $steps = $round->revealSteps();
    $isLast = $room->current_round === $room->round_count;
    $isTruth = fn ($answers) => $answers->first()->is_truth;
@endphp

<div
    wire:ignore
    x-data="reveal({{ $round->revealSeconds() - $milliseconds / 1000 }}, @js([
        'stepSeconds' => Round::REVEAL_STEP_SECONDS,
        'authorAfterSeconds' => Round::AUTHOR_AFTER_SECONDS,
        'recapSeconds' => Round::RECAP_SECONDS,
        'tunes' => $steps->map(fn ($answers) => $isTruth($answers) ? 'truth' : 'fake'),
    ]))"
    class="flex flex-1 flex-col"
>
    <h1 tabindex="-1" class="sr-only">{{ __('The answers') }}</h1>

    <div x-show="view < {{ $steps->count() }}" class="flex flex-1 flex-col">
        <ol class="progress-dots" aria-hidden="true">
            @foreach ($steps as $step => $answers)
                <li x-bind:class="{ 'is-done': view > {{ $step }}, 'is-now': view === {{ $step }} }"></li>
            @endforeach
        </ol>

        <div aria-live="polite" class="flex flex-1 flex-col">
            @foreach ($steps as $step => $answers)
                @php($isAlone = $isTruth($answers) || ($answers->count() === 1 && $answers->first()->picks->isNotEmpty()))

                <section x-show="view === {{ $step }}" x-cloak data-beat="0" x-bind:data-beat="beat" data-kind="{{ $isTruth($answers) ? 'truth' : ($isAlone ? 'fake' : 'rest') }}" class="scene">
                    @include($isAlone ? 'game.scene' : 'game.scene-rest', $isAlone ? ['answer' => $answers->first()] : [])
                </section>
            @endforeach
        </div>
    </div>

    <section x-show="view === 'recap'" x-cloak x-on:pointerdown="stay()">
        @include('game.recap')
    </section>

    <section x-show="view === 'scores'" x-cloak class="lg:mx-auto lg:w-full lg:max-w-2xl">
        @include('game.scores', ['points' => $round->points()])
    </section>

    <div x-show="view === 'recap' || view === 'scores'" x-cloak class="action-bar lg:mx-auto lg:w-full lg:max-w-2xl">
        <p x-data="countdown({{ $milliseconds }}, false)" x-text="@js($isLast ? __('Final result in :seconds') : __('Next round in :seconds')).replace(':seconds', left)" role="timer" class="mb-1.5 text-center tabular-nums"></p>
        <div class="grid grid-cols-2 gap-2">
            @foreach (['recap' => __('Who fooled whom'), 'scores' => __('Scores')] as $view => $label)
                <button type="button" x-on:click="stay('{{ $view }}')" x-bind:aria-pressed="view === '{{ $view }}'" class="btn px-3 text-base">{{ $label }}</button>
            @endforeach
        </div>
    </div>
</div>
