<?php

use App\Services\Game;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

new class extends Component
{
    private const ROOMS_PER_HOUR = 20;

    /** A full room takes about this long a round. Most rounds end sooner, once everyone is ready. */
    public const MINUTES_PER_ROUND = 2.5;

    public string $nickname = '';

    public int $rounds = Game::DEFAULT_ROUNDS;

    public string $locale;

    public function mount(): void
    {
        $this->nickname = session('nickname', '');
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
        session(["seats.{$player->room_id}" => $player->id, 'nickname' => $player->nickname]);

        $this->redirectRoute('room', ['code' => $player->room->code]);
    }
};
?>

<div>
    <x-plates>
        <x-slot:top>
            <x-site-header />
            <x-plate-title shape="circle">{{ __('Start a room') }}</x-plate-title>
        </x-slot:top>

        <form wire:submit="open" class="grid gap-6 short:gap-4">
            <x-nickname-field />

            <fieldset aria-describedby="rounds-length">
                <legend class="text-base font-semibold">{{ __('Rounds') }}</legend>
                <div class="mt-1.5 grid grid-cols-5 gap-1.5">
                    @foreach (range(Game::MIN_ROUNDS, Game::MAX_ROUNDS) as $count)
                        <label wire:key="rounds-{{ $count }}" class="chip">
                            <input type="radio" name="rounds" value="{{ $count }}" wire:model="rounds" class="sr-only">
                            {{ $count }}
                        </label>
                    @endforeach
                </div>
                <p
                    id="rounds-length"
                    x-data
                    x-text="@js(__('Up to about :minutes minutes.')).replace(':minutes', Math.ceil($wire.rounds * {{ $this::MINUTES_PER_ROUND }}))"
                    class="mt-2 text-base"
                >{{ __('Up to about :minutes minutes.', ['minutes' => (int) ceil($rounds * $this::MINUTES_PER_ROUND)]) }}</p>
            </fieldset>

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

            <button class="btn btn-primary">{{ __('Open the room') }}</button>
        </form>
    </x-plates>
</div>
