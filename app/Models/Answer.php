<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Normalizer;

#[Fillable(['player_id', 'text', 'is_truth', 'position'])]
class Answer extends Model
{
    /**
     * Makes "Çörək" and "corek" equal. Text with nothing to transliterate, such as emoji, is only lowercased.
     * Invisible and full-width characters are folded first, so they cannot pass a copy of the truth as a new answer.
     * A decimal point and a leading minus survive, so 3.5, 35 and -35 stay apart, while 1,000 still equals 1000.
     */
    public static function normalize(string $text): string
    {
        $text = preg_replace('/\p{Cf}/u', '', Normalizer::normalize($text, Normalizer::FORM_KC) ?: $text);
        $text = preg_replace(['/(?<=\d)[.,](?=\d{1,2}(?!\d))/', '/(?<![\pL\pN])-(?=\d)/u'], ['p', 'minus '], $text);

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
