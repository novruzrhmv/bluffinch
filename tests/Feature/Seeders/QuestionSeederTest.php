<?php

use App\Models\Answer;
use App\Models\Question;
use App\Services\Game;
use Database\Seeders\QuestionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('every language has enough questions for the longest game, also after seeding twice', function () {
    $this->seed(QuestionSeeder::class);
    $count = Question::query()->count();

    $this->seed(QuestionSeeder::class);

    expect(Question::query()->count())->toBe($count);

    foreach (array_keys(config('app.locales')) as $locale) {
        expect(Question::query()->where('locale', $locale)->count())->toBeGreaterThanOrEqual(Game::MAX_ROUNDS);
    }
});

test('every question has one blank, a source and two decoys that are not true', function () {
    $this->seed(QuestionSeeder::class);

    foreach (Question::query()->get() as $question) {
        $truths = array_map(Answer::normalize(...), [$question->answer, ...$question->aliases]);
        $decoys = array_map(Answer::normalize(...), $question->decoys);

        expect(substr_count($question->prompt, '____'))->toBe(1, $question->prompt)
            ->and($question->source_url)->toStartWith('https://')
            ->and(array_unique($decoys))->toHaveCount(2, $question->prompt)
            ->and(array_intersect($decoys, $truths))->toBe([], $question->prompt)
            ->and(mb_strlen($question->answer))->toBeLessThanOrEqual(Game::MAX_ANSWER_LENGTH);
    }
});
