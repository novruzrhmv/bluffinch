@use('App\Services\Game')

<h2 tabindex="-1" class="text-3xl title">{{ __(':count of :max seats taken', ['count' => $players->count(), 'max' => Game::MAX_PLAYERS]) }}</h2>

<ul class="mt-3 grid grid-cols-2 gap-x-4 gap-y-3">
    @foreach ($players as $seated)
        <li wire:key="player-{{ $seated->id }}" class="flex min-w-0 items-center gap-2.5 leading-tight">
            <x-bird :bird="$seated->bird" class="size-11 bg-lagoon" />
            <div class="min-w-0">
                <p class="truncate text-xl font-bold">{{ $seated->nickname }}</p>
                <p class="text-base">{{ $seated->bird->label() }}@if ($seated->is($player)), {{ __('you') }}@elseif ($seated->is($host)), {{ __('host') }}@endif</p>
            </div>
        </li>
    @endforeach
</ul>

<p class="mt-6 text-base">{{ __(':count rounds. Questions: :language.', ['count' => $room->round_count, 'language' => config("app.locales.{$room->locale}")]) }}</p>
