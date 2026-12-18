<?php

use App\Enums\Phase;
use App\Models\Player;
use App\Models\Question;
use App\Models\Report;
use App\Models\Room;
use App\Services\Game;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Validation\ValidationException;

use function Pest\Laravel\artisan;
use function Pest\Laravel\freezeSecond;
use function Pest\Laravel\travel;

uses(LazilyRefreshDatabase::class);

beforeEach(fn () => freezeSecond());

/**
 * @param  iterable<Player>  $reporters
 */
function reportTogether(iterable $reporters, Player $reported): void
{
    foreach ($reporters as $reporter) {
        app(Game::class)->report($reporter, $reported);
    }
}

describe('finding a game', function () {
    it('starts the clock with the third stranger and stops it when one leaves', function () {
        [$ann] = seatStrangers(2);
        $room = $ann->room;

        expect($room->fresh()->phase_ends_at)->toBeNull();

        $cem = app(Game::class)->playNow('Cem', 'en');
        expect($room->fresh()->phase_ends_at->equalTo(now()->addSeconds(30)))->toBeTrue();

        travel(10)->seconds();
        app(Game::class)->playNow('Dia', 'en');
        expect($room->fresh()->phase_ends_at->equalTo(now()->addSeconds(20)))->toBeTrue();

        app(Game::class)->leave($ann);
        app(Game::class)->leave($cem);
        expect($room->fresh()->phase_ends_at)->toBeNull();
    });

    it('begins when the clock runs out and seats the next stranger in a new room', function () {
        Question::factory()->count(6)->create();
        [$ann] = seatStrangers(3);

        app(Game::class)->tick($ann);
        expect($ann->room->fresh()->phase)->toBe(Phase::Lobby);

        travel(30)->seconds();
        app(Game::class)->tick($ann);
        $late = app(Game::class)->playNow('Late', 'en');

        expect($ann->room->fresh())->phase->toBe(Phase::Writing)->round_count->toBe(6)
            ->and($late->room_id)->not->toBe($ann->room_id);
    });

    it('begins at once when twelve strangers are in', function () {
        Question::factory()->count(6)->create();
        $players = seatStrangers(12);

        expect($players->pluck('room_id')->unique())->toHaveCount(1)
            ->and($players[0]->room->fresh()->phase)->toBe(Phase::Writing);
    });

    it('never mixes languages', function () {
        Question::factory()->count(6)->create(['locale' => 'en']);
        Question::factory()->count(6)->create(['locale' => 'az']);

        $players = collect(range(1, 6))->map(
            fn (int $number) => app(Game::class)->playNow("Player {$number}", $number % 2 === 0 ? 'az' : 'en'),
        );
        travel(30)->seconds();
        $players->each(fn (Player $player) => app(Game::class)->tick($player));

        foreach (['en' => [1, 3, 5], 'az' => [2, 4, 6]] as $locale => $numbers) {
            $room = Room::query()->where('locale', $locale)->sole();

            expect($room->players()->pluck('nickname')->all())->toBe(array_map(fn (int $number) => "Player {$number}", $numbers))
                ->and($room->rounds()->with('question')->get()->pluck('question.locale')->unique()->all())->toBe([$locale]);
        }
    });

    it('does not start a game with people who have gone', function () {
        Question::factory()->count(6)->create();
        seatStrangers(2);
        travel(46)->seconds();

        $cem = app(Game::class)->playNow('Cem', 'en');

        expect($cem->room->fresh())->phase->toBe(Phase::Lobby)->phase_ends_at->toBeNull()
            ->and($cem->room->players()->pluck('id')->all())->toBe([$cem->id]);
    });

    it('keeps the seat of a lone player who went off to invite a friend', function () {
        [$ann] = seatStrangers(1);
        travel(46)->seconds();

        $ben = app(Game::class)->playNow('Ben', 'en');

        expect($ben->room->seatedPlayers()->pluck('id')->all())->toBe([$ann->id, $ben->id]);
    });

    it('gives a browser its own seat back instead of a second one', function () {
        $ann = app(Game::class)->playNow('Ann', 'en');

        expect(app(Game::class)->playNow('Ann again', 'en', [$ann->id])->id)->toBe($ann->id);
    });

    it('seats strangers only through play now', function () {
        [$ann] = seatStrangers(1);

        expect(fn () => app(Game::class)->join($ann->room, 'Ben'))->toThrow(AuthorizationException::class);
    });

    it('refuses a blocked nickname', function () {
        expect(fn () => app(Game::class)->playNow('sh1t', 'en'))->toThrow(ValidationException::class)
            ->and(Player::query()->count())->toBe(0);
    });

    it('forgets rooms a day after the last move but keeps reports', function () {
        [$ann, $ben, $cem] = seatStrangers(3);
        app(Game::class)->report($ann, $cem);
        $azerbaijani = app(Game::class)->playNow('Dia', 'az');

        travel(23)->hours();
        app(Game::class)->tick($azerbaijani);
        travel(1)->hours();
        artisan('model:prune')->assertSuccessful();

        expect(Room::query()->pluck('locale')->all())->toBe(['az'])
            ->and(Report::query()->sole()->nickname)->toBe('Player 3');
    });

    it('deletes reports nobody reviewed within the days the privacy page promises', function () {
        [$ann, $ben, $cem] = seatStrangers(3);
        app(Game::class)->report($ann, $cem);
        travel(Report::KEPT_DAYS - 1)->days();
        app(Game::class)->report($ben, $cem);

        travel(1)->days();
        artisan('model:prune')->assertSuccessful();

        expect(Report::query()->sole()->reporter_id)->toBe($ben->id);
    });
});

