<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class LogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_logout(): void
    {
        // Create and authenticate a user.
        $user = User::factory()->create();

        $this->actingAs($user);

        // Send the logout request.
        $response = $this->withHeader('Origin', 'http://localhost:5173')
            ->postJson('/api/logout');

        // Check the response.
        $response->assertOk()
            ->assertJson([
                'message' => 'Logout successful.',
            ]);

        // Check that the user is logged out.
        $this->assertGuest('web');
    }

    public function test_guest_cannot_logout(): void
    {
        // Send the logout request without authentication.
        $response = $this->withHeader('Origin', 'http://localhost:5173')
            ->postJson('/api/logout');

        // Check that access is denied.
        $response->assertUnauthorized();
    }
}