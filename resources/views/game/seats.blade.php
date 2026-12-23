@use('App\Services\Game')

<section class="pt-5 pb-3 lg:pt-0">
    <h1 tabindex="-1" class="title text-3xl">{{ __(':count of :max seats taken', ['count' => $players->count(), 'max' => Game::MAX_PLAYERS]) }}</h1>
    <p class="mt-1 text-base">{{ __(':count rounds. Questions: :language.', ['count' => $room->round_count, 'language' => config("app.locales.{$room->locale}")]) }}</p>

    <ul @class(['arrive mt-3 grid gap-x-1 gap-y-3', 'grid-cols-3 [--size:min(7rem,27vw)] lg:[--size:11rem]' => $players->count() <= 6, 'grid-cols-4 [--size:min(5rem,20vw)] lg:[--size:8.5rem]' => $players->count() > 6])>
        @foreach ($players as $seated)
            <li wire:key="player-{{ $seated->id }}" class="grid min-w-0 content-start justify-items-center text-center" style="--i: {{ $loop->index }}">
                <x-bird :bird="$seated->bird" role="img" aria-label="{{ $seated->bird->label() }}" />
                <span @class(['tag -mt-2.5', 'tag-me' => $seated->is($player)])>{{ $seated->nickname }}</span>
                @if ($seated->is($player) || $seated->is($host))
                    <span class="mt-1 text-sm leading-tight">{{ collect([$seated->is($player) ? __('you') : null, $seated->is($host) ? __('host') : null])->filter()->join(', ') }}</span>
                @endif
            </li>
        @endforeach
    </ul>

    <button type="button" data-opens="how-to-play" class="quiet-link mt-2 cursor-pointer">{{ __('How to play') }}</button>
</section>
