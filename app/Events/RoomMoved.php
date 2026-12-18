<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

/**
 * Goes over a public channel, so it must never carry answers or authors. Who is ready is fine: it says nothing about what they wrote.
 */
class RoomMoved implements ShouldBroadcastNow
{
    /**
     * @param  array{game: int, phase: string, round: int, ready: list<int>, seated: int}  $progress
     */
    public function __construct(public string $channel, public array $progress) {}

    public function broadcastOn(): Channel
    {
        return new Channel("room.{$this->channel}");
    }

    public function broadcastAs(): string
    {
        return 'moved';
    }

    /**
     * @return array{game: int, phase: string, round: int, ready: list<int>, seated: int}
     */
    public function broadcastWith(): array
    {
        return $this->progress;
    }
}
