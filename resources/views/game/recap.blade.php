@use('App\Models\Answer')
@use('App\Models\Round')

@php
    $answers = $steps->flatten(1)->sortByDesc(fn (Answer $answer) => $answer->picks->count());
    [$truths, $fakes] = $answers->partition(fn (Answer $answer) => $answer->is_truth);
    $truth = $truths->first();
    $myPick = $answers->first(fn (Answer $answer) => $answer->picks->contains('player_id', $player->id));
    $myVictims = $fakes->firstWhere('player_id', $player->id)?->picks->pluck('player') ?? collect();
    [$hits, $duds] = $fakes->partition(fn (Answer $answer) => $answer->picks->isNotEmpty() || $answer->tags->isNotEmpty());
    [$foundWorth, $fooledWorth] = [Round::TRUTH_POINTS * $round->multiplier(), Round::FOOLED_POINTS * $round->multiplier()];
@endphp

<section class="panel relative mt-7 px-4.5 pt-7 pb-7">
    <h2 class="sign is-verdict is-true absolute -top-5 left-3 text-2xl"><x-icon name="check" />{{ __('True') }}</h2>
    <x-prompt :text="$round->question->prompt" :fill="$round->question->answer" lang="{{ $room->locale }}" />
    @if ($round->question->explanation)
        <p class="mt-1.5 text-base leading-snug" lang="{{ $room->locale }}">{{ $round->question->explanation }}</p>
    @endif
    <h3 class="mt-3 flex items-baseline gap-2 text-base leading-tight">
        {{ __('Picked by') }}
        @if ($truth->picks->isNotEmpty())
            <span class="points">{{ $truth->picks->count() > 1 ? __('+:points each', ['points' => $foundWorth]) : "+{$foundWorth}" }}</span>
        @endif
    </h3>
    @include('game.faces', ['faces' => $truth->picks->pluck('player'), 'mood' => 'happy'])
</section>

<div class="mt-2.5 grid grid-cols-2 gap-2">
    <section class="panel px-4 pt-3.5 pb-7">
        <h3 class="text-base leading-tight">{{ __('You picked') }}</h3>
        @if ($myPick === null)
            <p class="mt-1 leading-tight font-extrabold">{{ __('Nothing') }}</p>
        @else
            <p class="mt-1 leading-tight font-extrabold break-words" lang="{{ $room->locale }}">“{{ $myPick->shown($room->locale) }}”</p>
            @if ($myPick->is_truth)
                <p class="mt-1 text-base leading-tight">{{ __('It was true.') }} <span class="points">+{{ $foundWorth }}</span></p>
            @else
                <p class="mt-1 text-base leading-tight">{{ __('It was a lie.') }} @include('game.by', ['answer' => $myPick])</p>
            @endif
        @endif
    </section>

    <section class="panel px-4 pt-3.5 pb-7">
        <h3 class="flex items-baseline justify-between gap-2 text-base leading-tight">{{ __('You fooled') }} @if ($myVictims->isNotEmpty())<span class="points">+{{ $fooledWorth * $myVictims->count() }}</span>@endif</h3>
        @if ($myVictims->isEmpty())
            <p class="mt-1 leading-tight font-extrabold">{{ __('Nobody this time') }}</p>
        @else
            @include('game.faces', ['faces' => $myVictims, 'mood' => 'shocked'])
        @endif
    </section>
</div>

<h2 class="title mt-6 text-3xl">{{ __('The lies') }}</h2>

@if ($hits->isNotEmpty())
    <ul class="mt-2.5 grid gap-2 lg:grid-cols-2">
        @foreach ($hits as $answer)
            <li class="panel px-4.5 pt-3.5 pb-7">
                <p class="mb-2 font-display text-xl leading-tight break-words text-berry" lang="{{ $room->locale }}">“{{ $answer->shown($room->locale) }}”</p>
                @include('game.credits')
            </li>
        @endforeach
    </ul>
@endif

@if ($duds->isNotEmpty())
    <section class="panel mt-2 mb-3 px-4.5 pt-3.5 pb-7">
        <h3 class="text-base leading-tight">{{ __('Lies nobody picked') }}</h3>
        <ul class="mt-2 grid gap-2 lg:grid-cols-2">
            @foreach ($duds as $answer)
                <li class="grid grid-cols-[2.5rem_minmax(0,1fr)] items-center gap-2.5 text-base leading-tight">
                    @if ($answer->player)
                        <x-face :bird="$answer->player->bird" size="2.5rem" />
                    @else
                        <x-art name="egg" class="size-10 object-contain" />
                    @endif
                    <p>
                        <span class="block font-extrabold break-words" lang="{{ $room->locale }}">“{{ $answer->shown($room->locale) }}”</span>
                        @include('game.by')
                    </p>
                </li>
            @endforeach
        </ul>
    </section>
@endif
