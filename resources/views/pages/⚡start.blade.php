<?php

use App\Enums\Bird;
use App\Services\Game;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

new class extends Component
{
    private const ROOMS_PER_HOUR = 20;

    /** A full room takes about this long a round. Most rounds end sooner, once everyone is ready. */
    public const MINUTES_PER_ROUND = 3;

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
    <x-screen>
        <form wire:submit="open" class="flex flex-1 flex-col lg:mx-auto lg:w-full lg:max-w-md lg:justify-center lg:flex-none lg:pt-10">
            <x-page-title :bird="Bird::Owl">{{ __('Start a room') }}</x-page-title>

            <div class="grid gap-5 pb-4">
                <x-nickname-field />

                <div>
                    <div class="flex items-center justify-between gap-4">
                        <p id="rounds-label" class="font-extrabold">{{ __('Rounds') }}</p>
                        <div role="group" aria-labelledby="rounds-label" class="field grid w-44 grid-cols-3 items-center p-0 pb-3 text-center text-berry [--k:0.28]">
                            <button type="button" x-on:click="$wire.rounds--" x-bind:disabled="$wire.rounds <= {{ Game::MIN_ROUNDS }}" aria-label="{{ __('One round fewer') }}" class="grid min-h-12 cursor-pointer place-items-center disabled:cursor-not-allowed disabled:opacity-40"><x-icon name="minus" /></button>
                            <output x-text="$wire.rounds" class="font-display text-3xl leading-none font-normal">{{ $rounds }}</output>
                            <button type="button" x-on:click="$wire.rounds++" x-bind:disabled="$wire.rounds >= {{ Game::MAX_ROUNDS }}" aria-label="{{ __('One round more') }}" class="grid min-h-12 cursor-pointer place-items-center disabled:cursor-not-allowed disabled:opacity-40"><x-icon name="plus" /></button>
                        </div>
                    </div>
                    <p
                        x-data
                        x-text="@js(__('Up to about :minutes minutes.')).replace(':minutes', Math.ceil($wire.rounds * {{ $this::MINUTES_PER_ROUND }}))"
                        class="mt-1 text-base"
                    >{{ __('Up to about :minutes minutes.', ['minutes' => (int) ceil($rounds * $this::MINUTES_PER_ROUND)]) }}</p>
                </div>

                <x-locale-choice />
            </div>

            <div class="action-bar">
                <button class="btn btn-primary">{{ __('Open the room') }}</button>
            </div>
        </form>
    </x-screen>
</div>
