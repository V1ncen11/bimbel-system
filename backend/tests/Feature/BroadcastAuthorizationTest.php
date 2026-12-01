<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class BroadcastAuthorizationTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'broadcasting.default' => 'reverb',
            'broadcasting.connections.reverb.key' => 'test-reverb-key',
            'broadcasting.connections.reverb.secret' => 'test-reverb-secret',
            'broadcasting.connections.reverb.app_id' => 'test-reverb-app',
        ]);

        require base_path('routes/channels.php');
    }

    public function test_authenticated_owner_can_authorize_the_private_account_channel(): void
    {
        $owner = User::factory()->create();

        $response = $this
            ->actingAs($owner)
            ->postJson('/broadcasting/auth', [
                'socket_id' => '1234.5678',
                'channel_name' => 'private-account.'.$owner->getKey(),
            ]);

        $response->assertOk()->assertJsonStructure(['auth']);
    }

    public function test_guest_and_non_owner_cannot_authorize_the_private_account_channel(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $payload = [
            'socket_id' => '1234.5678',
            'channel_name' => 'private-account.'.$owner->getKey(),
        ];

        $this->postJson('/broadcasting/auth', $payload)->assertForbidden();

        $this
            ->actingAs($otherUser)
            ->postJson('/broadcasting/auth', $payload)
            ->assertForbidden();
    }
}
