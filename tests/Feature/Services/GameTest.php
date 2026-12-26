<?php

use App\Enums\Pack;
use App\Enums\Phase;
use App\Models\Answer;
use App\Models\Player;
use App\Models\Question;
use App\Models\Room;
use App\Services\Game;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Validation\ValidationException;

use function Pest\Laravel\freezeSecond;
use function Pest\Laravel\travel;

uses(LazilyRefreshDatabase::class);

beforeEach(fn () => freezeSecond());

/**
 * @return array<int, int>
 */
function scoresOf(Room $room): array
{
    return $room->players()->pluck('score')->all();
}

function refusalOf(Closure $action): ?string
{
    try {
        $action();
    } catch (ValidationException $refusal) {
        return $refusal->getMessage();
    }

    return null;
}

describe('full games', function () {
    it('plays three rounds with three players to the final scores', function () {
        $players = [$ann, $ben, $cem] = startGame(3)->all();
        $game = app(Game::class);
        $room = $ann->room;

        foreach ([1, 2, 3] as $number) {
            expect($room->refresh())->phase->toBe(Phase::Writing)->current_round->toBe($number);

            $game->write($ann, "ann {$number}");
            $game->write($ben, "ben {$number}");
            $game->write($cem, "cem {$number}");

            expect($room->refresh()->phase)->toBe(Phase::Picking);

            $game->pick($ann, positionOf($room, 'truth'));
            $game->pick($ben, positionOf($room, "ann {$number}"));
            $game->pick($cem, positionOf($room, 'truth'), positionOf($room, "ben {$number}"), $ben->id);

            expect($room->refresh()->phase)->toBe(Phase::Reveal);

            endPhase($ann);
        }

        expect($room->refresh())->phase->toBe(Phase::Finished)->phase_ends_at->toBeNull()
            ->and(scoresOf($room))->toBe([20, 0, 16]);
    });

    it('plays twelve rounds with twelve players without repeating a question or a truth position', function () {
        $players = startGame(12, 12);
        $game = app(Game::class);
        $room = $players[0]->room;
        $truthPositions = [];

        foreach (range(1, 12) as $number) {
            $players->each(fn (Player $player) => $game->write($player, "{$player->nickname} lies {$number}"));

            expect($room->refresh()->round()->answers()->pluck('position')->all())->toBe(range(1, 13))
                ->and($room->phase_ends_at->equalTo(now()->addSeconds(59)))->toBeTrue();

            $truthPositions[] = $truth = positionOf($room, 'truth');
            $players->each(fn (Player $player) => $game->pick($player, $truth));

            endPhase($players[0]);
        }

        expect($room->refresh()->phase)->toBe(Phase::Finished)
            ->and(scoresOf($room))->toBe(array_fill(0, 12, 39))
            ->and($room->rounds()->pluck('question_id')->unique())->toHaveCount(12)
            ->and($room->players()->pluck('bird')->unique())->toHaveCount(12)
            ->and(array_unique($truthPositions))->not->toHaveCount(1);
    });
});

