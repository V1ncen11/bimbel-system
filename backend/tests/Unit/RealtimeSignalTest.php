<?php

namespace Tests\Unit;

use App\Events\RealtimeSignal;
use Illuminate\Broadcasting\PrivateChannel;
use Tests\TestCase;

class RealtimeSignalTest extends TestCase
{
    public function test_signal_has_a_private_channel_and_minimal_payload(): void
    {
        $event = new RealtimeSignal(12, 'setup006-check');

        $this->assertSame('RealtimeSignal', $event->broadcastAs());
        $this->assertEquals([new PrivateChannel('account.12')], $event->broadcastOn());
        $this->assertSame(['event_id' => 'setup006-check'], $event->broadcastWith());
    }
}
