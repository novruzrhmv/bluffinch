@use('App\Models\Answer')
@use('App\Models\Pick')
@use('App\Models\Round')

@php
    $answers = $steps->flatten(1)->sortByDesc(fn (Answer $answer) => $answer->picks->count());
    [$truths, $fakes] = $answers->partition(fn (Answer $answer) => $answer->is_truth);
    $finders = $truths->first()->picks->pluck('player');
    [$mine, $others] = $fakes->partition(fn (Answer $answer) => $answer->player_id === $player->id);
    $myVictims = $mine->first()?->picks->pluck('player') ?? collect();
    $myPick = $answers->first(fn (Answer $answer) => $answer->picks->contains('player_id', $player->id));
    $hits = $others->filter(fn (Answer $answer) => $answer->picks->isNotEmpty());
    $duds = $fakes->filter(fn (Answer $answer) => $answer->player && $answer->picks->isEmpty())->pluck('player');
    $tagged = $fakes->filter(fn (Answer $answer) => $answer->tags->isNotEmpty());
    [$foundWorth, $fooledWorth] = [Round::TRUTH_POINTS * $round->multiplier(), Round::FOOLED_POINTS * $round->multiplier()];
@endphp

<h2 class="title pt-3">{{ __('Who fooled whom') }}</h2>

<div class="mt-3 grid grid-cols-[1.25fr_1fr] gap-2">
    <section class="panel px-4 pt-3.5 pb-7">
        <h3 class="flex items-start justify-between gap-2 leading-tight">{{ __('You fooled') }} @if ($myVictims->isNotEmpty())<span class="points">+{{ $fooledWorth * $myVictims->count() }}</span>@endif</h3>
        @if ($myVictims->isEmpty())
            <p class="mt-3 text-xl font-extrabold">{{ __('Nobody this time') }}</p>
        @else
            <ul class="mt-2 flex flex-wrap gap-1.5">
                @foreach ($myVictims as $victim)
                    <li class="grid w-14 justify-items-center gap-0.5 text-center text-sm leading-tight font-extrabold"><x-face :bird="$victim->bird" mood="shocked" /><span class="max-w-full truncate">{{ $victim->nickname }}</span></li>
                @endforeach
            </ul>
        @endif
    </section>

    <section class="panel px-4 pt-3.5 pb-7">
        @if ($myPick === null)
            <h3 class="leading-tight">{{ __('You did not pick') }}</h3>
            <x-face :bird="$player->bird" class="mt-2 grayscale" />
        @elseif ($myPick->is_truth)
            <h3 class="leading-tight">{{ __('You found the truth') }}</h3>
            <p class="mt-2 flex items-center gap-2"><x-face :bird="$player->bird" mood="happy" /><span class="points">+{{ $foundWorth }}</span></p>
        @else
            <h3 class="leading-tight">{{ __('Fooled you') }}</h3>
            <p class="mt-2 grid w-fit max-w-full justify-items-center gap-0.5 text-sm leading-tight font-extrabold">
                @if ($myPick->player)
                    <x-face :bird="$myPick->player->bird" mood="sly" />
                @else
                    <x-art name="egg" class="size-11" />
                @endif
                <span class="max-w-full truncate">{{ $myPick->player->nickname ?? __('Planted by us') }}</span>
            </p>
        @endif
    </section>
</div>

@if ($hits->isNotEmpty())
    <ul class="arrive mt-5 grid gap-2.5 lg:grid-cols-2 lg:gap-x-6">
        @foreach ($hits as $answer)
            <li class="grid grid-cols-[6.5rem_minmax(0,1fr)] items-center" style="--i: {{ $loop->index }}">
                <x-nest :bird="$answer->player?->bird" mood="sly" :lid="$answer->player ? 'hat' : false" class="z-10 -ml-3 [--egg:7.5rem]" />
                <div class="panel -ml-3 py-3.5 pr-4 pl-7 pb-6">
                    <h3 class="subtitle flex items-start justify-between gap-2 text-xl"><span class="min-w-0 break-words">{{ $answer->player->nickname ?? __('Planted by us') }}</span> @if ($answer->player)<span class="points">+{{ $fooledWorth * $answer->picks->count() }}</span>@endif</h3>
                    <p class="text-base leading-tight break-words" lang="{{ $room->locale }}">“{{ $answer->shown($room->locale) }}”</p>
                    <p class="sr-only">{{ __('Fooled :names.', ['names' => $answer->picks->pluck('player.nickname')->join(', ')]) }}</p>
                    <ul aria-hidden="true" @class(['mt-1 gap-y-1.5', 'flex gap-x-2 [--size:4rem]' => $answer->picks->count() < 4, '-mr-2 grid grid-cols-4 [--size:3.125rem]' => $answer->picks->count() >= 4])>
                        @foreach ($answer->picks->pluck('player') as $victim)
                            <li class="grid min-w-0 justify-items-center"><x-bird :bird="$victim->bird" mood="shocked" /><span @class(['tag -mt-1.5 px-1.5 text-[0.8125rem]', 'tag-me' => $victim->is($player)])>{{ $victim->nickname }}</span></li>
                        @endforeach
                    </ul>
                </div>
            </li>
        @endforeach
    </ul>
@endif

<div class="panel mt-5 mb-3 grid gap-4 px-4.5 pt-4 pb-8 lg:grid-cols-2 lg:gap-x-10">
    <section>
        <h3 class="flex items-center justify-between">{{ __('Found the truth') }} @if ($finders->isNotEmpty())<span class="points">+{{ $foundWorth }}</span>@endif</h3>
        @include('game.faces', ['faces' => $finders, 'mood' => 'happy'])
    </section>
    @if ($duds->isNotEmpty())
        <section>
            <h3>{{ __('Fooled nobody') }}</h3>
            @include('game.faces', ['faces' => $duds, 'mood' => null])
        </section>
    @endif
    @if ($tagged->isNotEmpty())
        <section class="lg:col-span-2">
            <h3>{{ __('Guesses about who wrote what') }}</h3>
            <ul class="mt-2 grid gap-2.5">
                @foreach ($tagged as $answer)
                    @php([$rightTags, $wrongTags] = $answer->tags->partition(fn (Pick $tag) => $tag->tagged_player_id === $answer->player_id))

                    <li class="grid grid-cols-[2.5rem_minmax(0,1fr)] items-start gap-2.5 text-base leading-snug">
                        @if ($answer->player)
                            <x-face :bird="$answer->player->bird" :mood="$rightTags->isEmpty() ? 'happy' : 'shocked'" size="2.5rem" />
                        @endif
                        <p class="col-start-2">
                            <span class="block font-extrabold break-words" lang="{{ $room->locale }}">“{{ $answer->shown($room->locale) }}”</span>
                            @if ($rightTags->isNotEmpty())
                                {{ __('Caught by :names.', ['names' => $rightTags->pluck('player.nickname')->join(', ')]) }}
                            @endif
                            @foreach ($wrongTags->groupBy('taggedPlayer.nickname') as $suspect => $tags)
                                {{ __('Blamed on :name by :names.', ['name' => $suspect, 'names' => $tags->pluck('player.nickname')->join(', ')]) }}
                            @endforeach
                        </p>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
</div>
