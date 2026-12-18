<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['reporter_id', 'reported_id', 'nickname', 'answers'])]
class Report extends Model
{
    use MassPrunable;

    /**
     * The privacy page promises this, so a change here needs a change there.
     */
    public const KEPT_DAYS = 30;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'answers' => 'array',
        ];
    }

    /**
     * @return Builder<static> reports nobody reviewed in time
     */
    public function prunable(): Builder
    {
        return static::query()->where('created_at', '<=', now()->subDays(self::KEPT_DAYS));
    }
}
