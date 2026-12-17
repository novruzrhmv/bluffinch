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
     * Every answer is shown in the same letter case, so typing habits do not tell a fake from the truth.
     */
    public function shown(string $locale): string
    {
        $isAzerbaijani = $locale === 'az';
        $text = Str::lower($isAzerbaijani ? strtr($this->text, ['I' => 'ı', 'İ' => 'i']) : $this->text);

        return $isAzerbaijani && str_starts_with($text, 'i') ? 'İ'.substr($text, 1) : Str::ucfirst($text);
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

    /**
     * @return HasMany<Pick, $this> picks whose player guessed who wrote this answer
     */
    public function tags(): HasMany
    {
        return $this->hasMany(Pick::class, 'tagged_answer_id');
    }
}