describe('scoring', function () {
    it('awards points for picks and tags', function (array $picks, array $expected, array $expectedInLastRound) {
        $players = startGame(3)->all();
        $game = app(Game::class);
        $room = $players[0]->room;

        foreach ([1 => $expected, 3 => $expectedInLastRound] as $round => $points) {
            while ($room->refresh()->current_round < $round) {
                endPhase($players[0]);
            }

            $before = scoresOf($room);

            foreach (['one', 'two', 'three'] as $index => $text) {
                $game->write($players[$index], $text);
            }

            foreach ($picks as $index => [$picked, $tagged, $suspect]) {
                $game->pick(
                    $players[$index],
                    positionOf($room, $picked),
                    $tagged ? positionOf($room, $tagged) : null,
                    $suspect === null ? null : $players[$suspect]->id,
                );
            }

            endPhase($players[0]);

            expect(array_map(fn (int $after, int $start) => $after - $start, scoresOf($room), $before))->toBe($points);
        }
    })->with([
        'picking the truth' => [[0 => ['truth', null, null]], [3, 0, 0], [6, 0, 0]],
        'fooling one player' => [[0 => ['two', null, null]], [0, 2, 0], [0, 4, 0]],
        'fooling two players' => [[0 => ['two', null, null], 2 => ['two', null, null]], [0, 4, 0], [0, 8, 0]],
        'a right tag' => [[0 => ['three', 'two', 1]], [1, 0, 2], [2, 0, 4]],
        'a wrong tag pays the real author' => [[0 => ['three', 'two', 2]], [0, 1, 2], [0, 2, 4]],
        'tagging the truth pays nobody' => [[0 => ['three', 'truth', 1]], [0, 0, 2], [0, 0, 4]],
    ]);

    it('pays nobody when a player picks or tags a stored decoy', function () {
        [$ann, $ben] = startGame(3, question: ['decoys' => ['stored decoy', 'spare decoy']])->all();
        $room = $ann->room;
        endPhase($ann);

        app(Game::class)->pick($ann, positionOf($room, 'stored decoy'), positionOf($room, 'spare decoy'), $ben->id);
        endPhase($ann);

        expect($room->refresh()->phase)->toBe(Phase::Reveal)
            ->and(scoresOf($room))->toBe([0, 0, 0]);
    });
});

describe('writing', function () {
    it('refuses a fake that matches the truth, an alias or another fake with the same message', function (string $text) {
        [$ann, $ben] = startGame(3, question: ['answer' => 'Qız Qalası', 'aliases' => ['Maiden Tower']])->all();
        app(Game::class)->write($ben, 'Çörək');

        $refusal = refusalOf(fn () => app(Game::class)->write($ann, $text));

        expect($refusal)->toBe('Too close to another answer. Try something else.')
            ->and(Answer::query()->whereBelongsTo($ann)->exists())->toBeFalse();
    })->with([
        'truth in capitals' => 'QIZ QALASI',
        'truth without azerbaijani letters' => 'qiz qalasi',
        'alias' => 'maiden  tower!',
        'another fake without azerbaijani letters' => 'corek',
        'truth with an invisible space inside' => "Qız Qa\u{200B}lası",
        'truth in full-width letters' => 'Ｑｉｚ Ｑａｌａｓｉ',
    ]);

    it('keeps numbers that differ only in a decimal point or a minus sign apart', function (string $truth, string $fake) {
        [$ann] = startGame(3, question: ['answer' => $truth])->all();

        app(Game::class)->write($ann, $fake);

        expect(Answer::query()->whereBelongsTo($ann)->exists())->toBeTrue();
    })->with([
        'decimal point' => ['3.5', '35'],
        'decimal comma' => ['3,5', '35'],
        'minus sign' => ['-40', '40'],
    ]);

    it('still treats a thousands separator as the same number', function () {
        [$ann] = startGame(3, question: ['answer' => '1000'])->all();

        expect(refusalOf(fn () => app(Game::class)->write($ann, '1,000')))->toBe('Too close to another answer. Try something else.');
    });

    it('refuses an empty, too long or second answer', function () {
        [$ann] = startGame(3)->all();
        $game = app(Game::class);

        expect(refusalOf(fn () => $game->write($ann, '   ')))->toBe('Write an answer first.')
            ->and(refusalOf(fn () => $game->write($ann, str_repeat('a', 61))))->toBe('Keep it to 60 characters.');

        $game->write($ann, str_repeat('a', 60));

        expect(refusalOf(fn () => $game->write($ann, 'second try')))->toBe('You have already answered.')
            ->and(Answer::query()->whereBelongsTo($ann)->count())->toBe(1);
    });

    it('lets a player who ran out of time still pick', function () {
        [$ann, $ben, $cem] = startGame(3)->all();
        $game = app(Game::class);
        $room = $ann->room;
        $game->write($ann, 'ann');
        $game->write($ben, 'ben');
        endPhase($ann);

        expect(refusalOf(fn () => $game->write($cem, 'late')))->toBe('Time is up.');

        $game->pick($cem, positionOf($room, 'truth'));
        endPhase($ann);

        expect(scoresOf($room))->toBe([0, 0, 3]);
    });

    it('fills a short list with stored decoys', function (array $fakes, array $expected) {
        $players = startGame(3, question: ['answer' => 'truth', 'decoys' => ['decoy a', 'decoy b']])->all();

        foreach ($fakes as $index => $fake) {
            app(Game::class)->write($players[$index], $fake);
        }

        if (count($fakes) < 3) {
            endPhase($players[0]);
        }

        expect($players[0]->room->refresh()->round()->answers()->pluck('text')->sort()->values()->all())->toBe($expected);
    })->with([
        'nobody wrote' => [[], ['decoy a', 'decoy b', 'truth']],
        'one wrote' => [['x'], ['decoy a', 'decoy b', 'truth', 'x']],
        'two wrote' => [['x', 'y'], ['decoy a', 'truth', 'x', 'y']],
        'all wrote' => [['x', 'y', 'z'], ['truth', 'x', 'y', 'z']],
        'a fake matches a decoy' => [['Decoy A', 'y'], ['Decoy A', 'decoy b', 'truth', 'y']],
    ]);

    it('stops a player from probing for the truth with one guess after another', function () {
        [$ann] = startGame(3, question: ['answer' => 'umbrella'])->all();
        $game = app(Game::class);

        foreach (range(1, 5) as $try) {
            expect(refusalOf(fn () => $game->write($ann, 'umbrella')))->toContain('Too close');
        }

        expect(refusalOf(fn () => $game->write($ann, 'something else')))->toBe('Too many tries. Sit this one out.');

        endPhase($ann);
        endPhase($ann);
        endPhase($ann);

        expect(refusalOf(fn () => $game->write($ann, 'something else')))->toBeNull();
    });
});

