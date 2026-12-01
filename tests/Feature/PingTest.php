<?php

namespace Tests\Feature;

use Tests\TestCase;

class PingTest extends TestCase
{
    /**
     * GET /api/ping responds with HTTP 200 and the exact JSON body {"pong":true}.
     */
    public function test_get_api_ping_returns_status_200_and_exact_pong_json_payload(): void
    {
        $response = $this->getJson('/api/ping');

        $response->assertStatus(200);

        $response->assertExactJson(['pong' => true]);
    }

    /**
     * POST /api/ping is not allowed and responds with HTTP 405.
     */
    public function test_post_api_ping_returns_method_not_allowed_405(): void
    {
        $response = $this->postJson('/api/ping');

        $response->assertStatus(405);
    }
}
