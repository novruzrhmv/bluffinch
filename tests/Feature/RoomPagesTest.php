<?php

use App\Enums\Phase;
use App\Events\RoomMoved;
use App\Models\Answer;
use App\Models\Player;
use App\Models\Question;
use App\Models\Room;
use App\Services\Game;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Str;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;

use function Pest\Laravel\freezeSecond;
use function Pest\Laravel\get;
use function Pest\Laravel\travel;

uses(LazilyRefreshDatabase::class);

beforeEach(fn () => freezeSecond());

/**
 * Opens the room page on this player's phone.
 */
function phoneOf(Player $player): Testable
{
    session(["seats.{$player->room_id}" => $player->id]);

    return Livewire::test('pages::room', ['code' => $player->room->code]);
}

/**
 * @return array<int, string> the HTML of each choice, by position
 */
function choicesOn(Testable $phone): array
{
    preg_match_all('/<li wire:key="option-(\d+)".*?<\/li>/s', $phone->html(), $matches);

    return array_combine($matches[1], $matches[0]);
}

describe('entering a room', function () {
    it('opens a room and seats its owner', function () {
        Livewire::test('pages::start')
            ->set(['nickname' => 'Ann', 'rounds' => 4, 'locale' => 'az'])
            ->call('open')
            ->assertHasNoErrors()
            ->assertRedirect(route('room', Room::query()->value('code')));

        $room = Room::query()->sole();

        expect($room)->round_count->toBe(4)->locale->toBe('az')
            ->and(session("seats.{$room->id}"))->toBe($room->players()->value('id'));
    });

    it('stops one address from filling the server with rooms', function () {
        foreach (range(1, 20) as $number) {
            Livewire::test('pages::start')->set('nickname', 'Ann')->call('open')->assertHasNoErrors();
        }

        Livewire::test('pages::start')->set('nickname', 'Ann')->call('open')->assertHasErrors('nickname');

        expect(Room::query()->count())->toBe(20);
    });

    it('finds a room by a code typed in small letters', function () {
        Livewire::test('pages::join')->set('code', ' bcdf ')->call('find')->assertRedirect(route('room', 'BCDF'));
        Livewire::test('pages::join')->set('code', 'BC1')->call('find')->assertHasErrors('code');
    });

    it('sends an unknown code back and stops guessing after twenty tries', function () {
        $room = app(Game::class)->open('Ann', 'en')->room;

        foreach (range(1, 20) as $number) {
            get('/r/AAAA')->assertRedirect(route('join'));
        }

        get("/r/{$room->code}")->assertTooManyRequests();

        session(["seats.{$room->id}" => $room->players()->value('id')]);

        get("/r/{$room->code}")->assertOk();
    });

    it('gives one seat per visitor', function () {
        $ann = app(Game::class)->open('Ann', 'en');

        Livewire::test('pages::room', ['code' => $ann->room->code])
            ->assertSee('Take a seat')
            ->set('nickname', 'Ben')
            ->call('join')
            ->assertSee('Waiting for Ann to start.')
            ->set('nickname', 'Ben again')
            ->call('join')
            ->assertForbidden();

        expect($ann->room->players()->pluck('nickname')->all())->toBe(['Ann', 'Ben']);
    });

    it('counts opening the page as being seen, so a reload does not cost the seat', function () {
        $ann = app(Game::class)->open('Ann', 'en');
        travel(40)->seconds();

        phoneOf($ann);
        travel(10)->seconds();

        expect($ann->fresh()->isPresent())->toBeTrue();
    });

    it('fills in the nickname used last time, so a second room takes one tap', function () {
        Livewire::test('pages::start')->set('nickname', 'Ann')->call('open');
        Livewire::test('pages::start')->assertSet('nickname', 'Ann');

        $ben = app(Game::class)->open('Ben', 'en');
        Livewire::test('pages::room', ['code' => $ben->room->code])->assertSet('nickname', 'Ann');
    });

    it('gives the seat back to a player who closed the page', function () {
        $players = startGame(3);
        phoneOf($players[1])->set('answer', 'a fake')->call('write');
        endPhase($players[0]);

        Livewire::test('pages::room', ['code' => $players[1]->room->code])
            ->assertSee('Which one is true?')
            ->set('position', positionOf($players[1]->room, 'truth'))
            ->call('pick')
            ->assertHasNoErrors();

        expect($players[1]->room->fresh()->readyPlayerIds()->all())->toBe([$players[1]->id]);
    });

    it('shows visitors nothing of a running game and ignores their moves', function () {
        $room = startGame(3)[0]->room->fresh();

        Livewire::test('pages::room', ['code' => $room->code])
            ->assertSee('This game has already started.')
            ->assertDontSee($room->round()->question->prompt)
            ->set('answer', 'a fake from outside')
            ->call('write');

        expect($room->round()->answers()->count())->toBe(1);
    });

    it('escapes nicknames and answers', function () {
        $players = startGame(3);
        $players[0]->update(['nickname' => '<b>Ann</b>']);

        foreach ($players as $index => $player) {
            app(Game::class)->write($player, "<i>fake {$index}</i>");
        }

        $picking = phoneOf($players[1])->html();
        app(Game::class)->pick($players[1], positionOf($players[0]->room, '<i>fake 0</i>'));
        endPhase($players[0]);
        $reveal = phoneOf($players[1])->html();

        expect($picking)->toContain('&lt;i&gt;fake 0&lt;/i&gt;')->not->toContain('<i>')
            ->and($reveal)->toContain('&lt;b&gt;Ann&lt;/b&gt;')->not->toContain('<b>Ann')->not->toContain('<i>fake');
    });
});

