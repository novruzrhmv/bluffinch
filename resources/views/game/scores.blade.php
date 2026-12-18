<h2 class="text-2xl title">{{ __('Scores') }}</h2>

<ol class="mt-2 grid gap-1">
    @foreach ($room->players()->get()->sortByDesc('score') as $scorer)
        <li wire:key="score-{{ $scorer->id }}" class="flex items-center gap-3">
            <x-bird :bird="$scorer->bird" class="size-8 bg-lagoon" />
            <span @class(['min-w-0 truncate', 'font-black' => $scorer->is($player)])>{{ $scorer->nickname }}</span>
            @isset($points[$scorer->id])
                <span class="text-base">+{{ $points[$scorer->id] }}</span>
            @endisset
            <span class="ml-auto font-black tabular-nums">{{ $scorer->score }}</span>
        </li>
    @endforeach
</ol>