describe('picking', function () {
    it('refuses moves that are not allowed and saves nothing', function (Closure $pick, string $message) {
        $players = startGame(3)->all();
        $room = $players[0]->room;

        foreach (['one', 'two', 'three'] as $index => $text) {
            app(Game::class)->write($players[$index], $text);
        }

        $refusal = refusalOf(fn () => $pick(app(Game::class), $room, ...$players));

        expect($refusal)->toBe($message)
            ->and($room->refresh()->round()->picks()->count())->toBe(0);
    })->with([
        'own answer' => [
            fn (Game $game, Room $room, Player $ann) => $game->pick($ann, positionOf($room, 'one')),
            'You cannot pick your own answer.',
        ],
        'unknown answer' => [
            fn (Game $game, Room $room, Player $ann) => $game->pick($ann, 99),
            'Pick one of the answers.',
        ],
        'tag on own answer' => [
            fn (Game $game, Room $room, Player $ann, Player $ben) => $game->pick($ann, positionOf($room, 'two'), positionOf($room, 'one'), $ben->id),
            'To catch a liar, choose an answer and its author.',
        ],
        'tag naming oneself' => [
            fn (Game $game, Room $room, Player $ann) => $game->pick($ann, positionOf($room, 'two'), positionOf($room, 'two'), $ann->id),
            'To catch a liar, choose an answer and its author.',
        ],
        'tag without a name' => [
            fn (Game $game, Room $room, Player $ann) => $game->pick($ann, positionOf($room, 'two'), positionOf($room, 'two')),
            'To catch a liar, choose an answer and its author.',
        ],
        'tag without an answer' => [
            fn (Game $game, Room $room, Player $ann, Player $ben) => $game->pick($ann, positionOf($room, 'two'), null, $ben->id),
            'To catch a liar, choose an answer and its author.',
        ],
        'tag naming a player from another room' => [
            fn (Game $game, Room $room, Player $ann) => $game->pick($ann, positionOf($room, 'two'), positionOf($room, 'two'), $game->open('Stranger', 'en')->id),
            'To catch a liar, choose an answer and its author.',
        ],
    ]);

    it('counts only the first pick', function () {
        [$ann] = startGame(3)->all();
        $room = $ann->room;
        endPhase($ann);
        app(Game::class)->pick($ann, positionOf($room, 'truth'));

        $refusal = refusalOf(fn () => app(Game::class)->pick($ann, positionOf($room, 'truth')));

        expect($refusal)->toBe('You have already picked.')
            ->and($room->refresh()->round()->picks()->count())->toBe(1);
    });
});

