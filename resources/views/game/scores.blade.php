@php
    $scorers = $room->players()->get()->sortByDesc('score')->values();
@endphp

<h2 class="text-3xl leading-none title">{{ __('Scores') }}</h2>

<ol class="mt-4 grid gap-2">
    @foreach ($scorers as $scorer)
        @php($rank = 1 + $scorers->where('score', '>', $scorer->score)->count())

        <li wire:key="score-{{ $scorer->id }}" class="grid grid-cols-[2rem_auto_1fr_auto] items-center gap-3">
            {{-- Tied players share a place, so the list never ranks one above the other. --}}
            <span @class(['grid size-8 place-items-center pt-[0.12em] font-semibold tabular-nums', 'rounded-full bg-red text-sheet' => $rank === 1])>{{ $rank }}</span>
            <x-bird :bird="$scorer->bird" class="size-10 bg-blue" />
            <span @class(['min-w-0 truncate text-xl', 'font-semibold' => $scorer->is($player)])>
                {{ $scorer->nickname }}
                @isset($points[$scorer->id])
                    <span class="text-base font-medium text-graphite">+{{ $points[$scorer->id] }}</span>
                @endisset
            </span>
            <span class="text-2xl font-semibold tabular-nums">{{ $scorer->score }}</span>
        </li>
    @endforeach
</ol>
