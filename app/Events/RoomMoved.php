<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

/**
 * Goes over a public channel, so it must never carry answers or authors.
 */
class RoomMoved implements ShouldBroadcastNow
{
    /**
     * @param  array{phase: string, round: int, ready: int, seated: int}  $progress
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
     * @return array{phase: string, round: int, ready: int, seated: int}
     */
    public function broadcastWith(): array
    {
        return $this->progress;
    }
}
