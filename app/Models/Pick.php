<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['player_id', 'answer_id', 'tagged_answer_id', 'tagged_player_id'])]
class Pick extends Model
{
    /**
     * @return BelongsTo<Answer, $this>
     */
    public function answer(): BelongsTo
    {
        return $this->belongsTo(Answer::class);
    }

    /**
     * @return BelongsTo<Answer, $this>
     */
    public function taggedAnswer(): BelongsTo
    {
        return $this->belongsTo(Answer::class, 'tagged_answer_id');
    }

    /**
     * @return BelongsTo<Player, $this>
     */
    public function taggedPlayer(): BelongsTo
    {
        return $this->belongsTo(Player::class, 'tagged_player_id');
    }

    /**
     * @return BelongsTo<Player, $this>
     */
    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }
}