describe('leaving', function () {
    it('gives up the seat, so the player starts again as a visitor', function () {
        [, $ben] = seatPlayers(3)->all();

        phoneOf($ben)->call('leave')->assertRedirect(route('home'));

        Livewire::test('pages::room', ['code' => $ben->room->code])->assertSee('Take a seat');
        $this->assertModelMissing($ben);
    });

    it('leaves an open door when the last player goes, and the next one in becomes host', function () {
        $ann = app(Game::class)->open('Ann', 'en');
        phoneOf($ann)->call('leave');

        Livewire::test('pages::room', ['code' => $ann->room->code])
            ->assertDontSee('Host:')
            ->set('nickname', 'Ben')->call('join')->assertHasNoErrors();

        expect($ann->room->host()->nickname)->toBe('Ben');
    });

    it('keeps out a player the host removed', function () {
        [$ann, $ben] = seatPlayers(3)->all();

        phoneOf($ann)->call('remove', $ben->id)->assertDontSee('Player 2');

        phoneOf($ben)->assertSee('The host removed you from this room.')->assertDontSee('Take a seat')
            ->set('nickname', 'Back again')->call('join')->assertForbidden();
        expect($ann->room->players()->count())->toBe(2);
    });

    it('offers and allows removing only to the host', function () {
        [, $ben, $cem] = seatPlayers(3)->all();

        phoneOf($ben)->assertDontSee('Remove a player')->call('remove', $cem->id)->assertOk();

        $this->assertModelExists($cem);
    });
});

describe('tagging', function () {
    it('shows who caught whom and who was blamed for nothing', function () {
        $players = startGame(4);
        [$ann, $ben, $cem, $dan] = $players->all();
        $players->each(fn (Player $player, int $index) => app(Game::class)->write($player, "fake {$index}"));
        $room = $ann->room;
        $truth = positionOf($room, 'truth');
        $tag = fn (Player $player, Player $suspect) => phoneOf($player)
            ->set('position', $truth)
            ->set('taggedPosition', positionOf($room, 'fake 0'))
            ->set('taggedPlayerId', $suspect->id)
            ->call('pick')
            ->assertHasNoErrors();

        $tag($ben, $ann);
        $tag($cem, $dan);
        $tag($dan, $cem);

        phoneOf($ann)->set('position', $truth)->set('taggedPosition', '')->set('taggedPlayerId', '')->call('pick')
            ->assertHasNoErrors()
            ->assertSeeInOrder([
                'Fake 0', 'Guessed the author: Player 2.', 'Wrongly blamed: Player 4 (by Player 3).', 'Wrongly blamed: Player 3 (by Player 4).',
            ]);
    });

    it('asks for both halves of a guess and keeps the pick open', function () {
        [$ann, $ben, $cem] = startGame(3)->all();
        collect([$ann, $ben, $cem])->each(fn (Player $player, int $index) => app(Game::class)->write($player, "fake {$index}"));

        phoneOf($ben)
            ->set('position', positionOf($ann->room, 'truth'))
            ->set('taggedPlayerId', $cem->id)
            ->call('pick')
            ->assertHasErrors('tag')
            ->assertSee('Which one is true?');
    });
});

