<?php

use App\Enums\Phase;
use App\Models\Player;
use App\Models\Room;
use App\Services\Game;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component
{
    private const WRONG_CODES_PER_MINUTE = 20;

    #[Locked]
    public int $roomId;

    #[Locked]
    public string $stage = '';

    public string $nickname = '';

    public string $answer = '';

    public ?int $position = null;

    public function mount(string $code): void
    {
        $wrongCodes = 'wrong-room-codes:'.request()->ip();
        $room = Room::query()->firstWhere('code', Str::upper($code));
        $hasSeat = $room !== null && session()->has("seats.{$room->id}");

        // Friends often share one address, so a guesser must not lock players out of a game they are already in.
        abort_if(! $hasSeat && RateLimiter::tooManyAttempts($wrongCodes, self::WRONG_CODES_PER_MINUTE), 429);

        if ($room === null) {
            RateLimiter::hit($wrongCodes);
            session()->flash('missing-room', Str::upper($code));
            $this->redirectRoute('join');

            return;
        }

        $this->roomId = $room->id;
    }

    #[Computed]
    public function room(): Room
    {
        return Room::query()->findOrFail($this->roomId);
    }

    #[Computed]
    public function player(): ?Player
    {
        return $this->room->seatedPlayers()->find(session("seats.{$this->roomId}"));
    }

    public function join(Game $game): void
    {
        abort_if($this->player !== null, 403);

        $player = $game->join($this->room, $this->nickname);

        session(["seats.{$this->roomId}" => $player->id]);
        unset($this->room, $this->player);
    }

    public function start(Game $game): void
    {
        $this->play(fn (Player $player) => $game->start($player));
    }

    public function write(Game $game): void
    {
        $this->play(fn (Player $player) => $game->write($player, $this->answer));
    }

    public function pick(Game $game): void
    {
        $this->play(fn (Player $player) => $game->pick($player, $this->position ?? 0));
    }

    public function tick(Game $game): void
    {
        $this->play(fn (Player $player) => $game->tick($player));
    }

    public function rendering(): void
    {
        $stage = "{$this->room->phase->value}-{$this->room->current_round}";

        if ($stage !== $this->stage) {
            $this->stage = $stage;
            $this->reset('answer', 'position');
            $this->resetErrorBag();
        }
    }

    /**
     * @param  Closure(Player): void  $move
     */
    private function play(Closure $move): void
    {
        try {
            if ($this->player !== null) {
                $move($this->player);
            }
        } finally {
            unset($this->room, $this->player);
        }
    }
};
?>

@assets
    @vite('resources/js/room.js')
@endassets

<div>
    @php
        // The data handed to this view was collected before rendering() ran, so the stage is read from the component.
        [$room, $player, $stage] = [$this->room, $this->player, $this->stage];
        $milliseconds = max(0, (int) now()->diffInMilliseconds($room->phase_ends_at ?? now()));
    @endphp

    @if ($player === null)
        @include('game.door')
    @else
        @php($isReady = $room->readyPlayerIds()->contains($player->id))

        <div
            wire:key="seat-{{ $player->id }}"
            x-data="room('{{ $room->channel }}')"
            data-stage="{{ $stage }}"
            @if ($room->phase !== Phase::Finished) wire:poll.20s="tick" @endif
        >
            <div wire:key="screen-{{ $stage }}-{{ $isReady ? 'ready' : 'open' }}" x-init="arrive($el)">
                @include("game.{$room->phase->value}")
            </div>
        </div>
    @endif
</div>
