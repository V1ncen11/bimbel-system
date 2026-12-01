<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

final class RealtimeSignal implements ShouldBroadcast, ShouldDispatchAfterCommit
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly int $userId,
        public readonly string $eventId,
    ) {
    }

    public function broadcastOn(): array
    {
        return [new PrivateChannel('account.'.$this->userId)];
    }

    public function broadcastAs(): string
    {
        return 'RealtimeSignal';
    }

    public function broadcastWith(): array
    {
        return ['event_id' => $this->eventId];
    }
}
