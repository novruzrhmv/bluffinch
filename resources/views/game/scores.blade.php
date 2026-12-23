@php
    $scorers = $room->players()->get()->sortByDesc('score')->values();
    $before = $scorers->mapWithKeys(fn ($scorer) => [$scorer->id => $scorer->score - ($points[$scorer->id] ?? 0)]);
    $placesBefore = $before->sortDesc()->keys()->flip();
    $hasMoved = $points !== [] && $room->current_round > 1;
    $isCrowded = $scorers->count() > 6;
@endphp

<h2 class="title pt-3">{{ __('Scores') }}</h2>

<ol @class(['mt-3 grid pb-3', 'gap-1.5' => ! $isCrowded, 'gap-1' => $isCrowded])>
    @foreach ($scorers as $scorer)
        @php
            // Tied players share a place, so the list never ranks one above the other.
            $rank = 1 + $scorers->where('score', '>', $scorer->score)->count();
            $climbed = $hasMoved ? 1 + $before->filter(fn (int $score) => $score > $before[$scorer->id])->count() - $rank : 0;
        @endphp

        <li wire:key="score-{{ $scorer->id }}" @class(['score', 'is-me' => $scorer->is($player), 'climb' => $hasMoved, 'pt-0.5 pb-2 text-base [--k:0.22]' => $isCrowded]) style="--from: {{ $placesBefore[$scorer->id] - $loop->index }}">
            <span class="font-display text-2xl leading-none font-normal">{{ $rank }}</span>
            <x-face :bird="$scorer->bird" :mood="$rank === 1 ? 'happy' : ($climbed < 0 ? 'shocked' : null)" :size="$isCrowded ? '2.25rem' : '3rem'" />
            <span class="truncate">{{ $scorer->nickname }}</span>
            <span class="flex items-center text-base">
                @if ($climbed !== 0)
                    <x-icon :name="$climbed > 0 ? 'caret-up' : 'caret-down'" /><span class="sr-only">{{ $climbed > 0 ? __('up') : __('down') }}</span>{{ abs($climbed) }}
                @endif
            </span>
            <span class="font-display text-lg font-normal">{{ isset($points[$scorer->id]) ? "+{$points[$scorer->id]}" : '' }}</span>
            <span class="text-right font-display text-2xl leading-none font-normal">{{ $scorer->score }}</span>
        </li>
    @endforeach
</ol>
