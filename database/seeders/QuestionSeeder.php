<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;

class QuestionSeeder extends Seeder
{
    /**
     * Safe to run again. A reworded prompt counts as a new question, and the old one stays.
     *
     * Drafts are played locally to find out whether they are any fun. Only questions a person has approved reach players.
     */
    public function run(): void
    {
        foreach (array_keys(config('app.locales')) as $locale) {
            foreach (File::json(database_path("questions/{$locale}.json")) as $question) {
                if ($question['approved'] || ! app()->isProduction()) {
                    Question::query()->updateOrCreate(
                        ['locale' => $locale, 'prompt' => $question['prompt']],
                        Arr::except($question, 'approved'),
                    );
                }
            }
        }
    }
}