it('shows every answer in the same letter case', function (string $locale, string $text, string $shown) {
    expect((new Answer(['text' => $text]))->shown($locale))->toBe($shown);
})->with([
    ['en', 'old SOCKS', 'Old socks'],
    ['en', 'IRIS', 'Iris'],
    ['az', 'İLAN VƏ IŞIQ', 'İlan və ışıq'],
    ['az', 'ilan', 'İlan'],
    ['az', 'IŞIQ', 'Işıq'],
    ['az', 'öküz', 'Öküz'],
]);

it('takes the whole table to another game', function () {
    [$ann, $ben] = finishGame(3)->all();

    $bensPhone = phoneOf($ben)->assertSee('Waiting for Player 1 to start another game.')->assertDontSee('Play again');
    phoneOf($ann)->call('playAgain')->assertHasNoErrors()->assertSee('3 of 12 seats taken');

    session(["seats.{$ben->room_id}" => $ben->id]);
    $bensPhone->call('tick')->assertSee('Waiting for Player 1 to start.');
});

it('gives tied players the same place, so the list never ranks one above the other', function () {
    [$ann, $ben, $cem] = finishGame(3)->all();
    Player::query()->whereKey([$ann->id, $ben->id])->update(['score' => 5]);
    Player::query()->whereKey($cem->id)->update(['score' => 2]);

    preg_match_all('/wire:key="score-(\d+)".*?>(\d+)<\/span>/s', phoneOf($cem)->html(), $places);

    expect(array_combine($places[1], $places[2]))->toEqual([$ann->id => '1', $ben->id => '1', $cem->id => '3']);
});

it('names who is already seated, so a visitor can tell it is the right room', function () {
    $ann = app(Game::class)->open('Ann', 'en');
    app(Game::class)->join($ann->room, 'Ben');

    Livewire::test('pages::room', ['code' => $ann->room->code])->assertSee('Already here: Ann, Ben.');
});

it('clears old choices on a phone that slept through a whole game', function () {
    [$ann, $ben] = startGame(3)->all();
    endPhase($ann);
    $phone = phoneOf($ben)->set('position', 2)->set('taggedPlayerId', $ann->id);

    foreach (range(1, 8) as $phase) {
        endPhase($ann);
    }
    app(Game::class)->playAgain($ann);
    app(Game::class)->start($ann);
    endPhase($ann);

    $phone->call('tick')->assertSee('Which one is true?')->assertSet('position', null)->assertSet('taggedPlayerId', null);
});

