<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class UserSearchControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_returns_matching_user_with_parameterized_query(): void
    {
        $user = User::factory()->create(['email' => 'alice@example.com']);

        $response = $this->getJson('/users/search?email=alice@example.com');

        $response->assertOk()->assertJsonPath('users.0.email', $user->email);
    }

    public function test_rejects_invalid_email_parameter(): void
    {
        $this->getJson('/users/search?email=not-an-email')->assertStatus(422);
    }
}
