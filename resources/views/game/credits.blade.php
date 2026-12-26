@use('App\Models\Pick')
@use('App\Models\Round')

{{-- Who wrote an answer and who picked it, always in the same two places. On the stage the author stays an egg until the verdict. --}}
@php
    $isLive ??= false;
    $fans = $answer->picks->pluck('player');
    $worth = ($answer->is_truth ? Round::TRUTH_POINTS : Round::FOOLED_POINTS) * $round->multiplier();
    [$rightTags, $wrongTags] = $answer->is_truth ? [collect(), collect()] : $answer->tags->partition(fn (Pick $tag) => $tag->tagged_player_id === $answer->player_id);
    $isCrowd = $fans->count() > 6;
@endphp

<div @class(['grid gap-x-3', $isCrowd ? 'gap-y-1.5' : 'grid-cols-[6.25rem_minmax(0,1fr)]'])>
    <section @class(['flex items-center gap-2' => $isCrowd])>
        <h3 class="text-base leading-tight">{{ __('Written by') }}</h3>
        <div class="grid *:[grid-area:1/1]">
            @if ($isLive)
                <p x-show="beat === 0" @class(['flex items-center gap-2 font-display text-2xl leading-none text-berry', 'mt-1 self-start' => ! $isCrowd])><x-art name="egg" @class(['object-contain', $isCrowd ? 'size-9' : 'size-12']) />?</p>
            @endif
            <div @if ($isLive) x-bind:class="{ invisible: beat === 0 }" @endif @class(['min-w-0 text-sm leading-tight font-extrabold', $isCrowd ? 'flex items-center gap-2' : 'mt-1 grid gap-0.5'])>
                <p @class([$isCrowd ? 'contents' : 'flex items-center gap-2'])>
                    @if ($answer->player)
                        <x-face :bird="$answer->player->bird" mood="happy" :size="$isCrowd ? '2.25rem' : '3rem'" />
                    @else
                        <x-art :name="$answer->is_truth ? 'gold' : 'egg'" @class(['object-contain', $isCrowd ? 'size-9' : 'size-12']) />
                    @endif
                    @if ($answer->player && $fans->isNotEmpty())
                        <span class="points order-1 text-2xl">+{{ $worth * $fans->count() }}</span>
                    @endif
                </p>
                <p @class(['truncate justify-self-start', 'rounded-md bg-berry px-1.5 text-white' => $answer->player?->is($player)])>
                    {{ match (true) {
                        $answer->is_truth => __('Nobody'),
                        $answer->player === null => __('The game'),
                        $answer->player->is($player) => __('You'),
                        default => $answer->player->nickname,
                    } }}
                </p>
            </div>
        </div>
    </section>

    <section class="min-w-0">
        <h3 class="flex items-baseline gap-2 text-base leading-tight">
            {{ __('Picked by') }}
            @if ($answer->is_truth && $fans->isNotEmpty())
                <span class="points" @if ($isLive) x-bind:class="{ invisible: beat === 0 }" @endif>{{ $fans->count() > 1 ? __('+:points each', ['points' => $worth]) : "+{$worth}" }}</span>
            @endif
        </h3>
        @include('game.faces', ['faces' => $fans, 'mood' => $answer->is_truth ? 'happy' : 'shocked'])
    </section>
</div>

@if ($answer->tags->isNotEmpty() && ! $answer->is_truth)
    <p @class(['mt-2 text-base leading-snug', 'line-clamp-2' => $isLive]) @if ($isLive) x-bind:class="{ invisible: beat === 0 }" @endif>
        @if ($rightTags->isNotEmpty())
            {{ __('Guessed the author: :names.', ['names' => $rightTags->pluck('player.nickname')->join(', ')]) }}
        @endif
        @foreach ($wrongTags->groupBy('taggedPlayer.nickname') as $suspect => $tags)
            {{ __('Wrongly blamed: :name (by :names).', ['name' => $suspect, 'names' => $tags->pluck('player.nickname')->join(', ')]) }}
        @endforeach
    </p>
@endif
