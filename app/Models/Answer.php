<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable(['player_id', 'text', 'is_truth', 'position'])]
class Answer extends Model
{
    /**
     * Makes "Çörək" and "corek" equal. Text with nothing to transliterate, such as emoji, is only lowercased.
     */
    public static function normalize(string $text): string
    {
        return Str::slug($text, ' ') ?: Str::lower($text);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_truth' => 'boolean',
        ];
    }

    /**
     * @return Attribute<string, string>
     */
    protected function text(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => ['text' => $value, 'normalized' => self::normalize($value)],
        );
    }

    /**
     * @return BelongsTo<Player, $this>
     */
    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }

    /**
     * @return HasMany<Pick, $this>
     */
    public function picks(): HasMany
    {
        return $this->hasMany(Pick::class);
    }
}