describe('reveal', function () {
    it('builds up from the fakes nobody believed to the biggest lie, then the truth', function () {
        [$ann, $ben, $cem, $dan] = startGame(4)->all();
        $game = app(Game::class);
        $room = $ann->room;

        foreach (['ann' => $ann, 'ben' => $ben, 'cem' => $cem, 'dan' => $dan] as $name => $player) {
            $game->write($player, "by {$name}");
        }

        $game->pick($ann, positionOf($room, 'by cem'));
        $game->pick($ben, positionOf($room, 'by cem'));
        $game->pick($cem, positionOf($room, 'by dan'));
        $game->pick($dan, positionOf($room, 'truth'));

        $steps = $room->fresh()->round()->revealSteps()->map(fn ($answers) => $answers->pluck('text')->sort()->values()->all());

        expect($steps->all())->toBe([['by ann', 'by ben'], ['by dan'], ['by cem'], [$room->fresh()->round()->question->answer]]);
    });

    it('takes longer when there is more to open', function () {
        $secondsAfter = function (array $picks) {
            $players = startGame(3);
            $game = app(Game::class);
            $room = $players[0]->room;

            $players->each(fn (Player $player, int $index) => $game->write($player, "fake {$index}"));
            $players->each(fn (Player $player, int $index) => $game->pick($player, positionOf($room, $picks[$index])));

            return (int) now()->diffInSeconds($room->fresh()->phase_ends_at);
        };

        expect($secondsAfter(['truth', 'truth', 'truth']))->toBe(6 + 9 + 18)
            ->and($secondsAfter(['fake 1', 'fake 2', 'fake 0']))->toBe(3 * 6 + 9 + 18);
    });
});

describe('timing', function () {
    it('does not move on before the time is up', function () {
        [$ann] = startGame(3)->all();

        travel(59)->seconds();
        app(Game::class)->tick($ann);

        expect($ann->room->refresh()->phase)->toBe(Phase::Writing);
    });

    it('gives 60 seconds to write and 20 plus 3 per answer to pick', function () {
        [$ann] = startGame(3, question: ['decoys' => ['stored decoy', 'spare decoy']])->all();
        $room = $ann->room;
        $seconds = fn () => (int) now()->diffInSeconds($room->refresh()->phase_ends_at);

        expect($seconds())->toBe(60);

        endPhase($ann);
        expect($seconds())->toBe(29);
    });

    it('refuses a late answer or pick even when no phone has reported the end yet', function () {
        [$ann, $ben] = startGame(3)->all();
        $game = app(Game::class);
        $room = $ann->room;

        travel(60)->seconds();
        expect(refusalOf(fn () => $game->write($ann, 'late')))->toBe('Time is up.');

        endPhase($ben);
        $truth = positionOf($room, 'truth');

        travel(29)->seconds();
        expect(refusalOf(fn () => $game->pick($ann, $truth)))->toBe('Time is up.')
            ->and($room->refresh()->round()->answers()->whereBelongsTo($ann)->exists())->toBeFalse()
            ->and($room->round()->picks()->count())->toBe(0);
    });

    it('moves on and scores once when every phone reports the end of the same phase', function () {
        $players = startGame(3);
        $room = $players[0]->room;
        endPhase($players[0]);
        app(Game::class)->pick($players[0], positionOf($room, 'truth'));
        travel(90)->seconds();

        $players->each(fn (Player $player) => app(Game::class)->tick($player));

        expect($room->refresh())->phase->toBe(Phase::Reveal)->current_round->toBe(1)
            ->and(scoresOf($room))->toBe([3, 0, 0]);
    });
});