describe('the reveal stage', function () {
    it('opens the lies nobody picked first, asks about each answer before it tells, and ends with the truth and its reason', function () {
        $players = startGame(3, question: ['prompt' => 'Finches collect ____.', 'answer' => 'blue thread', 'explanation' => 'It hides the nest.']);
        [$ann, $ben, $cem] = $players->all();
        $players->each(fn (Player $player, int $index) => app(Game::class)->write($player, "fake {$index}"));
        Answer::query()->where('text', 'fake 2')->update(['position' => 9]);
        app(Game::class)->pick($ben, positionOf($ann->room, 'fake 0'));
        app(Game::class)->pick($cem, positionOf($ann->room, 'fake 0'));
        endPhase($ann);

        phoneOf($ben)->assertSeeInOrder([
            'Lies nobody picked', 'Fake 1', 'Written by you.', 'Fake 2', 'Written by Player 3.',
            'Fake 0', 'True or a lie?', 'Lie', 'Written by', '+4', 'Player 1', 'Picked by', 'You', 'Player 3',
            'blue thread', 'It hides the nest.', 'True or a lie?', 'True', 'Written by', 'Nobody', 'Picked by', 'Nobody',
        ]);
    });

    it('sums the round up with the truth first, then what the player picked, then every lie', function () {
        $players = startGame(3, question: ['prompt' => 'Finches collect ____.', 'answer' => 'blue thread', 'explanation' => 'It hides the nest.']);
        [$ann, $ben, $cem] = $players->all();
        $players->each(fn (Player $player, int $index) => app(Game::class)->write($player, "fake {$index}"));
        Answer::query()->where('text', 'fake 2')->update(['position' => 9]);
        app(Game::class)->pick($ann, positionOf($ann->room, 'truth'));
        app(Game::class)->pick($ben, positionOf($ann->room, 'fake 0'));
        app(Game::class)->pick($cem, positionOf($ann->room, 'truth'));

        $recap = Str::between(phoneOf($ben)->html(), "view === 'recap'", "view === 'scores'");

        expect(Str::squish(strip_tags(Str::after($recap, '>'))))
            ->toMatch('/True Finches collect blue thread\. It hides the nest\. Picked by \+3 each Player 1 Player 3'
                .' You picked “Fake 0” It was a lie\. Written by Player 1\. You fooled Nobody this time'
                .' The lies “Fake 0” Written by \+2 Player 1 Picked by You Lies nobody picked “Fake 1” Written by you\. “Fake 2” Written by Player 3\./');
    });

    it('gives nobody the points for a lie the game added itself', function () {
        [$ann, $ben] = startGame(3, question: ['decoys' => ['planted fake']])->all();
        app(Game::class)->write($ann, 'fake 0');
        endPhase($ann);
        app(Game::class)->pick($ben, positionOf($ann->room, 'planted fake'));
        endPhase($ann);

        phoneOf($ben)->assertSeeInOrder(['Planted fake', 'Written by', 'The game', 'Picked by', 'You', 'You picked', 'Written by the game.'])
            ->assertDontSee('+2');
    });

    it('shows double points in the last round, as they are counted', function () {
        [$ann, $ben, $cem] = startGame(3)->all();
        Room::query()->whereKey($ann->room_id)->update(['round_count' => 1]);
        app(Game::class)->write($ann, 'fake 0');
        endPhase($ann);
        app(Game::class)->pick($ben, positionOf($ann->room, 'fake 0'));
        app(Game::class)->pick($cem, positionOf($ann->room, 'truth'));
        endPhase($ann);

        phoneOf($ann)->assertSeeInOrder(['Written by', '+4', 'You', 'Picked by', 'Written by', 'Nobody', 'Picked by', '+6', 'You fooled', '+4']);
        expect($ann->fresh()->score)->toBe(4)->and($cem->fresh()->score)->toBe(6);
    });
});

