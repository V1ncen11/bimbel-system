<?php

namespace Tests\Feature\Api;

use Tests\TestCase;

class HealthCheckTest extends TestCase
{
    public function test_health_check_uses_the_api_success_envelope(): void
    {
        $response = $this->getJson('/api/v1/health');

        $response
            ->assertOk()
            ->assertExactJson([
                'data' => ['status' => 'ok'],
                'message' => 'Layanan aktif.',
            ]);
    }

    public function test_unknown_api_route_uses_the_standard_error_envelope(): void
    {
        $response = $this->getJson('/api/v1/not-found');

        $response
            ->assertNotFound()
            ->assertExactJson([
                'message' => 'Resource tidak ditemukan.',
                'code' => 'NOT_FOUND',
            ]);
    }

    public function test_unsupported_api_method_uses_json_error_handling(): void
    {
        $response = $this->postJson('/api/v1/health');

        $response
            ->assertStatus(405)
            ->assertExactJson([
                'message' => 'Method request tidak didukung.',
                'code' => 'BAD_REQUEST',
            ]);
    }

    public function test_csrf_cookie_endpoint_is_available_for_the_frontend(): void
    {
        $response = $this->get('/sanctum/csrf-cookie');

        $response->assertNoContent()->assertCookie('XSRF-TOKEN');
    }

    public function test_cors_allows_only_the_configured_frontend_origin(): void
    {
        $response = $this
            ->withHeader('Origin', 'http://localhost:3200')
            ->getJson('/api/v1/health');

        $response
            ->assertOk()
            ->assertHeader('Access-Control-Allow-Origin', 'http://localhost:3200')
            ->assertHeader('Access-Control-Allow-Credentials', 'true');
    }
}
