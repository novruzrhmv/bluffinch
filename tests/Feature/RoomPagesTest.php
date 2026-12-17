<?php

use App\Enums\Phase;
use App\Events\RoomMoved;
use App\Models\Player;
use App\Models\Question;
use App\Models\Room;
use App\Services\Game;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Event;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;

use function Pest\Laravel\freezeSecond;
use function Pest\Laravel\get;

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
    preg_match_all('/<label wire:key="option-(\d+)".*?<\/label>/s', $phone->html(), $matches);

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

        expect($picking)->toContain('&lt;i&gt;fake 0&lt;/i&gt;')->not->toContain('<i>fake')
            ->and($reveal)->toContain('&lt;b&gt;Ann&lt;/b&gt;')->not->toContain('<b>Ann')->not->toContain('<i>fake');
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

        $phone = phoneOf($players[1]);
        $truth = positionOf($room, 'truth');
        $fake = positionOf($room, 'fake 0');
        $choices = choicesOn($phone);
        $round = $room->fresh()->round();

        expect($choices)->toHaveCount(4)
            ->and(strtr($choices[$truth], [$round->question->answer => 'X', "\"option-{$truth}\"" => '', "value=\"{$truth}\"" => '']))
            ->toBe(strtr($choices[$fake], ['fake 0' => 'X', "\"option-{$fake}\"" => '', "value=\"{$fake}\"" => '']));

        $phone->assertDontSee($players[0]->nickname)->assertDontSee($players[2]->nickname);

        expect(array_keys($phone->snapshot['data']))->toEqualCanonicalizing(['roomId', 'stage', 'nickname', 'answer', 'position']);
    });

    it('tells the public channel only how far the room is', function () {
        Event::fake([RoomMoved::class]);
        $this->withoutDefer();

        $players = startGame(3);
        app(Game::class)->write($players[0], 'a fake');

        Event::assertDispatched(RoomMoved::class, fn (RoomMoved $event) => $event->broadcastWith() === [
            'phase' => 'writing', 'round' => 1, 'ready' => 1, 'seated' => 3,
        ]);

        endPhase($players[1]);

        Event::assertDispatched(RoomMoved::class, fn (RoomMoved $event) => $event->broadcastWith() === [
            'phase' => 'picking', 'round' => 1, 'ready' => 0, 'seated' => 3,
        ]);
    });

    it('does not count players who left as ready', function () {
        $players = startGame(4);
        $game = app(Game::class);

        $game->write($players[0], 'a fake');
        $game->leave($players[0]);

        expect($players[1]->room->fresh()->progress())->toMatchArray(['ready' => 0, 'seated' => 3]);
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
                "Ann {$number}", __('Fooled :names.', ['names' => 'Ben']),
                $ann->room->fresh()->round()->question->answer, __('The truth. Found by :names.', ['names' => 'Ann, Cem']),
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
