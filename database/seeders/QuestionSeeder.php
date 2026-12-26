<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;

class QuestionSeeder extends Seeder
{
    /**
     * Safe to run again. A reworded prompt counts as a new question. Whatever is no longer in the files is retired, not
     * deleted, because a game may be asking it right now.
     *
     * Drafts are played locally to find out whether they are any fun. Only questions a person has approved reach players.
     */
    public function run(): void
    {
        foreach (array_keys(config('app.locales')) as $locale) {
            $questions = collect(File::json(database_path("questions/{$locale}.json")))
                ->filter(fn (array $question) => $question['approved'] || ! app()->isProduction());

            foreach ($questions as $question) {
                Question::query()->updateOrCreate(
                    ['locale' => $locale, 'prompt' => $question['prompt']],
                    [...Arr::except($question, 'approved'), 'retired_at' => null],
                );
            }

            Question::query()
                ->where('locale', $locale)
                ->whereNotIn('prompt', $questions->pluck('prompt'))
                ->whereNull('retired_at')
                ->update(['retired_at' => now()]);
        }
    }
}
