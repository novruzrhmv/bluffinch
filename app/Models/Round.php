<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

#[Fillable(['question_id', 'game', 'number'])]
class Round extends Model
{
    public const REVEAL_STEP_SECONDS = 3;

    private const SCORES_SECONDS = 10;

    private const MAX_FAKES_OPENED_ALONE = 5;

    private const TRUTH_POINTS = 3;

    private const FOOLED_POINTS = 2;

    private const TAG_POINTS = 1;

    private const LAST_ROUND_MULTIPLIER = 2;

    /**
     * @return BelongsTo<Room, $this>
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * @return BelongsTo<Question, $this>
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    /**
     * @return HasMany<Answer, $this>
     */
    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class)->orderBy('position');
    }

    /**
     * @return HasMany<Pick, $this>
     */
    public function picks(): HasMany
    {
        return $this->hasMany(Pick::class);
    }

    /**
     * The fakes that fooled most people open one at a time, then the other fakes together, then the truth.
     *
     * @return Collection<int, Collection<int, Answer>>
     */
    public function revealSteps(): Collection
    {
        [$truth, $fakes] = $this->answers()->with(['player', 'picks.player', 'tags.player', 'tags.taggedPlayer'])->get()
            ->sortByDesc(fn (Answer $answer) => $answer->picks->count())
            ->partition(fn (Answer $answer) => $answer->is_truth);

        [$best, $others] = $fakes->values()->partition(
            fn (Answer $answer, int $index) => $index < self::MAX_FAKES_OPENED_ALONE && $answer->picks->isNotEmpty(),
        );

        return $best->map(fn (Answer $answer) => collect([$answer]))->push($others, $truth)->filter->isNotEmpty()->values();
    }

    public function revealSeconds(): int
    {
        return $this->revealSteps()->count() * self::REVEAL_STEP_SECONDS + self::SCORES_SECONDS;
    }

    public function hasAnswerLike(string $text): bool
    {
        $normalized = Answer::normalize($text);

        return $this->answers()->where('normalized', $normalized)->exists()
            || collect($this->question->aliases)->contains(fn (string $alias) => Answer::normalize($alias) === $normalized);
    }

    /**
     * @return array<int, int> points earned this round, keyed by player id
     */
    public function points(): array
    {
        $multiplier = $this->number === $this->room->round_count ? self::LAST_ROUND_MULTIPLIER : 1;
        $points = [];

        $award = function (?int $playerId, int $amount) use (&$points, $multiplier): void {
            if ($playerId !== null) {
                $points[$playerId] = ($points[$playerId] ?? 0) + $amount * $multiplier;
            }
        };

        foreach ($this->picks()->with(['answer', 'taggedAnswer'])->get() as $pick) {
            if ($pick->answer->is_truth) {
                $award($pick->player_id, self::TRUTH_POINTS);
            } else {
                $award($pick->answer->player_id, self::FOOLED_POINTS);
            }

            if ($pick->taggedAnswer !== null) {
                $isRight = $pick->taggedAnswer->player_id === $pick->tagged_player_id;

                $award($isRight ? $pick->player_id : $pick->taggedAnswer->player_id, self::TAG_POINTS);
            }
        }

        return $points;
    }
}
