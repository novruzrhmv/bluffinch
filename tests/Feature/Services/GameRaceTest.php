<?php

use App\Enums\Phase;
use App\Models\Question;
use App\Models\Room;
use App\Services\Game;
use Illuminate\Process\Pool;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Process;

/*
 * Real processes against a real file: an in-memory database cannot be shared, so it would hide every race.
 */
beforeEach(function () {
    $this->database = tempnam(sys_get_temp_dir(), 'bluffinch');
    config(['database.connections.sqlite.database' => $this->database]);
    DB::purge();
    $this->artisan('migrate')->run();
});

afterEach(function () {
    DB::purge();
    unlink($this->database);
});

/**
 * @param  array<int, array<int, string|int>>  $moves
 * @return array<int, string>
 */
function playTogether(string $database, array $moves): array
{
    $startsAt = microtime(true) + 2;

    $results = Process::concurrently(function (Pool $pool) use ($database, $moves, $startsAt) {
        foreach ($moves as $move) {
            $pool->path(base_path())
                ->env(['APP_ENV' => 'testing', 'DB_CONNECTION' => 'sqlite', 'DB_URL' => '', 'DB_DATABASE' => $database])
                ->command([PHP_BINARY, 'tests/Fixtures/play-move.php', $startsAt, ...$move]);
        }
    });

    return $results->collect()->map(fn ($result) => trim($result->output().$result->errorOutput()))->sort()->values()->all();
}

it('gives the last seat to one of four players who join at the same moment', function () {
    $room = app(Game::class)->open('Player 1', 'en')->room;
    collect(range(2, 11))->each(fn (int $number) => app(Game::class)->join($room, "Player {$number}"));

    $results = playTogether($this->database, array_map(
        fn (string $name) => ['join', $room->id, $name],
        ['Ann', 'Ben', 'Cem', 'Dia'],
    ));

    expect($results)->toBe(['This room is full.', 'This room is full.', 'This room is full.', 'done'])
        ->and($room->players()->count())->toBe(12);
});

it('seats thirteen strangers who arrive at the same moment in one full game and one new room', function () {
    Question::factory()->count(6)->create();

    $results = playTogether($this->database, array_map(
        fn (int $number) => ['play', 'en', "Player {$number}"],
        range(1, 13),
    ));

    expect(array_unique($results))->toBe(['done'])
        ->and(Room::query()->oldest('id')->withCount('players')->pluck('players_count')->all())->toBe([12, 1])
        ->and(Room::query()->oldest('id')->pluck('phase')->all())->toBe([Phase::Writing, Phase::Lobby]);
});

it('ends a phase and scores it once when every phone reports the end at the same moment', function () {
    Question::factory()->count(3)->create();
    $game = app(Game::class);
    $host = $game->open('Ann', 'en', 3);
    $room = $host->room;
    $players = [$host, $game->join($room, 'Ben'), $game->join($room, 'Cem'), $game->join($room, 'Dia')];
    $game->start($host);
    Room::query()->update(['phase_ends_at' => now()->subSecond()]);
    $game->tick($host);
    $game->pick($host, $room->refresh()->round()->answers()->where('is_truth', true)->value('position'));
    Room::query()->update(['phase_ends_at' => now()->subSecond()]);

    $results = playTogether($this->database, array_map(fn ($player) => ['tick', $player->id], $players));

    expect($results)->toBe(['done', 'done', 'done', 'done'])
        ->and($room->refresh())->phase->toBe(Phase::Reveal)->current_round->toBe(1)
        ->and($room->players()->pluck('score')->all())->toBe([3, 0, 0, 0]);
});
