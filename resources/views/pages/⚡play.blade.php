<?php

use App\Services\Game;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

new class extends Component
{
    private const SEATS_PER_HOUR = 60;

    public string $nickname = '';

    public string $locale;

    public function mount(): void
    {
        $invitedTo = request()->query('locale');

        $this->nickname = session('nickname', '');
        $this->locale = is_string($invitedTo) && array_key_exists($invitedTo, config('app.locales')) ? $invitedTo : app()->getLocale();
    }

    public function play(Game $game): void
    {
        $seats = 'public-seats:'.request()->ip();

        if (RateLimiter::tooManyAttempts($seats, self::SEATS_PER_HOUR)) {
            throw ValidationException::withMessages(['nickname' => __('Too many games from here. Try again later.')]);
        }

        $player = $game->playNow($this->nickname, $this->locale, array_values(session('seats', [])));

        RateLimiter::hit($seats, 3600);
        session(["seats.{$player->room_id}" => $player->id, 'nickname' => $player->nickname]);

        $this->redirectRoute('room', ['code' => $player->room->code]);
    }
};
?>

<div>
    <x-plates>
        <x-slot:top>
            <x-site-header />
            <x-plate-title shape="square">
                {{ __('Play now') }}
                <x-slot:note>{{ __('A quick game with strangers, :count rounds.', ['count' => Game::DEFAULT_ROUNDS]) }}</x-slot:note>
            </x-plate-title>
        </x-slot:top>

        <form wire:submit="play" class="grid gap-6 short:gap-4">
            <x-nickname-field />

            <fieldset>
                <legend class="text-base font-semibold">{{ __('Questions in') }}</legend>
                <div class="mt-1.5 grid grid-cols-2 gap-1.5">
                    @foreach (config('app.locales') as $code => $name)
                        <label wire:key="locale-{{ $code }}" class="option text-lg">
                            <input type="radio" name="locale" value="{{ $code }}" wire:model="locale" class="sr-only">
                            <span lang="{{ $code }}">{{ $name }}</span>
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <div>
                <p id="age-note" class="text-base">{{ __('Public games are for people aged :age or over.', ['age' => Game::PUBLIC_MIN_AGE]) }}</p>
                <button class="btn btn-primary mt-2.5 w-full" aria-describedby="age-note">{{ __('Find a game') }}</button>
                <x-field-error for="start" />
            </div>
        </form>

        <p class="mt-4 flex gap-6 short:mt-2"><a href="{{ route('privacy') }}" class="quiet-btn">{{ __('Privacy') }}</a><a href="{{ route('terms') }}" class="quiet-btn">{{ __('Terms') }}</a></p>
    </x-plates>
</div>
