<?php

use App\Models\Player;
use App\Models\Report;
use App\Models\Room;
use App\Models\User;
use App\Services\Game;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;

use function Pest\Laravel\artisan;
use function Pest\Laravel\freezeSecond;
use function Pest\Laravel\get;
use function Pest\Laravel\travel;
use function Pest\Laravel\withBasicAuth;

uses(LazilyRefreshDatabase::class);

beforeEach(fn () => freezeSecond());

function publicPhoneOf(Player $player): Testable
{
    session(["seats.{$player->room_id}" => $player->id]);

    return Livewire::test('pages::room', ['code' => $player->room->code]);
}

describe('play now', function () {
    it('takes a stranger to their seat and remembers the nickname', function () {
        Livewire::test('pages::play')->set('nickname', 'Ann')->call('play')->assertRedirect(route('room', Room::query()->sole()->code));

        expect(session('seats'))->toBe([Room::query()->value('id') => Player::query()->value('id')]);
        Livewire::test('pages::play')->assertSet('nickname', 'Ann');
    });

    it('asks in the language of the invitation', function (string $invitedTo, string $expected) {
        Livewire::withQueryParams(['locale' => $invitedTo])->test('pages::play')->assertSet('locale', $expected);
    })->with([['az', 'az'], ['xx', 'en']]);

    it('stops one address from filling the queue', function () {
        foreach (range(1, 60) as $visit) {
            session()->flush();
            Livewire::test('pages::play')->set('nickname', "Player {$visit}")->call('play');
            Player::query()->delete();
        }

        Livewire::test('pages::play')->set('nickname', 'One more')->call('play')->assertHasErrors('nickname')->assertNoRedirect();
    });
});

describe('the public lobby', function () {
    it('looks for players first and then counts down', function () {
        [$ann] = seatStrangers(2);
        $phone = publicPhoneOf($ann)->assertSee('Looking for players')->assertSee('Invite someone')->assertDontSee('Start the game');

        app(Game::class)->playNow('Cem', 'en');

        $phone->call('tick')->assertSee('The game starts in')->assertSeeHtml('countdown(30000)');
    });

    it('seats nobody who skips play now', function () {
        [$ann] = seatStrangers(1);

        Livewire::test('pages::room', ['code' => $ann->room->code])->assertSee('Find a game')->set('nickname', 'Ben')->call('join')->assertForbidden();
    });

    it('tells a phone that was away too long what happened', function () {
        [$ann] = seatStrangers(1);
        travel(46)->seconds();
        app(Game::class)->playNow('Ben', 'en');
        app(Game::class)->playNow('Cem', 'en');

        publicPhoneOf($ann)->assertSee('You were away for a while, so your seat was freed.');
    });
});

describe('reporting', function () {
    it('takes a reported player out and tells them why', function () {
        [$ann, $ben, $cem] = startPublicGame(3);

        publicPhoneOf($ann)->assertSee('Report a player')->assertDontSee('Remove a player')
            ->call('report', $cem->id)->assertSee('You reported Player 3.');
        publicPhoneOf($ben)->call('report', $cem->id)->assertDontSee('Player 3');

        publicPhoneOf($cem)->assertSee('Other players reported you, so you are out of this game.');
    });

    it('is possible on every screen of a game', function () {
        [$ann] = startPublicGame(3);
        $phone = publicPhoneOf($ann)->assertSee('Write a fake answer')->assertSee('Report a player');

        endPhase($ann);
        $phone->call('tick')->assertSee('Which one is true?')->assertSee('Report a player')->assertDontSee('Catch a liar');

        endPhase($ann);
        $phone->call('tick')->assertSee('Lies nobody picked')->assertSee('Report a player');
    });

    it('offers another public game at the end', function () {
        [$ann] = startPublicGame(3);
        foreach (range(1, Game::DEFAULT_ROUNDS * 3) as $phase) {
            endPhase($ann);
        }

        publicPhoneOf($ann)->assertSee('Play again')->assertSeeHtml(route('play', ['locale' => 'en']))->assertDontSeeHtml('playAgain');
    });
});

describe('the report page', function () {
    it('opens only for a reviewer', function () {
        artisan('reviewer:add', ['email' => 'reviewer@example.com'])
            ->expectsQuestion('Password for the report page, at least 12 characters', 'a-test-password')
            ->assertSuccessful();

        get('/reports')->assertUnauthorized();
        withBasicAuth('reviewer@example.com', 'wrong')->get('/reports')->assertUnauthorized();
        withBasicAuth('reviewer@example.com', 'a-test-password')->get('/reports')->assertOk()->assertSee('Nothing to read.');
    });

    it('refuses a short reviewer password', function () {
        artisan('reviewer:add', ['email' => 'reviewer@example.com'])
            ->expectsQuestion('Password for the report page, at least 12 characters', 'short')
            ->assertFailed();

        expect(User::query()->count())->toBe(0);
    });

    it('stops password guessing', function () {
        foreach (range(1, 30) as $guess) {
            withBasicAuth('reviewer@example.com', "guess {$guess}")->get('/reports')->assertUnauthorized();
        }

        withBasicAuth('reviewer@example.com', 'guess 31')->get('/reports')->assertTooManyRequests();
    });

    it('counts every report about a player, however many there are', function () {
        Report::query()->insert(collect(range(1, 300))->map(fn (int $number) => [
            'reporter_id' => $number,
            'reported_id' => $number <= 250 ? 1 : 2,
            'nickname' => $number <= 250 ? 'Often reported' : 'Reported later',
            'answers' => '[]',
            'created_at' => now(),
        ])->all());

        Livewire::test('pages::reports')->assertSeeInOrder(['Often reported', 'Reported by 250', 'Reported later', 'Reported by 50']);
    });

    it('shows reports about one player together and deletes them when done', function () {
        [$ann, $ben, $cem] = startPublicGame(3);
        app(Game::class)->write($cem, '<b>rude</b>');
        app(Game::class)->report($ann, $cem);
        app(Game::class)->report($ben, $cem);

        Livewire::test('pages::reports')->assertSee('Player 3')->assertSee('Reported by 2')->assertSee('<b>rude</b>')
            ->call('finish', $cem->id)->assertSee('Nothing to read.');

        expect(Report::query()->count())->toBe(0);
    });
});
