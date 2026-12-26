<?php

use App\Models\Answer;
use App\Models\Question;
use App\Services\Game;
use Database\Seeders\QuestionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\ValidationException;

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

test('gives players only approved questions, while drafts can be tried locally', function () {
    $questions = collect(array_keys(config('app.locales')))
        ->flatMap(fn (string $locale) => File::json(database_path("questions/{$locale}.json")));

    app()->detectEnvironment(fn () => 'production');
    app(QuestionSeeder::class)->run();

    expect(Question::query()->count())->toBe($questions->where('approved', true)->count())
        ->and($questions->pluck('approved')->every(fn ($approved) => is_bool($approved)))->toBeTrue();
});

test('the live game never runs out of approved questions, or a deploy would retire every question at once', function (string $locale) {
    app()->detectEnvironment(fn () => 'production');
    app(QuestionSeeder::class)->run();

    expect(Question::query()->where('locale', $locale)->whereNull('retired_at')->count())->toBeGreaterThanOrEqual(Game::MAX_ROUNDS);
})->with(['en', 'az']);

test('a question dropped from the files is asked in no new game, but stays for the game that is asking it', function () {
    $this->seed(QuestionSeeder::class);
    $dropped = Question::factory()->create();
    $players = seatPlayers(3, Game::MAX_ROUNDS);
    $players[0]->room->rounds()->create(['question_id' => $dropped->id, 'game' => 0, 'number' => 1]);

    $this->seed(QuestionSeeder::class);

    expect($dropped->refresh()->retired_at)->not->toBeNull();

    Question::query()->whereNull('retired_at')->whereNotIn('id', Question::query()->where('locale', 'en')->limit(Game::MAX_ROUNDS - 1)->pluck('id'))->delete();

    expect(fn () => app(Game::class)->start($players[0]))->toThrow(ValidationException::class, 'This pack has too few questions.');
});

test('a dropped question that returns to the files is asked again', function () {
    $this->seed(QuestionSeeder::class);
    Question::query()->update(['retired_at' => now()]);

    $this->seed(QuestionSeeder::class);

    expect(Question::query()->whereNotNull('retired_at')->exists())->toBeFalse();
});

test('no language has the same prompt twice', function () {
    foreach (array_keys(config('app.locales')) as $locale) {
        $prompts = collect(File::json(database_path("questions/{$locale}.json")))->pluck('prompt')->map(Answer::normalize(...));

        expect($prompts->duplicates()->all())->toBe([], $locale);
    }
});

test('every question has one blank, a reason, a source and two decoys that are not true', function () {
    $this->seed(QuestionSeeder::class);

    foreach (Question::query()->get() as $question) {
        $truths = array_map(Answer::normalize(...), [$question->answer, ...$question->aliases]);
        $decoys = array_map(Answer::normalize(...), $question->decoys);

        expect(substr_count($question->prompt, '____'))->toBe(1, $question->prompt)
            ->and($question->source_url)->toStartWith('https://')
            ->and(array_unique($decoys))->toHaveCount(2, $question->prompt)
            ->and(array_intersect($decoys, $truths))->toBe([], $question->prompt)
            ->and(mb_strlen($question->answer))->toBeLessThanOrEqual(Game::MAX_ANSWER_LENGTH)
            ->and($question->explanation)->not->toBeEmpty($question->prompt);
    }
});