describe('dropped connections', function () {
    it('stops waiting for a player unseen for 45 seconds and keeps their seat and score', function () {
        [$ann, $ben, $cem] = startGame(3)->all();
        $game = app(Game::class);
        $room = $ann->room;
        Player::query()->where('id', $cem->id)->increment('score', 5);
        $game->write($ann, 'ann');
        $game->write($ben, 'ben');

        travel(44)->seconds();
        $game->tick($ann);
        $game->tick($ben);
        expect($room->refresh()->phase)->toBe(Phase::Writing);

        travel(1)->seconds();
        $game->tick($ann);
        expect($room->refresh()->phase)->toBe(Phase::Picking);

        $game->pick($cem, positionOf($room, 'ann'));
        expect($room->refresh()->phase)->toBe(Phase::Picking)
            ->and(scoresOf($room))->toBe([0, 0, 5]);
    });

    it('keeps the phase open when the last connected player leaves', function () {
        [$ann] = startGame(3)->all();
        travel(45)->seconds();

        app(Game::class)->leave($ann);

        expect($ann->room->refresh()->phase)->toBe(Phase::Writing);
    });

    it('moves one phase at a time when the first phone returns to a deserted room', function () {
        [$ann, $ben] = startGame(3)->all();
        travel(10)->minutes();

        app(Game::class)->tick($ann);
        app(Game::class)->tick($ben);

        expect($ann->room->refresh())->phase->toBe(Phase::Picking)->current_round->toBe(1);
    });
});

describe('host', function () {
    it('passes to the longest-seated player when the host leaves, and the game goes on', function () {
        [$ann, $ben, $cem] = startGame(3)->all();
        $game = app(Game::class);
        $game->write($ben, 'ben');
        $game->write($cem, 'cem');

        $game->leave($ann);

        expect($ann->room->refresh())->phase->toBe(Phase::Picking)
            ->and($ann->room->host()->is($ben))->toBeTrue()
            ->and(refusalOf(fn () => $game->tick($ann)))->toBe('You are no longer in this game.');
    });

    it('passes on while the host is unseen and returns with them', function () {
        Question::factory()->count(3)->create();
        [$ann, $ben] = seatPlayers(3)->all();
        travel(45)->seconds();

        app(Game::class)->tick($ben);
        expect($ann->room->host()->is($ben))->toBeTrue();

        app(Game::class)->tick($ann);
        expect($ann->room->host()->is($ann))->toBeTrue();
    });

    it('can remove a player, whose seat is free again in the lobby', function () {
        [$ann, $ben] = seatPlayers(12)->all();

        app(Game::class)->remove($ann, $ben);
        app(Game::class)->join($ann->room, 'Newcomer');

        expect($ann->room->players()->pluck('nickname'))->toHaveCount(12)->toContain('Newcomer')->not->toContain('Player 2');
    });

    it('is the only one who can start the game or remove a player', function () {
        Question::factory()->count(3)->create();
        [$ann, $ben, $cem] = seatPlayers(3)->all();
        $game = app(Game::class);

        expect(fn () => $game->start($ben))->toThrow(AuthorizationException::class)
            ->and(fn () => $game->remove($ben, $cem))->toThrow(AuthorizationException::class)
            ->and($ann->room->refresh()->phase)->toBe(Phase::Lobby)
            ->and($ann->room->players()->count())->toBe(3);
    });

    it('cannot remove a player from another room', function () {
        [$ann] = seatPlayers(3)->all();
        $stranger = app(Game::class)->open('Stranger', 'en');

        expect(fn () => app(Game::class)->remove($ann, $stranger))->toThrow(AuthorizationException::class);
        $this->assertModelExists($stranger);
    });
});

