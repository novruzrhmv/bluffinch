@use('App\Models\Round')

@php
    $round = $room->round();
    $steps = $round->revealSteps();

    // Elapsed time keeps a phone that reconnects in step with the others.
    $elapsed = $round->revealSeconds() - $milliseconds / 1000;
    $delay = fn (int $step) => round($step * Round::REVEAL_STEP_SECONDS - $elapsed, 1).'s';
@endphp

<x-plates wire:ignore x-on:animationstart="$event.target.scrollIntoView({ block: 'nearest' })">
    <x-slot:top>
        @include('game.question')
    </x-slot:top>

    <h1 tabindex="-1" class="text-2xl title">{{ __('Who fooled whom') }}</h1>

    <ol class="mt-3 grid gap-4">
        @foreach ($steps as $step => $answers)
            @foreach ($answers as $answer)
                @php($names = $answer->picks->pluck('player.nickname')->join(', '))

                <li wire:key="revealed-{{ $answer->position }}" @class(['reveal-step scroll-mb-6 leading-tight', 'rounded-lg bg-ink px-4 py-3 text-sun' => $answer->is_truth]) style="animation-delay: {{ $delay($step) }}">
                    <p class="answer text-xl font-black" lang="{{ $room->locale }}">{{ $answer->text }}</p>
                    <p class="text-base">
                        @if ($answer->is_truth)
                            {{ $names === '' ? __('The truth. Nobody found it.') : __('The truth. Found by :names.', ['names' => $names]) }}
                        @else
                            {{ $answer->player === null ? __('Planted by us.') : __('Written by :name.', ['name' => $answer->player->nickname]) }}
                            {{ $names === '' ? __('Fooled nobody.') : __('Fooled :names.', ['names' => $names]) }}
                        @endif
                    </p>
                </li>
            @endforeach
        @endforeach
    </ol>

    <div class="reveal-step mt-7 scroll-mb-6" style="animation-delay: {{ $delay($steps->count()) }}">
        @include('game.scores', ['points' => $round->points()])
    </div>
</x-plates>
