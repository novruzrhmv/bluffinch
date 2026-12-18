<?php

use App\Models\Player;
use App\Models\Question;
use App\Models\Room;
use App\Services\Game;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Tests\TestCase;

use function Pest\Laravel\travel;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind different classes or traits.
|
*/

pest()->extend(TestCase::class)
 // ->use(RefreshDatabase::class)
    ->in('Feature');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

/**
 * @return Collection<int, Player>
 */
function seatPlayers(int $count, int $rounds = 3): Collection
{
    $host = app(Game::class)->open('Player 1', 'en', $rounds);

    return collect(range(2, max(2, $count)))
        ->take($count - 1)
        ->map(fn (int $number) => app(Game::class)->join($host->room, "Player {$number}"))
        ->prepend($host);
}

/**
 * @return Collection<int, Player>
 */
function startGame(int $count, int $rounds = 3, array $question = []): Collection
{
    Question::factory()->count($rounds)->create($question);

    return seatPlayers($count, $rounds)->tap(fn (Collection $players) => app(Game::class)->start($players[0]));
}

/**
 * @return Collection<int, Player>
 */
function seatStrangers(int $count, string $locale = 'en'): Collection
{
    return collect(range(1, $count))->map(fn (int $number) => app(Game::class)->playNow("Player {$number}", $locale));
}

/**
 * @return Collection<int, Player>
 */
function startPublicGame(int $count): Collection
{
    Question::factory()->count(Game::DEFAULT_ROUNDS)->create();

    return seatStrangers($count)->tap(fn (Collection $players) => $count < Game::MAX_PLAYERS && endPhase($players[0]));
}

function positionOf(Room $room, string $text): int
{
    $answers = $room->fresh()->round()->answers();

    return $text === 'truth'
        ? $answers->where('is_truth', true)->value('position')
        : $answers->where('text', $text)->value('position');
}

/**
 * @return Collection<int, Player>
 */
function finishGame(int $count): Collection
{
    return startGame($count)->each(function (Player $player) {
        Player::query()->where('id', $player->id)->update(['score' => 5]);
    })->tap(fn (Collection $players) => collect(range(1, 9))->each(fn () => endPhase($players[0])));
}

/**
 * Every phone stays connected while the time runs out.
 */
function endPhase(Player $player): void
{
    travel(90)->seconds();
    Player::query()->whereBelongsTo($player->room)->update(['last_seen_at' => now()]);
    app(Game::class)->tick($player);
}
