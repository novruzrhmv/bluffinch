<?php

namespace App\Models;

use App\Enums\Bird;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nickname', 'bird', 'last_seen_at', 'left_at'])]
class Player extends Model
{
    public const AWAY_AFTER_SECONDS = 45;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'bird' => Bird::class,
            'last_seen_at' => 'datetime',
            'left_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Room, $this>
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * @return HasMany<Answer, $this>
     */
    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class);
    }

    /**
     * @return HasMany<Report, $this> reports this player has made
     */
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'reporter_id');
    }

    public function isPresent(): bool
    {
        return $this->left_at === null
            && $this->last_seen_at->gt(now()->subSeconds(self::AWAY_AFTER_SECONDS));
    }
}
