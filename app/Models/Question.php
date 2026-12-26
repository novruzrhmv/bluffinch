<?php

namespace App\Models;

use App\Enums\Pack;
use Database\Factories\QuestionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['pack', 'locale', 'prompt', 'answer', 'aliases', 'decoys', 'explanation', 'source_url', 'retired_at'])]
class Question extends Model
{
    /** @use HasFactory<QuestionFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'pack' => Pack::class,
            'aliases' => 'array',
            'decoys' => 'array',
            'retired_at' => 'datetime',
        ];
    }
}
