<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use DatabaseTransactions;

    private const FRONTEND_ORIGIN = 'http://localhost:3200';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'broadcasting.default' => 'reverb',
            'broadcasting.connections.reverb.key' => 'test-reverb-key',
            'broadcasting.connections.reverb.secret' => 'test-reverb-secret',
            'broadcasting.connections.reverb.app_id' => 'test-reverb-app',
            'session.driver' => 'database',
        ]);

        Route::middleware(['api', 'auth', 'auth.session', 'account.active', 'password.changed', 'role:admin'])
            ->get('/api/v1/test/admin-only', fn () => response()->json(['data' => ['ok' => true]]));

        Route::middleware(['api', 'auth', 'auth.session', 'account.active', 'password.changed'])
            ->get('/api/v1/test/active-only', fn () => response()->json(['data' => ['ok' => true]]));

        require base_path('routes/channels.php');
    }

    public function test_valid_login_returns_whitelisted_identity_and_session_cookie(): void
    {
        $user = $this->userWithPassword([
            'email' => 'login@example.test',
            'status' => User::STATUS_ACTIVE,
        ]);

        $response = $this->frontendPost('/api/v1/login', [
            'email' => $user->email,
            'password' => 'CorrectPassword123',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('data.email', $user->email)
            ->assertJsonPath('data.role', User::ROLE_STUDENT)
            ->assertJsonPath('data.status', User::STATUS_ACTIVE)
            ->assertJsonMissingPath('data.password')
            ->assertJsonMissingPath('data.remember_token')
            ->assertCookie(config('session.cookie'));
    }

    public function test_invalid_login_is_generic_and_rate_limited(): void
    {
        $payload = [
            'email' => 'unknown@example.test',
            'password' => 'WrongPassword123',
        ];

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->postJson('/api/v1/login', $payload)
                ->assertUnauthorized()
                ->assertExactJson([
                    'message' => 'Email atau password tidak valid.',
                    'code' => 'INVALID_CREDENTIALS',
                ]);
        }

        $this->postJson('/api/v1/login', $payload)
            ->assertStatus(429)
            ->assertJsonPath('code', 'RATE_LIMITED');
    }

    public function test_me_requires_authentication_and_logout_revokes_session(): void
    {
        $user = $this->userWithPassword([
            'email' => 'logout@example.test',
            'status' => User::STATUS_ACTIVE,
        ]);

        $login = $this->frontendPost('/api/v1/login', [
            'email' => $user->email,
            'password' => 'CorrectPassword123',
        ]);

        $sessionCookie = $login->getCookie(config('session.cookie'))->getValue();

        $this->withHeader('Origin', self::FRONTEND_ORIGIN)
            ->withCookie(config('session.cookie'), $sessionCookie)
            ->getJson('/api/v1/me')
            ->assertOk()
            ->assertJsonPath('data.id', $user->id);

        $this->frontendPost('/api/v1/logout', [], $sessionCookie)
            ->assertNoContent();

        $this->withHeader('Origin', self::FRONTEND_ORIGIN)
            ->withCookie(config('session.cookie'), $sessionCookie)
            ->getJson('/api/v1/me')
            ->assertUnauthorized();

        $this->getJson('/api/v1/me')->assertUnauthorized();
    }

    public function test_pending_and_rejected_accounts_have_limited_access(): void
    {
        foreach ([User::STATUS_PENDING, User::STATUS_REJECTED] as $status) {
            $user = $this->userWithPassword([
                'email' => $status.'@example.test',
                'status' => $status,
            ]);

            $login = $this->frontendPost('/api/v1/login', [
                'email' => $user->email,
                'password' => 'CorrectPassword123',
            ]);
            $sessionCookie = $login->getCookie(config('session.cookie'))->getValue();

            $this->withHeader('Origin', self::FRONTEND_ORIGIN)
                ->withCookie(config('session.cookie'), $sessionCookie)
                ->getJson('/api/v1/me')
                ->assertOk()
                ->assertJsonPath('data.status', $status);

            $this->withHeader('Origin', self::FRONTEND_ORIGIN)
                ->withCookie(config('session.cookie'), $sessionCookie)
                ->getJson('/api/v1/test/active-only')
                ->assertForbidden()
                ->assertJsonPath('code', 'ACCOUNT_STATUS_RESTRICTED');

            $this->frontendRequest('PUT', '/api/v1/password', [
                'current_password' => 'CorrectPassword123',
                'password' => 'NewPassword123',
                'password_confirmation' => 'NewPassword123',
            ], $sessionCookie)->assertForbidden();
        }
    }

    public function test_inactive_accounts_are_rejected_and_private_channel_is_denied(): void
    {
        $user = $this->userWithPassword([
            'email' => 'inactive@example.test',
            'status' => User::STATUS_INACTIVE,
        ]);

        $this->postJson('/api/v1/login', [
            'email' => $user->email,
            'password' => 'CorrectPassword123',
        ])->assertForbidden()->assertJsonPath('code', 'ACCOUNT_NOT_ACTIVE');

        $this->actingAs($user)
            ->getJson('/api/v1/me')
            ->assertForbidden()
            ->assertJsonPath('code', 'ACCOUNT_NOT_ACTIVE');

        $this->actingAs($user)
            ->postJson('/broadcasting/auth', [
                'socket_id' => '1234.5678',
                'channel_name' => 'private-account.'.$user->id,
            ])
            ->assertForbidden();
    }

    public function test_temporary_password_must_be_changed_before_feature_access(): void
    {
        $user = $this->userWithPassword([
            'email' => 'temporary@example.test',
            'status' => User::STATUS_ACTIVE,
            'must_change_password' => true,
            'temporary_password_issued_at' => now()->subHour(),
            'temporary_password_expires_at' => now()->addHours(23),
        ]);

        $login = $this->frontendPost('/api/v1/login', [
            'email' => $user->email,
            'password' => 'CorrectPassword123',
        ]);
        $sessionCookie = $login->getCookie(config('session.cookie'))->getValue();

        $login->assertJsonPath('data.must_change_password', true);

        $this->withHeader('Origin', self::FRONTEND_ORIGIN)
            ->withCookie(config('session.cookie'), $sessionCookie)
            ->getJson('/api/v1/test/active-only')
            ->assertForbidden()
            ->assertJsonPath('code', 'PASSWORD_CHANGE_REQUIRED');

        $this->frontendRequest('PUT', '/api/v1/password', [
            'current_password' => 'CorrectPassword123',
            'password' => 'NewPassword123',
            'password_confirmation' => 'NewPassword123',
        ], $sessionCookie)
            ->assertOk()
            ->assertJsonPath('data.must_change_password', false);

        $this->postJson('/api/v1/login', [
            'email' => $user->email,
            'password' => 'CorrectPassword123',
        ])->assertUnauthorized();

        $this->postJson('/api/v1/login', [
            'email' => $user->email,
            'password' => 'NewPassword123',
        ])->assertOk();
    }

    public function test_expired_temporary_password_cannot_login_or_change_password(): void
    {
        $user = $this->userWithPassword([
            'email' => 'expired@example.test',
            'status' => User::STATUS_ACTIVE,
            'must_change_password' => true,
            'temporary_password_issued_at' => now()->subDay(),
            'temporary_password_expires_at' => now()->subMinute(),
        ]);

        $this->postJson('/api/v1/login', [
            'email' => $user->email,
            'password' => 'CorrectPassword123',
        ])->assertForbidden()->assertJsonPath('code', 'TEMPORARY_PASSWORD_EXPIRED');

        $this->actingAs($user)
            ->withHeader('Origin', self::FRONTEND_ORIGIN)
            ->withSession(['password_hash_web' => $user->password])
            ->putJson('/api/v1/password', [
                'current_password' => 'CorrectPassword123',
                'password' => 'NewPassword123',
                'password_confirmation' => 'NewPassword123',
            ])
            ->assertForbidden()
            ->assertJsonPath('code', 'TEMPORARY_PASSWORD_EXPIRED');
    }

    public function test_password_change_revokes_sessions_with_an_old_password_hash(): void
    {
        $user = $this->userWithPassword([
            'email' => 'revoke@example.test',
            'status' => User::STATUS_ACTIVE,
        ]);

        $firstLogin = $this->frontendPost('/api/v1/login', [
            'email' => $user->email,
            'password' => 'CorrectPassword123',
        ]);
        $firstSessionCookie = $firstLogin->getCookie(config('session.cookie'))->getValue();

        $secondLogin = $this->frontendPost('/api/v1/login', [
            'email' => $user->email,
            'password' => 'CorrectPassword123',
        ]);
        $secondSessionCookie = $secondLogin->getCookie(config('session.cookie'))->getValue();
        $this->assertNotSame($firstSessionCookie, $secondSessionCookie);
        $this->assertSame(2, DB::table('sessions')->where('user_id', $user->id)->count());

        $this->frontendRequest('PUT', '/api/v1/password', [
            'current_password' => 'CorrectPassword123',
            'password' => 'NewPassword123',
            'password_confirmation' => 'NewPassword123',
        ], $firstSessionCookie)
            ->assertOk();

        $this->assertSame(1, DB::table('sessions')->where('user_id', $user->id)->count());
    }

    public function test_csrf_is_required_for_stateful_mutations(): void
    {
        $this->assertSame(
            'http://localhost:3200',
            config('cors.allowed_origins.0'),
        );
        $this->assertTrue(config('cors.supports_credentials'));
        $this->assertSame(
            ValidateCsrfToken::class,
            config('sanctum.middleware.validate_csrf_token'),
        );
        $this->withHeader('Origin', self::FRONTEND_ORIGIN)
            ->get('/sanctum/csrf-cookie')
            ->assertNoContent()
            ->assertCookie('XSRF-TOKEN');
    }

    public function test_role_middleware_rejects_student_from_admin_route(): void
    {
        $user = $this->userWithPassword([
            'email' => 'role@example.test',
            'status' => User::STATUS_ACTIVE,
            'role' => User::ROLE_STUDENT,
        ]);

        $this->actingAs($user)
            ->getJson('/api/v1/test/admin-only')
            ->assertForbidden()
            ->assertJsonPath('code', 'FORBIDDEN');
    }

    private function userWithPassword(array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'password' => 'CorrectPassword123',
        ], $attributes));
    }

    private function frontendPost(string $uri, array $payload, ?string $sessionCookie = null)
    {
        return $this->frontendRequest('POST', $uri, $payload, $sessionCookie);
    }

    private function frontendRequest(string $method, string $uri, array $payload, ?string $sessionCookie = null)
    {
        $this->defaultCookies = [];
        $this->unencryptedCookies = [];

        $csrfRequest = $this->withHeader('Origin', self::FRONTEND_ORIGIN);

        if ($sessionCookie !== null) {
            $csrfRequest = $csrfRequest->withCookie(config('session.cookie'), $sessionCookie);
        }

        $csrf = $csrfRequest->get('/sanctum/csrf-cookie');
        $csrfValue = $csrf->getCookie('XSRF-TOKEN')->getValue();
        $csrfSessionCookie = $csrf->getCookie(config('session.cookie'))?->getValue() ?? $sessionCookie;

        $request = $this->withHeader('Origin', self::FRONTEND_ORIGIN)
            ->withHeader('X-XSRF-TOKEN', urldecode($csrfValue))
            ->withCookie('XSRF-TOKEN', $csrfValue);

        if ($csrfSessionCookie !== null) {
            $request = $request->withCookie(config('session.cookie'), $csrfSessionCookie);
        }

        return $request->json($method, $uri, $payload);
    }
}
