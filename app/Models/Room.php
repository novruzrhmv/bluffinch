<?php

namespace App\Models;

use App\Enums\Pack;
use App\Enums\Phase;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

#[Fillable(['code', 'channel', 'is_public', 'queue', 'locale', 'pack', 'round_count', 'current_round', 'phase', 'phase_ends_at'])]
class Room extends Model
{
    use MassPrunable;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_public' => 'boolean',
            'pack' => Pack::class,
            'phase' => Phase::class,
            'phase_ends_at' => 'datetime',
        ];
    }

    /**
     * @return HasMany<Player, $this>
     */
    public function players(): HasMany
    {
        return $this->hasMany(Player::class)->orderBy('id');
    }

    /**
     * @return HasMany<Player, $this>
     */
    public function seatedPlayers(): HasMany
    {
        return $this->players()->whereNull('left_at');
    }

    /**
     * @return HasMany<Round, $this>
     */
    public function rounds(): HasMany
    {
        return $this->hasMany(Round::class)->orderBy('number');
    }

    public function round(): ?Round
    {
        return $this->rounds()->where('game', $this->game)->firstWhere('number', $this->current_round);
    }

    /**
     * @return Collection<int, int> ids of the players who have finished the current phase
     */
    public function readyPlayerIds(): Collection
    {
        return match ($this->phase) {
            Phase::Writing => $this->round()->answers()->whereNotNull('player_id')->pluck('player_id'),
            Phase::Picking => $this->round()->picks()->pluck('player_id'),
            default => collect(),
        };
    }

    /**
     * @return array{game: int, phase: string, round: int, ready: list<int>, seated: int} all of it safe to show to anyone
     */
    public function progress(): array
    {
        $seatedIds = $this->seatedPlayers()->pluck('id');

        return [
            'game' => $this->game,
            'phase' => $this->phase->value,
            'round' => $this->current_round,
            'ready' => $this->readyPlayerIds()->intersect($seatedIds)->values()->all(),
            'seated' => $seatedIds->count(),
        ];
    }

    /**
     * @return Builder<static> rooms nobody has touched for a day
     */
    public function prunable(): Builder
    {
        return static::query()->where('updated_at', '<=', now()->subDay());
    }

    public function isTimeUp(): bool
    {
        return $this->phase_ends_at !== null && ! $this->phase_ends_at->isFuture();
    }

    /**
     * The longest-seated player whose phone is still around, so a dropped host never blocks the game.
     */
    public function host(): ?Player
    {
        $players = $this->seatedPlayers()->get();

        return $players->first(fn (Player $player) => $player->isPresent()) ?? $players->first();
    }
}
