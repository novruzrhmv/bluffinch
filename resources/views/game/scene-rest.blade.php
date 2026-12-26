@php
    $isPair = $answers->count() > 6;
    $isTight = $answers->count() > 3;
    $areAllUnpicked = $answers->every(fn ($answer) => $answer->picks->isEmpty());
@endphp

<x-prompt :text="$round->question->prompt" lang="{{ $room->locale }}" />

<h2 class="title mt-5 text-center text-3xl">{{ $areAllUnpicked ? __('Lies nobody picked') : __('The smaller lies') }}</h2>

<ul @class([
    'arrive grid flex-1 content-center pb-4',
    'pt-6' => ! $isPair,
    'pt-4' => $isPair,
    'gap-7 [--egg:7rem] short:gap-4 short:[--egg:5rem]' => ! $isTight,
    'gap-3 [--egg:4.75rem]' => $isTight && ! $isPair,
    'grid-cols-2 gap-x-1.5 gap-y-1.5 [--egg:3rem]' => $isPair,
])>
    @foreach ($answers as $answer)
        <li @class(['panel flex items-center', 'gap-2 px-3 pt-1 pb-4' => ! $isPair, 'gap-1 px-1.5 pt-0.5 pb-2.5 [--k:0.22]' => $isPair]) style="--i: {{ $loop->index * 2 }}">
            <x-nest :bird="$answer->player?->bird" mood="shocked" :shell="['egg', 'egg2', 'egg3'][$loop->index % 3]" :lid="false" @class(['-mb-1', '-mt-6' => ! $isPair, '-mt-3' => $isPair])>
                <x-art :name="['egg', 'egg2', 'egg3'][$loop->index % 3]" class="whole" />
            </x-nest>
            <span @class(['min-w-0 leading-tight', 'text-sm' => $isPair])>
                <span class="block font-extrabold break-words" lang="{{ $room->locale }}">“{{ $answer->shown($room->locale) }}”</span>
                <span x-bind:class="{ invisible: beat === 0 }" @class(['block', 'text-base' => ! $isPair, 'text-sm' => $isPair])>
                    @if ($isPair)
                        <span class="block truncate">{{ $answer->player->nickname ?? __('The game') }}</span>
                    @else
                        @include('game.by')
                    @endif
                    @if ($answer->picks->isNotEmpty())
                        {{ __('Picked by :names.', ['names' => $answer->picks->pluck('player.nickname')->join(', ')]) }}
                    @endif
                </span>
            </span>
        </li>
    @endforeach
</ul>
