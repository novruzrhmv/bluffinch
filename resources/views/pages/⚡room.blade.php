<?php

use App\Enums\Phase;
use App\Models\Player;
use App\Models\Room;
use App\Services\Game;
use Illuminate\Auth\Access\AuthorizationException;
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

    public ?int $taggedPosition = null;

    public ?int $taggedPlayerId = null;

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
        $this->nickname = session('nickname', '');

        // Otherwise a reload only counts as being seen at the first poll, 20 s later, and a slow phone loses its seat.
        $this->player?->update(['last_seen_at' => now()]);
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
        // A seat that was taken away stays in the session, so a removed player cannot walk back in.
        abort_if(session()->has("seats.{$this->roomId}"), 403);

        $player = $game->join($this->room, $this->nickname);

        session(["seats.{$this->roomId}" => $player->id, 'nickname' => $player->nickname]);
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
        $this->play(fn (Player $player) => $game->pick(
            $player,
            $this->position ?? 0,
            $this->taggedPosition ?? null,
            $this->taggedPlayerId ?? null,
        ));
    }

    public function playAgain(Game $game): void
    {
        $this->play(fn (Player $player) => $game->playAgain($player));
    }

    public function leave(Game $game): void
    {
        $this->play(function (Player $player) use ($game) {
            $game->leave($player);
            session()->forget("seats.{$this->roomId}");
            $this->redirectRoute('home');
        });
    }

    public function remove(Game $game, int $playerId): void
    {
        $target = $this->room->seatedPlayers()->find($playerId);

        if ($target !== null) {
            $this->play(fn (Player $player) => $game->remove($player, $target));
        }
    }

    public function report(Game $game, int $playerId): void
    {
        $target = $this->room->seatedPlayers()->find($playerId);

        if ($target !== null) {
            $this->play(fn (Player $player) => $game->report($player, $target));
        }
    }

    public function tick(Game $game): void
    {
        $this->play(fn (Player $player) => $game->tick($player));
    }

    public function rendering(): void
    {
        $stage = "{$this->room->game}-{$this->room->phase->value}-{$this->room->current_round}";

        if ($stage !== $this->stage) {
            $this->stage = $stage;
            $this->reset('answer', 'position', 'taggedPosition', 'taggedPlayerId');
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
        } catch (AuthorizationException) {
            // The host came back a moment ago. The fresh screen shows who it is now.
        } finally {
            unset($this->room, $this->player);
        }
    }
};
?>

@assets
    @vite('resources/js/room.js')
@endassets

<div class="screen">
    @php
        // The data handed to this view was collected before rendering() ran, so the stage is read from the component.
        [$room, $player, $stage] = [$this->room, $this->player, $this->stage];
        $milliseconds = max(0, (int) now()->diffInMilliseconds($room->phase_ends_at ?? now()));
    @endphp

    <x-bar wire:key="bar" :back="$player === null">
        @if ($player !== null)
            @if (in_array($room->phase, [Phase::Lobby, Phase::Finished], true))
                {{ $room->is_public ? __('Public game') : __('Room :code', ['code' => $room->code]) }}
            @else
                {{ __('Round :number of :count', ['number' => $room->current_round, 'count' => $room->round_count]) }}
            @endif
        @endif
    </x-bar>

    @if ($player === null)
        <main wire:key="door" class="flex flex-1 flex-col">
            @include('game.door')
        </main>
    @else
        @php($isReady = $room->readyPlayerIds()->contains($player->id))

        <main
            wire:key="seat-{{ $player->id }}"
            x-data="room('{{ $room->channel }}')"
            data-stage="{{ $stage }}"
            data-seated="{{ $room->seatedPlayers()->count() }}"
            wire:poll.20s="tick"
            x-on:visibilitychange.document="document.hidden || ($wire.tick(), stayAwake())"
            x-on:online.window="$wire.tick()"
            class="flex flex-1 flex-col"
        >
            <p wire:offline role="status" class="alert sticky top-2 z-30 mt-2">{{ __('No connection. Your seat is kept.') }}</p>

            {{-- The reveal's eggs load while the room waits, so the first one never cracks half drawn. --}}
            <div hidden wire:key="eggs" wire:ignore>
                @foreach (['egg', 'egg2', 'egg3', 'gold'] as $shell)
                    @foreach (['', 'b', 'f', 't'] as $part)
                        <x-art :name="$shell.$part" fetchpriority="low" />
                    @endforeach
                @endforeach
                <x-art name="plinth" fetchpriority="low" />
                <x-art name="ui-sel" fetchpriority="low" />
            </div>

            <div wire:key="screen-{{ $stage }}-{{ $isReady ? 'ready' : 'open' }}" x-init="arrive($el)" class="flex flex-1 flex-col">
                @include($room->is_public && $room->phase === Phase::Lobby ? 'game.queue' : "game.{$room->phase->value}")
            </div>
        </main>
    @endif

    @include('game.menu')
</div>
