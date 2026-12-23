@php
    $seated = $room->seatedPlayers()->get();
    $readyIds = $room->progress()['ready'];
    $isCrowded = $seated->count() > 6;
    // While someone still writes or picks, a big flock gives them the room and stands without names.
    $isNamed = $isReady || ! $isCrowded;
@endphp

@if ($isReady)
    <div aria-hidden="true" class="grid min-h-0 flex-1 basis-0 place-items-center [container-type:size] lg:h-60 lg:flex-none">
        <x-art name="egg2" class="brood h-[min(100cqh,11rem)] [@container(height<5rem)]:hidden" />
    </div>
@endif

{{-- Players who are done light up and get a check; the line names whoever the room is still waiting for. --}}
<div
    x-data="waiting(@js($seated->map(fn ($seat) => ['id' => $seat->id, 'name' => $seat->nickname])->values()), @js($readyIds), {{ $player->id }}, { and: @js(__('and')), waiting: @js(__('Waiting for :names.')), rest: @js(__('Everyone else is ready.')) })"
    @class(['pb-6 lg:mt-0', $isReady ? 'pt-2 lg:pt-6' : 'mt-auto pt-6'])
>
    <p @class(['min-h-[1.5em]', 'text-center lg:text-left' => $isReady]) aria-live="polite" x-text="note(ready)"></p>
    <ul @class(['mt-2 grid justify-items-center gap-y-1.5', match (true) {
        ! $isCrowded => $isReady ? 'grid-cols-3 [--size:min(7rem,28vw)]' : 'grid-cols-3 [--size:min(5.5rem,24vw)]',
        $isReady => 'grid-cols-4 [--size:min(5rem,20vw)]',
        default => 'grid-cols-6 [--size:min(4rem,14vw)]',
    }]) aria-hidden="true">
        @foreach ($seated as $seat)
            <li
                wire:key="waiting-{{ $seat->id }}"
                @if (in_array($seat->id, $readyIds, true)) data-ready @endif
                x-bind:data-ready="isReady({{ $seat->id }}, ready)"
                class="group relative grid min-w-0 max-w-full justify-items-center"
            >
                <x-bird :bird="$seat->bird" class="brightness-90 saturate-[0.35] transition-[filter] duration-300 group-data-ready:filter-none group-data-ready:[--mood:1]" />
                <span class="absolute top-0 right-0 hidden size-6 place-items-center rounded-full bg-lagoon text-xs text-white shadow-[0_0_0_2px_var(--color-sun)] group-data-ready:grid"><x-icon name="check" /></span>
                @if ($isNamed)
                    <span @class(['tag -mt-2', 'tag-me' => $seat->is($player)])>{{ $seat->nickname }}</span>
                @endif
            </li>
        @endforeach
    </ul>
</div>
