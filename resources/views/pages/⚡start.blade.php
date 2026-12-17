<?php

use App\Services\Game;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

new class extends Component
{
    private const ROOMS_PER_HOUR = 20;

    public string $nickname = '';

    public int $rounds = Game::DEFAULT_ROUNDS;

    public string $locale;

    public function mount(): void
    {
        $this->locale = app()->getLocale();
    }

    public function open(Game $game): void
    {
        $opened = 'opened-rooms:'.request()->ip();

        if (RateLimiter::tooManyAttempts($opened, self::ROOMS_PER_HOUR)) {
            throw ValidationException::withMessages(['nickname' => __('Too many new rooms from here. Try again later.')]);
        }

        $player = $game->open($this->nickname, $this->locale, $this->rounds);

        RateLimiter::hit($opened, 3600);
        session(["seats.{$player->room_id}" => $player->id]);

        $this->redirectRoute('room', ['code' => $player->room->code]);
    }
};
?>

<div>
    <x-plates>
        <x-slot:top>
            <x-site-header />
            <x-plate-title>{{ __('Start a room') }}</x-plate-title>
        </x-slot:top>

        <form wire:submit="open" class="grid gap-5">
            <x-nickname-field />

            <div class="grid grid-cols-[1fr_2fr] gap-3">
                <div>
                    <label for="rounds" class="text-base font-bold">{{ __('Rounds') }}</label>
                    <select id="rounds" wire:model="rounds" class="field mt-1">
                        @foreach (range(Game::MIN_ROUNDS, Game::MAX_ROUNDS) as $count)
                            <option value="{{ $count }}">{{ $count }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="locale" class="text-base font-bold">{{ __('Questions in') }}</label>
                    <select id="locale" wire:model="locale" class="field mt-1">
                        @foreach (config('app.locales') as $code => $name)
                            <option value="{{ $code }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <button class="btn btn-primary">{{ __('Open the room') }}</button>
        </form>
    </x-plates>
</div>
