<?php

namespace App\Models;

use App\Enums\Pack;
use App\Enums\Phase;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code', 'channel', 'locale', 'pack', 'round_count', 'current_round', 'phase', 'phase_ends_at'])]
class Room extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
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
        return $this->rounds()->firstWhere('number', $this->current_round);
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
