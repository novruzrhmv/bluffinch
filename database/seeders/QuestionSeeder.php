<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class QuestionSeeder extends Seeder
{
    /**
     * Safe to run again. A reworded prompt counts as a new question, and the old one stays.
     */
    public function run(): void
    {
        foreach (array_keys(config('app.locales')) as $locale) {
            foreach (File::json(database_path("questions/{$locale}.json")) as $question) {
                Question::query()->updateOrCreate(['locale' => $locale, 'prompt' => $question['prompt']], $question);
            }
        }
    }
}
