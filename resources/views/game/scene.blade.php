@use('App\Models\Pick')
@use('App\Models\Round')

@php
    $fans = $answer->picks->pluck('player');
    $names = $fans->pluck('nickname')->join(', ');
    $text = $answer->shown($room->locale);
    $worth = ($answer->is_truth ? Round::TRUTH_POINTS : Round::FOOLED_POINTS) * $round->multiplier();
    $catchers = $answer->is_truth ? collect() : $answer->tags->filter(fn (Pick $tag) => $tag->tagged_player_id === $answer->player_id);
    $shell = ['egg', 'egg2', 'egg3'][$step % 3];

    // Seven or more stand in two rows. Sizes are in units of the 390 wide board.
    $across = $fans->count() > 6 ? (int) ceil($fans->count() / 2) : max(1, $fans->count());
    $birdSize = match (true) {
        $fans->count() > 6 => 52,
        $fans->count() > 4 => 62,
        $fans->count() > 2 => 84,
        default => 106,
    };
@endphp

<x-prompt :text="$round->question->prompt" :fill="$answer->is_truth ? $round->question->answer : $answer->text" lang="{{ $room->locale }}" />

<x-stage>
    @if ($answer->is_truth)
        <span class="rays"></span>
    @endif
    <x-art name="plinth" class="plinth" />
    <div class="nest">
        <x-art :name="$shell" class="whole" />
        @if ($answer->is_truth)
            <x-art name="gold" class="gold" />
        @else
            <x-art :name="$shell.'b'" class="shell" />
            @if ($answer->player)
                <x-bird :bird="$answer->player->bird" mood="happy" />
            @endif
            <x-art :name="$shell.'f'" class="shell" />
            <x-art :name="$shell.'t'" class="shell lid" />
        @endif
        @foreach (range(1, 8) as $shard)
            <i class="shard"></i>
        @endforeach
    </div>
    <p class="says" lang="{{ $room->locale }}" style="--type: {{ mb_strlen($text) > 34 ? 16 : (mb_strlen($text) > 20 ? 19 : 23) }}">{{ $text }}</p>
    <ul class="crowd" style="--across: {{ $across }}; --bird: calc(var(--u) * {{ $birdSize }})">
        @foreach ($fans as $fan)
            <li style="--i: {{ $loop->index }}">
                <x-bird :bird="$fan->bird" />
                <span @class(['tag', 'tag-me' => $fan->is($player)])>{{ $fan->nickname }}</span>
                @if ($answer->is_truth || $answer->player)
                    <span class="chip">+{{ $worth }}</span>
                @endif
            </li>
        @endforeach
    </ul>
</x-stage>

{{-- Both beats share one cell, so the stage keeps its size when the longer text shows. --}}
<div class="panel verdict grid *:[grid-area:1/1]">
    <div x-bind:class="{ invisible: beat !== 0 }">
        <h2 class="subtitle">{{ __('Who wrote this?') }}</h2>
        <p>{{ trans_choice('{0} Nobody believed it.|{1} :count player believed it.|[2,*] :count players believed it.', $fans->count()) }}</p>
    </div>
    <div x-bind:class="{ invisible: beat !== 1 }" class="flex items-start justify-between gap-4">
        <div class="min-w-0">
            @if ($answer->is_truth)
                <h2 class="subtitle text-gain">{{ __('This one is true.') }}</h2>
                <p class="line-clamp-2">{{ $names === '' ? __('Nobody found it.') : __('Found by :names.', ['names' => $names]) }}</p>
            @else
                <h2 class="subtitle">
                    @if ($answer->player === null)
                        {{ __('We planted this one.') }}
                    @elseif ($answer->player->is($player))
                        {{ __('You wrote it.') }}
                    @else
                        {{ __(':name wrote it.', ['name' => $answer->player->nickname]) }}
                    @endif
                </h2>
                <p class="line-clamp-2">{{ __('Fooled :names.', ['names' => $names]) }}</p>
                @if ($catchers->isNotEmpty())
                    <p class="line-clamp-1 text-base">{{ __('Caught by :names.', ['names' => $catchers->pluck('player.nickname')->join(', ')]) }}</p>
                @endif
            @endif
        </div>
        @if (! $answer->is_truth && $answer->player)
            <span class="points text-4xl">+{{ $worth * $fans->count() }}</span>
        @endif
    </div>
</div>
