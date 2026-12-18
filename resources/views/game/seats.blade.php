@use('App\Services\Game')

<h2 tabindex="-1" class="text-4xl leading-none title">{{ __(':count of :max seats taken', ['count' => $players->count(), 'max' => Game::MAX_PLAYERS]) }}</h2>

<ul class="mt-4 grid grid-cols-2 gap-x-4 gap-y-3">
    @foreach ($players as $seated)
        <li wire:key="player-{{ $seated->id }}" class="flex min-w-0 items-center gap-2.5 leading-tight">
            <x-bird :bird="$seated->bird" class="size-12 bg-blue" />
            <div class="min-w-0">
                <p @class(['truncate text-xl', 'font-semibold' => $seated->is($player)])>{{ $seated->nickname }}</p>
                <p class="text-base text-graphite">{{ $seated->bird->label() }}@if ($seated->is($player)), {{ __('you') }}@elseif ($seated->is($host)), {{ __('host') }}@endif</p>
            </div>
        </li>
    @endforeach
</ul>

<p class="mt-5 text-base">{{ __(':count rounds. Questions: :language.', ['count' => $room->round_count, 'language' => config("app.locales.{$room->locale}")]) }}</p>