describe('a game without a host', function () {
    it('gives nobody the moves of a host', function (Closure $move) {
        [$ann, $ben] = seatStrangers(3);

        expect(fn () => $move(app(Game::class), $ann, $ben))->toThrow(AuthorizationException::class);
    })->with([
        'start' => [fn (Game $game, Player $ann) => $game->start($ann)],
        'remove' => [fn (Game $game, Player $ann, Player $ben) => $game->remove($ann, $ben)],
        'play again' => [fn (Game $game, Player $ann) => $game->playAgain($ann)],
    ]);

    it('refuses guesses about authors, since strangers do not know each other', function () {
        [$ann, $ben] = startPublicGame(3);
        app(Game::class)->write($ben, 'loud geese');
        endPhase($ann);
        $room = $ann->room;

        expect(fn () => app(Game::class)->pick($ann, positionOf($room, 'truth'), positionOf($room, 'loud geese'), $ben->id))
            ->toThrow(ValidationException::class);
    });

    it('refuses blocked words in fakes, which friends in a private room may use', function () {
        [$stranger] = startPublicGame(3);
        [$friend] = startGame(3);

        expect(fn () => app(Game::class)->write($stranger, 'bullshit'))->toThrow(ValidationException::class);

        app(Game::class)->write($friend, 'bullshit');
        expect($friend->answers()->value('text'))->toBe('bullshit');
    });
});

describe('reports', function () {
    it('removes a player once half of the others, and never fewer than two, report them', function (int $players, int $needed) {
        $players = startPublicGame($players);
        $reported = $players->pop();
        $nickname = $reported->nickname;
        app(Game::class)->write($reported, 'a nasty answer');

        reportTogether($players->take($needed - 1), $reported);
        expect($reported->fresh()->left_at)->toBeNull();

        reportTogether([$players[$needed - 1]], $reported);
        expect($reported->fresh())->left_at->not->toBeNull()->nickname->not->toBe($nickname)
            ->and(Report::query()->where('reported_id', $reported->id)->count())->toBe($needed)
            ->and(Report::query()->first())->nickname->toBe($nickname)->answers->toBe(['a nasty answer']);
    })->with([
        'three players' => [3, 2],
        'five players' => [5, 2],
        'six players' => [6, 3],
        'twelve players' => [12, 6],
    ]);

    it('replaces the name of a removed player with their bird, in the language of the room', function () {
        Question::factory()->count(6)->create(['locale' => 'az']);
        $players = seatStrangers(3, 'az');
        $reported = $players->pop();

        app()->setLocale('en');
        reportTogether($players, $reported);

        expect($reported->fresh()->nickname)->toBe(__($reported->bird->label('en'), locale: 'az'))->not->toBe($reported->bird->label('en'));
    });

    it('counts one report per player and none about oneself', function () {
        [$ann, $ben] = startPublicGame(4);

        reportTogether([$ann, $ann, $ann, $ben], $ben);

        expect($ben->fresh()->left_at)->toBeNull()
            ->and(Report::query()->sole()->reporter_id)->toBe($ann->id);
    });

    it('does not wait for the votes of people who have gone', function () {
        $players = startPublicGame(8);
        travel(46)->seconds();
        $players->take(4)->each(fn (Player $player) => app(Game::class)->tick($player));

        reportTogether($players->take(2), $players[3]);

        expect($players[3]->fresh()->left_at)->not->toBeNull();
    });

    it('keeps a removed player out of the same lobby but not out of the next game', function () {
        Question::factory()->count(6)->create();
        [$ann, $ben, $cem, $dia] = seatStrangers(4);
        reportTogether([$ann, $ben], $dia);

        expect(fn () => app(Game::class)->playNow('Dia', 'en', [$dia->id]))->toThrow(ValidationException::class);

        travel(30)->seconds();
        app(Game::class)->tick($ann);

        expect(app(Game::class)->playNow('Dia', 'en', [$dia->id])->room_id)->not->toBe($ann->room_id);
    });

    it('opens a new room when removed players have used up every seat', function () {
        Question::factory()->count(6)->create();
        [$ann] = seatStrangers(11);
        $ann->room->players()->whereKeyNot($ann->id)->limit(10)->get()->each->update(['left_at' => now()]);
        Player::query()->where('nickname', 'Player 11')->update(['left_at' => null]);

        $last = app(Game::class)->playNow('Last', 'en');
        $next = app(Game::class)->playNow('Next', 'en');

        expect($last->room_id)->toBe($ann->room_id)
            ->and($next->room_id)->not->toBe($ann->room_id);
    });

    it('is not for private rooms, where the host decides', function () {
        [$ann, $ben] = seatPlayers(3);

        expect(fn () => app(Game::class)->report($ann, $ben))->toThrow(AuthorizationException::class)
            ->and(Report::query()->count())->toBe(0);
    });
});
