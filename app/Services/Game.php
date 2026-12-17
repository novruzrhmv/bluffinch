<?php

namespace App\Services;

use App\Enums\Bird;
use App\Enums\Pack;
use App\Enums\Phase;
use App\Events\RoomMoved;
use App\Models\Answer;
use App\Models\Player;
use App\Models\Question;
use App\Models\Room;
use App\Models\Round;
use Closure;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class Game
{
    public const MIN_PLAYERS = 3;

    public const MAX_PLAYERS = 12;

    public const MIN_ROUNDS = 3;

    public const MAX_ROUNDS = 12;

    public const DEFAULT_ROUNDS = 6;

    public const MAX_NICKNAME_LENGTH = 16;

    public const MAX_ANSWER_LENGTH = 60;

    private const MIN_ANSWERS = 4;

    private const MAX_REFUSED_ANSWERS = 5;

    private const WRITE_SECONDS = 60;

    private const PICK_SECONDS = 20;

    private const PICK_SECONDS_PER_ANSWER = 3;

    /** No vowels, so codes never spell a word. No W, which Azerbaijani keyboards lack. */
    private const CODE_LETTERS = 'BCDFGHJKLMNPQRSTVXYZ';

    public function open(string $nickname, string $locale, int $rounds = self::DEFAULT_ROUNDS, ?Pack $pack = null): Player
    {
        Validator::validate(['locale' => $locale, 'rounds' => $rounds], [
            'locale' => Rule::in(array_keys(config('app.locales'))),
            'rounds' => Rule::numeric()->between(self::MIN_ROUNDS, self::MAX_ROUNDS),
        ]);

        $code = $this->unusedCode();

        return DB::transaction(function () use ($nickname, $locale, $rounds, $pack, $code) {
            $room = Room::query()->create([
                'code' => $code,
                'channel' => Str::random(40),
                'locale' => $locale,
                'pack' => $pack,
                'round_count' => $rounds,
                'phase' => Phase::Lobby,
            ]);

            return $this->join($room, $nickname);
        });
    }

    public function join(Room $room, string $nickname): Player
    {
        $nickname = Str::squish($nickname);

        Validator::validate(['nickname' => $nickname], ['nickname' => ['required', 'max:'.self::MAX_NICKNAME_LENGTH]], [
            'required' => __('Enter a nickname.'),
            'max' => __('Keep it to :max characters.'),
        ]);

        return $this->inRoom($room, function (Room $room) use ($nickname) {
            $this->refuseIf($room->phase !== Phase::Lobby, 'nickname', __('This game has already started.'));

            $players = $room->players()->get();
            $name = Answer::normalize($nickname);

            $this->refuseIf($players->count() >= self::MAX_PLAYERS, 'nickname', __('This room is full.'));
            $this->refuseIf(
                $players->contains(fn (Player $player) => Answer::normalize($player->nickname) === $name),
                'nickname',
                __('Someone here already has that name.'),
            );

            $freeBirds = Arr::reject(Bird::cases(), fn (Bird $bird) => $players->contains('bird', $bird));

            return $room->players()->create([
                'nickname' => $nickname,
                'bird' => Arr::random($freeBirds),
                'last_seen_at' => now(),
            ]);
        });
    }

    public function start(Player $player): void
    {
        $this->move($player, function (Room $room, Player $player) {
            $this->allowOnlyHost($room, $player);
            $this->refuseIf($room->phase !== Phase::Lobby, 'start', __('This game has already started.'));
            $this->refuseIf(
                $room->players()->count() < self::MIN_PLAYERS,
                'start',
                __('You need at least :count players.', ['count' => self::MIN_PLAYERS]),
            );

            $questionIds = Question::query()
                ->where('locale', $room->locale)
                ->when($room->pack, fn ($query, Pack $pack) => $query->where('pack', $pack))
                // Questions this room has not seen come first. Old ones return only when those run out.
                ->orderBy(Round::query()->selectRaw('count(*)')->whereColumn('question_id', 'questions.id')->whereBelongsTo($room))
                ->inRandomOrder()
                ->limit($room->round_count)
                ->pluck('id');

            $this->refuseIf($questionIds->count() < $room->round_count, 'start', __('This pack has too few questions.'));

            $room->rounds()->createMany(
                $questionIds->map(fn (int $id, int $index) => [
                    'question_id' => $id,
                    'game' => $room->game,
                    'number' => $index + 1,
                ]),
            );

            $this->beginRound($room, 1);
        });
    }

    public function write(Player $player, string $text): void
    {
        $text = Str::squish($text);

        Validator::validate(['answer' => $text], ['answer' => ['required', 'max:'.self::MAX_ANSWER_LENGTH]], [
            'required' => __('Write an answer first.'),
            'max' => __('Keep it to :max characters.'),
        ]);

        $refusals = "refused-answers:{$player->id}:{$player->room()->value('current_round')}";

        $this->refuseIf(
            RateLimiter::tooManyAttempts($refusals, self::MAX_REFUSED_ANSWERS),
            'answer',
            __('Too many tries. Sit this one out.'),
        );

        try {
            $this->saveAnswer($player, $text);
        } catch (ValidationException $refusal) {
            RateLimiter::hit($refusals, self::WRITE_SECONDS);

            throw $refusal;
        }
    }

    /**
     * Answers are addressed by position. Their ids would give the truth away, since it is stored first.
     */
    public function pick(Player $player, int $position, ?int $taggedPosition = null, ?int $taggedPlayerId = null): void
    {
        $this->move($player, function (Room $room, Player $player) use ($position, $taggedPosition, $taggedPlayerId) {
            $this->refuseIf($room->phase !== Phase::Picking || $room->isTimeUp(), 'pick', __('Time is up.'));

            $round = $room->round();
            $answers = $round->answers()->get()->keyBy('position');
            $picked = $answers->get($position);
            $tagged = $answers->get($taggedPosition);

            $this->refuseIf($round->picks()->whereBelongsTo($player)->exists(), 'pick', __('You have already picked.'));
            $this->refuseIf($picked === null, 'pick', __('Pick one of the answers.'));
            $this->refuseIf($picked->player_id === $player->id, 'pick', __('You cannot pick your own answer.'));

            if ($taggedPosition !== null || $taggedPlayerId !== null) {
                $this->refuseIf(
                    $tagged === null
                        || $tagged->player_id === $player->id
                        || $taggedPlayerId === $player->id
                        || ! $room->players()->whereKey($taggedPlayerId)->exists(),
                    'tag',
                    __('To catch a liar, choose an answer and its author.'),
                );
            }

            $round->picks()->create([
                'player_id' => $player->id,
                'answer_id' => $picked->id,
                'tagged_answer_id' => $tagged?->id,
                'tagged_player_id' => $taggedPlayerId,
            ]);
        });
    }

    /**
     * Phones call this when their countdown ends and every few seconds in between, to show they are still there.
     */
    public function tick(Player $player): void
    {
        $this->move($player, fn () => null);
    }

    public function leave(Player $player): void
    {
        $this->inRoom($player->room, fn (Room $room) => $this->unseat($room, $player));
    }

    public function remove(Player $host, Player $player): void
    {
        $this->inRoom($player->room, function (Room $room) use ($host, $player) {
            $this->allowOnlyHost($room, $host);
            $this->unseat($room, $player);
        });
    }

    /**
     * Takes everyone who stayed back to the lobby, where the seats of those who left are free again.
     */
    public function playAgain(Player $player): void
    {
        $this->move($player, function (Room $room, Player $player) {
            $this->allowOnlyHost($room, $player);
            $this->refuseIf($room->phase !== Phase::Finished, 'start', __('This game is still going.'));

            Player::query()->whereBelongsTo($room)->whereNotNull('left_at')->delete();
            Player::query()->whereBelongsTo($room)->update(['score' => 0]);
            Room::query()->where('id', $room->id)->increment('game', 1, ['phase' => Phase::Lobby, 'current_round' => 0]);

            $room->refresh();
        });
    }

    private function saveAnswer(Player $player, string $text): void
    {
        $this->move($player, function (Room $room, Player $player) use ($text) {
            $this->refuseIf($room->phase !== Phase::Writing || $room->isTimeUp(), 'answer', __('Time is up.'));

            $round = $room->round();

            $this->refuseIf(
                $round->answers()->whereBelongsTo($player)->exists(),
                'answer',
                __('You have already answered.'),
            );
            // One message for both cases, so it never confirms the truth.
            $this->refuseIf($round->hasAnswerLike($text), 'answer', __('Too close to another answer. Try something else.'));

            $round->answers()->create(['player_id' => $player->id, 'text' => $text]);
        });
    }

    /**
     * Writing to the room first makes simultaneous moves queue up on every database. A locking read would not do,
     * because SQLite ignores it.
     *
     * @template TResult
     *
     * @param  Closure(Room): TResult  $action
     * @return TResult
     */
    private function inRoom(Room $room, Closure $action): mixed
    {
        [$result, $news] = DB::transaction(function () use ($room, $action) {
            Room::query()->where('id', $room->id)->increment('revision');

            $room = Room::query()->findOrFail($room->id);
            $before = $room->progress();
            $result = $action($room);
            $after = $room->progress();

            return [$result, $after === $before ? null : new RoomMoved($room->channel, $after)];
        });

        if ($news !== null) {
            // Sent after the response, so a slow or stopped push server never holds up a player.
            defer(fn () => event($news));
        }

        return $result;
    }

    /**
     * @param  Closure(Room, Player): mixed  $action
     */
    private function move(Player $player, Closure $action): void
    {
        $this->inRoom($player->room, function (Room $room) use ($player, $action) {
            $player = $room->seatedPlayers()->find($player->id);

            $this->refuseIf($player === null, 'player', __('You are no longer in this game.'));

            $player->update(['last_seen_at' => now()]);
            $action($room, $player);
            $this->advanceIfReady($room);
        });
    }

    private function unseat(Room $room, Player $player): void
    {
        if ($room->phase === Phase::Lobby) {
            $player->delete();

            return;
        }

        $player->update(['left_at' => now()]);
        $this->advanceIfReady($room);
    }

    private function advanceIfReady(Room $room): void
    {
        if (! $room->isTimeUp() && ! $this->isEveryoneDone($room)) {
            return;
        }

        match ($room->phase) {
            Phase::Writing => $this->beginPicking($room),
            Phase::Picking => $this->beginReveal($room),
            Phase::Reveal => $room->current_round < $room->round_count
                ? $this->beginRound($room, $room->current_round + 1)
                : $room->update(['phase' => Phase::Finished, 'phase_ends_at' => null]),
        };
    }

    private function isEveryoneDone(Room $room): bool
    {
        $presentIds = $room->seatedPlayers()->get()->filter->isPresent()->modelKeys();

        return $presentIds !== [] && $room->readyPlayerIds()->intersect($presentIds)->count() === count($presentIds);
    }

    private function beginRound(Room $room, int $number): void
    {
        $room->update([
            'phase' => Phase::Writing,
            'current_round' => $number,
            'phase_ends_at' => now()->addSeconds(self::WRITE_SECONDS),
        ]);

        $round = $room->round();
        $round->answers()->create(['text' => $round->question->answer, 'is_truth' => true]);
    }

    private function beginPicking(Room $room): void
    {
        $round = $room->round();

        foreach ($round->question->decoys as $decoy) {
            if ($round->answers()->count() < self::MIN_ANSWERS && ! $round->hasAnswerLike($decoy)) {
                $round->answers()->create(['text' => $decoy]);
            }
        }

        $answers = $round->answers()->get()->shuffle()->values();
        $answers->each(fn (Answer $answer, int $index) => $answer->update(['position' => $index + 1]));

        $room->update([
            'phase' => Phase::Picking,
            'phase_ends_at' => now()->addSeconds(self::PICK_SECONDS + self::PICK_SECONDS_PER_ANSWER * $answers->count()),
        ]);
    }

    private function beginReveal(Room $room): void
    {
        $round = $room->round();

        foreach ($round->points() as $playerId => $points) {
            Player::query()->where('id', $playerId)->increment('score', $points);
        }

        $room->update(['phase' => Phase::Reveal, 'phase_ends_at' => now()->addSeconds($round->revealSeconds())]);
    }

    private function unusedCode(): string
    {
        do {
            $code = implode('', Arr::random(str_split(self::CODE_LETTERS), 4));
        } while (Room::query()->where('code', $code)->exists());

        return $code;
    }

    private function allowOnlyHost(Room $room, Player $player): void
    {
        throw_unless($room->host()?->is($player), AuthorizationException::class);
    }

    private function refuseIf(bool $condition, string $field, string $message): void
    {
        if ($condition) {
            throw ValidationException::withMessages([$field => $message]);
        }
    }
}
