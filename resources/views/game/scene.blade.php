@php
    $text = $answer->shown($room->locale);
    $shell = ['egg', 'egg2', 'egg3'][$step % 3];
    $verdict = $answer->is_truth ? __('True') : __('Lie');
@endphp

<x-prompt :text="$round->question->prompt" :fill="$answer->is_truth ? $round->question->answer : $answer->text" lang="{{ $room->locale }}" />
@if ($answer->is_truth && $round->question->explanation)
    <p x-bind:class="{ invisible: beat === 0 }" class="relative z-10 mt-1.5 text-center text-base leading-snug text-pretty lg:text-lg" lang="{{ $room->locale }}">{{ $round->question->explanation }}</p>
@endif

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
    <p class="says" lang="{{ $room->locale }}" style="--type: {{ mb_strlen($text) > 34 ? 17 : (mb_strlen($text) > 20 ? 21 : 26) }}">{{ $text }}</p>
    <p class="sign" x-show="beat === 0">{{ __('True or a lie?') }}</p>
    <p class="sign is-verdict" x-show="beat === 1"><x-icon :name="$answer->is_truth ? 'check' : 'x'" />{{ $verdict }}</p>
</x-stage>

<div class="panel verdict">
    <h2 class="sr-only"><span x-show="beat === 0">{{ __('True or a lie?') }}</span><span x-show="beat === 1">{{ $verdict }}</span></h2>
    @include('game.credits', ['isLive' => true])
</div>