describe('another game', function () {
    it('starts over with everyone who stayed and frees the seats of those who left', function () {
        [$ann, $ben, $cem] = finishGame(3)->all();
        $game = app(Game::class);
        $game->leave($cem);

        $game->playAgain($ann);
        $game->join($ann->room, 'Player 3');

        expect($ann->room->refresh())->phase->toBe(Phase::Lobby)->current_round->toBe(0)
            ->and(scoresOf($ann->room))->toBe([0, 0, 0])
            ->and($ann->room->seatedPlayers()->pluck('id')->all())->toContain($ann->id, $ben->id)->not->toContain($cem->id);

        $game->start($ann);

        expect($ann->room->refresh())->phase->toBe(Phase::Writing)->current_round->toBe(1)
            ->and($ann->room->round()->answers()->count())->toBe(1);
    });

    it('asks unseen questions first and repeats old ones only when those run out', function () {
        $ann = finishGame(3)[0];
        $unseenIds = Question::factory()->count(6)->create()->modelKeys();
        $playAgain = function (int $game) use ($ann) {
            Room::query()->where('id', $ann->room_id)->update(['phase' => Phase::Finished, 'round_count' => 6]);
            app(Game::class)->playAgain($ann);
            app(Game::class)->start($ann);

            return $ann->room->rounds()->where('game', $game)->pluck('question_id');
        };

        expect($playAgain(2)->all())->toEqualCanonicalizing($unseenIds)
            ->and($playAgain(3)->unique())->toHaveCount(6);
    });

    it('waits for the last round and the host', function () {
        [$ann, $ben] = startGame(3)->all();
        $game = app(Game::class);

        expect(refusalOf(fn () => $game->playAgain($ann)))->toBe('This game is still going.')
            ->and(fn () => $game->playAgain($ben))->toThrow(AuthorizationException::class)
            ->and($ann->room->refresh()->phase)->toBe(Phase::Writing);
    });
});

describe('lobby', function () {
    it('refuses a thirteenth player', function () {
        $room = seatPlayers(12)[0]->room;

        expect(refusalOf(fn () => app(Game::class)->join($room, 'Late')))->toBe('This room is full.')
            ->and($room->players()->count())->toBe(12);
    });

    it('refuses to join a started game', function () {
        $room = startGame(3)[0]->room;

        expect(refusalOf(fn () => app(Game::class)->join($room, 'Late')))->toBe('This game has already started.')
            ->and($room->players()->count())->toBe(3);
    });

    it('refuses a nickname that is missing, too long or taken', function (string $nickname, string $message) {
        $room = app(Game::class)->open('Gülşən', 'en')->room;

        expect(refusalOf(fn () => app(Game::class)->join($room, $nickname)))->toBe($message)
            ->and($room->players()->count())->toBe(1);
    })->with([
        'missing' => ['  ', 'Enter a nickname.'],
        'too long' => ['Seventeen letters', 'Keep it to 16 characters.'],
        'taken in other letters' => ['gulsen', 'Someone here already has that name.'],
    ]);

    it('leaves no empty room behind when the host has no nickname', function () {
        expect(refusalOf(fn () => app(Game::class)->open('', 'en')))->toBe('Enter a nickname.')
            ->and(Room::query()->count())->toBe(0);
    });

    it('refuses unsupported room settings', function (string $locale, int $rounds) {
        expect(fn () => app(Game::class)->open('Ann', $locale, $rounds))->toThrow(ValidationException::class)
            ->and(Room::query()->count())->toBe(0);
    })->with([
        'too few rounds' => ['en', 2],
        'too many rounds' => ['en', 13],
        'unknown language' => ['fr', 6],
    ]);

    it('does not start with two players or a pack that is too small', function () {
        Question::factory()->count(2)->create();
        $players = seatPlayers(2);
        $game = app(Game::class);

        expect(refusalOf(fn () => $game->start($players[0])))->toBe('You need at least 3 players.');

        $game->join($players[0]->room, 'Player 3');

        expect(refusalOf(fn () => $game->start($players[0])))->toBe('This pack has too few questions.')
            ->and($players[0]->room->refresh()->phase)->toBe(Phase::Lobby);
    });

    it('asks only questions in the language and pack of the room', function () {
        Question::factory()->count(5)->create(['locale' => 'en', 'pack' => Pack::OddLaws]);
        Question::factory()->count(5)->create(['locale' => 'az', 'pack' => Pack::LostWords]);
        $expected = Question::factory()->count(3)->create(['locale' => 'az', 'pack' => Pack::OddLaws]);
        $game = app(Game::class);
        $host = $game->open('Ann', 'az', 3, Pack::OddLaws);
        $game->join($host->room, 'Ben');
        $game->join($host->room, 'Cem');

        $game->start($host);

        expect($host->room->rounds()->pluck('question_id')->sort()->values()->all())->toBe($expected->modelKeys());
    });
});
