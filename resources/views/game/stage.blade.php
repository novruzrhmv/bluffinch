@php
    // One plate per step of the list on the sun plate, on the same clock. A step with nobody to draw keeps the plate before it.
    $plates = [];

    foreach ($steps as $step => $answers) {
        $truth = $answers->firstWhere('is_truth', true);
        $authors = $answers->pluck('player')->filter()->values();

        if ($truth !== null) {
            $plates[] = ['step' => $step, 'kind' => 'truth', 'flock' => $truth->picks->pluck('player')];
        } elseif ($answers->count() === 1 && $answers->first()->picks->isNotEmpty()) {
            $plates[] = ['step' => $step, 'kind' => 'liar', 'answer' => $answers->first(), 'flock' => $answers->first()->picks->pluck('player')];
        } elseif ($authors->isNotEmpty()) {
            $plates[] = ['step' => $step, 'kind' => 'rest', 'flock' => $authors, 'fooledNobody' => $answers->every(fn ($answer) => $answer->picks->isEmpty())];
        }
    }

@endphp

<div class="relative mt-2 min-h-0 flex-1 [container-type:size]" aria-hidden="true">
    @foreach ($plates as $index => $plate)
        @php
            $flock = $plate['flock'];
            $width = $plate['kind'] === 'rest' ? 400 : 230;
            $size = 60;
            $spacing = $flock->count() > 1 ? min(54, ($width - $size) / ($flock->count() - 1)) : 0;
            $next = $plates[$index + 1]['step'] ?? null;
        @endphp

        <div
            wire:key="plate-{{ $index }}"
            class="stage-plate absolute inset-x-0 bottom-0 mx-auto aspect-[420/300] w-[min(100cqw,140cqh)] text-sm leading-tight font-bold sm:text-base lg:text-xl"
            style="--at: {{ $delay($plate['step']) }}; --until: {{ $next === null ? 'none' : $delay($next) }}"
        >
            <svg viewBox="0 0 420 300" stroke-linecap="round" stroke-linejoin="round" class="absolute inset-0 size-full">
                @if ($plate['kind'] === 'liar' && $plate['answer']->player !== null)
                    <g class="stage-rise">
                        <use href="#bird-{{ $plate['answer']->player->bird->value }}" x="-410" y="130" width="170" height="170" transform="scale(-1 1)" />
                    </g>
                    <path class="stage-line stroke-mist" pathLength="1" fill="none" stroke-width="2.5" d="M356 118 334 150" />
                @endif

                @if ($flock->isNotEmpty())
                    <g class="stage-rise stage-flock">
                        @foreach ($flock as $number => $bird)
                            <use href="#bird-{{ $bird->bird->value }}" x="{{ 8 + $number * $spacing }}" y="{{ 300 - $size }}" width="{{ $size }}" height="{{ $size }}" />
                        @endforeach
                    </g>
                    <path class="stage-line stroke-mist" pathLength="1" fill="none" stroke-width="2.5" d="M34 214 46 234" />
                @endif
            </svg>

            @if ($plate['kind'] === 'truth')
                <p class="absolute top-[2%] left-[3%] max-w-[26ch] text-xl leading-tight text-balance sm:text-2xl lg:text-4xl" lang="{{ $room->locale }}">{{ $before }}<span class="font-black underline decoration-sun decoration-4 underline-offset-4">{{ $round->question->answer }}</span>{{ $after }}</p>
                <p class="absolute top-[62%] left-[3%] whitespace-nowrap">{{ $flock->isEmpty() ? __('Nobody found it') : __(':count found it', ['count' => $flock->count()]) }}</p>
            @elseif ($plate['kind'] === 'liar')
                <p class="absolute top-[2%] left-[3%] line-clamp-3 max-w-[64%] text-2xl leading-none font-black break-words text-balance lg:text-5xl" lang="{{ $room->locale }}">{{ $plate['answer']->shown($room->locale) }}</p>
                <p class="absolute top-[30%] right-[3%] whitespace-nowrap">{{ $plate['answer']->player === null ? __('Planted by us.') : __(':name wrote it', ['name' => $plate['answer']->player->nickname]) }}</p>
                <p class="absolute top-[62%] left-[3%] whitespace-nowrap">{{ __('Fooled :count', ['count' => $flock->count()]) }}</p>
            @else
                <p class="absolute top-[62%] left-[3%] whitespace-nowrap">{{ $plate['fooledNobody'] ? __('Fooled nobody') : __('The rest of the fakes') }}</p>
            @endif
        </div>
    @endforeach
</div>
