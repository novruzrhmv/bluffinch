<?php

namespace App\Models;

use App\Enums\Bird;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

    public function isPresent(): bool
    {
        return $this->left_at === null
            && $this->last_seen_at->gt(now()->subSeconds(self::AWAY_AFTER_SECONDS));
    }
}
