<?php

use App\Enums\Bird;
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
    <x-screen>
        <form wire:submit="play" class="flex flex-1 flex-col lg:mx-auto lg:w-full lg:max-w-md lg:justify-center lg:flex-none lg:pt-10">
            <x-page-title :bird="Bird::Toucan">
                {{ __('Play now') }}
                <x-slot:note>{{ __('A quick game with strangers, :count rounds.', ['count' => Game::DEFAULT_ROUNDS]) }}</x-slot:note>
            </x-page-title>

            <div class="grid gap-5 pb-4">
                <x-nickname-field />
                <x-locale-choice />
            </div>

            <div class="action-bar">
                <x-field-error for="start" />
                <p id="age-note" class="mb-2 text-base">{{ __('Public games are for people aged :age or over.', ['age' => Game::PUBLIC_MIN_AGE]) }}</p>
                <button class="btn btn-primary" aria-describedby="age-note">{{ __('Find a game') }}</button>
            </div>
        </form>
    </x-screen>
</div>