describe('secrets', function () {
    it('never sends the truth while players write', function () {
        $ben = startGame(3)[1];

        phoneOf($ben)
            ->assertSee('Write a fake answer')
            ->assertDontSee($ben->room->fresh()->round()->question->answer)
            ->set('answer', 'a fake')
            ->call('write')
            ->assertSee('Your fake is in.')
            ->assertDontSee($ben->room->fresh()->round()->question->answer);
    });

    it('makes the truth look exactly like a fake while players pick', function () {
        $players = startGame(3);
        $room = $players[0]->room;

        foreach ($players as $index => $player) {
            app(Game::class)->write($player, "fake {$index}");
        }

        // Typed in capitals, which would give a fake away if it were shown as written.
        $room->fresh()->round()->answers()->where('text', 'fake 0')->first()->update(['text' => 'FAKE 0']);

        $phone = phoneOf($players[1]);
        $truth = positionOf($room, 'truth');
        $fake = positionOf($room, 'FAKE 0');
        $choices = choicesOn($phone);
        $round = $room->fresh()->round();

        expect($choices)->toHaveCount(4)
            ->and(strtr($choices[$truth], [Str::ucfirst(Str::lower($round->question->answer)) => 'X', "\"option-{$truth}\"" => '', "value=\"{$truth}\"" => '']))
            ->toBe(strtr($choices[$fake], ['Fake 0' => 'X', "\"option-{$fake}\"" => '', "value=\"{$fake}\"" => '']));

        $phone->assertDontSee('FAKE 0')->assertDontSee($round->question->answer);

        expect(implode($choices))->not->toContain($players[0]->nickname)->not->toContain($players[2]->nickname)
            ->and(array_keys($phone->snapshot['data']))->toEqualCanonicalizing([
                'roomId', 'stage', 'nickname', 'answer', 'position', 'taggedPosition', 'taggedPlayerId',
            ]);
    });

    it('tells the public channel only how far the room is', function () {
        Event::fake([RoomMoved::class]);
        $this->withoutDefer();

        $players = startGame(3);
        app(Game::class)->write($players[0], 'a fake');

        Event::assertDispatched(RoomMoved::class, fn (RoomMoved $event) => $event->broadcastWith() === [
            'game' => 1, 'phase' => 'writing', 'round' => 1, 'ready' => [$players[0]->id], 'seated' => 3,
        ]);

        endPhase($players[1]);

        Event::assertDispatched(RoomMoved::class, fn (RoomMoved $event) => $event->broadcastWith() === [
            'game' => 1, 'phase' => 'picking', 'round' => 1, 'ready' => [], 'seated' => 3,
        ]);
    });

    it('does not count players who left as ready', function () {
        $players = startGame(4);
        $game = app(Game::class);

        $game->write($players[0], 'a fake');
        $game->leave($players[0]);

        expect($players[1]->room->fresh()->progress())->toMatchArray(['ready' => [], 'seated' => 3]);
    });
});

it('plays a whole game through the pages', function (string $locale) {
    app()->setLocale($locale);
    session(['locale' => $locale]);

    Question::factory()->count(3)->create(['locale' => $locale]);
    $game = app(Game::class);
    $ann = $game->open('Ann', $locale, 3);
    $players = collect([$ann, $game->join($ann->room, 'Ben'), $game->join($ann->room, 'Cem')]);

    phoneOf($ann)->assertSee('Cem')->call('start')->assertHasNoErrors();

    foreach ([1, 2, 3] as $number) {
        foreach ($players as $player) {
            phoneOf($player)->set('answer', "{$player->nickname} {$number}")->call('write')->assertHasNoErrors();
        }

        $truth = positionOf($ann->room, 'truth');

        phoneOf($players[0])->set('position', $truth)->call('pick')->assertHasNoErrors();
        phoneOf($players[1])->set('position', positionOf($ann->room, "Ann {$number}"))->call('pick')->assertHasNoErrors();
        phoneOf($players[2])->call('pick')->assertHasErrors('pick')->set('position', $truth)->call('pick')->assertHasNoErrors()
            ->assertSeeHtmlInOrder([
                "Ann {$number}", __('Written by'), 'Ann', __('Picked by'), 'Ben',
                Str::ucfirst(Str::lower($ann->room->fresh()->round()->question->answer)), __('Picked by'), 'Ann', __('You'),
                __('Scores'),
            ]);

        endPhase($ann);
    }

    expect($ann->room->fresh()->phase)->toBe(Phase::Finished);

    phoneOf($players[1])->assertSeeHtmlInOrder(['Ann', __('Won the game.'), __('Scores')]);
})->with(['en', 'az']);

it('clears the last answer when the next phase begins', function () {
    $players = startGame(3);
    $phone = phoneOf($players[0])->set('answer', 'my fake')->call('write');

    app(Game::class)->write($players[1], 'fake 1');
    app(Game::class)->write($players[2], 'fake 2');

    $phone->call('$refresh')->assertSet('answer', '')->assertSee('Which one is true?');
});
