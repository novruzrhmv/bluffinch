@use('App\Models\Pick')
@use('App\Models\Round')

@php
    $round = $room->round();
    $steps = $round->revealSteps();

    // Elapsed time keeps a phone that reconnects in step with the others.
    $elapsed = $round->revealSeconds() - $milliseconds / 1000;
    $delay = fn (int $step) => round($step * Round::REVEAL_STEP_SECONDS - $elapsed, 1).'s';
    [$before, $after] = explode('____', $round->question->prompt);
@endphp

<x-plates pinned x-on:animationstart="revealed($event)">
    <x-slot:top>
        @include('game.question')
    </x-slot:top>

    <h1 tabindex="-1" class="text-4xl leading-none title">{{ __('Who fooled whom') }}</h1>
    <p class="mt-3 text-base" lang="{{ $room->locale }}">{{ $before }}<span class="inline-block w-[3ch] border-b-[3px] border-red"><span class="sr-only" lang="{{ app()->getLocale() }}">{{ __('blank') }}</span></span>{{ $after }}</p>

    <ol wire:ignore class="mt-4 grid gap-2.5">
        @foreach ($steps as $step => $answers)
            @foreach ($answers as $answer)
                @php
                    $names = $answer->picks->pluck('player.nickname')->join(', ');
                    [$rightTags, $wrongTags] = $answer->tags->partition(fn (Pick $tag) => $tag->tagged_player_id === $answer->player_id);
                @endphp

                <li wire:key="revealed-{{ $answer->position }}" data-answer="{{ $answer->is_truth ? 'truth' : 'fake' }}" @class(['reveal-step grid scroll-mb-6 grid-cols-[1rem_1fr] gap-x-3 px-4 py-3 leading-tight', 'bg-red text-sheet' => $answer->is_truth, 'border-2 border-ink' => ! $answer->is_truth]) style="animation-delay: {{ $delay($step) }}">
                    @if ($answer->is_truth)
                        <span aria-hidden="true" class="mt-1 size-4 rounded-full bg-sheet"></span>
                    @else
                        <x-shape kind="square" class="mt-1 size-4" />
                    @endif
                    <div class="min-w-0">
                        <p class="text-xl font-semibold break-words" lang="{{ $room->locale }}">{{ $answer->shown($room->locale) }}</p>
                        <p class="mt-1 text-base">
                            @if ($answer->is_truth)
                                {{ $names === '' ? __('The truth. Nobody found it.') : __('The truth. Found by :names.', ['names' => $names]) }}
                            @else
                                {{ $answer->player === null ? __('Planted by us.') : __('Written by :name.', ['name' => $answer->player->nickname]) }}
                                {{ $names === '' ? __('Fooled nobody.') : __('Fooled :names.', ['names' => $names]) }}
                            @endif
                            @if ($rightTags->isNotEmpty())
                                {{ __('Caught by :names.', ['names' => $rightTags->pluck('player.nickname')->join(', ')]) }}
                            @endif
                            @foreach ($wrongTags->groupBy('taggedPlayer.nickname') as $suspect => $tags)
                                {{ __('Blamed on :name by :names.', ['name' => $suspect, 'names' => $tags->pluck('player.nickname')->join(', ')]) }}
                            @endforeach
                        </p>
                    </div>
                </li>
            @endforeach
        @endforeach
    </ol>

    <div wire:ignore class="reveal-step mt-8 scroll-mb-6" style="animation-delay: {{ $delay($steps->count()) }}">
        @include('game.scores', ['points' => $round->points()])
    </div>

    @include('game.seat')
</x-plates>
