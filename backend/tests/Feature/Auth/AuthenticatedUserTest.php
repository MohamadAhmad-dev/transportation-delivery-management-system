<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticatedUserTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_get_their_information(): void
    {
        // Create and authenticate a user.
        $user = User::factory()->create();

        // this helper sets $user as the currently authenticated user.
        $this->actingAs($user);

        // Request the authenticated user's information.
        $response = $this->withHeader('Origin', 'http://localhost:5173')
            ->getJson('/api/user');

        // Check the returned user information.
        $response->assertOk()
            ->assertJson([
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                ],
            ]);
    }

    public function test_guest_cannot_get_authenticated_user_information(): void
    {
        // Request user information without authentication.
        $response = $this->withHeader('Origin', 'http://localhost:5173')
            ->getJson('/api/user');

        // Check that access is denied.
        $response->assertUnauthorized();
    }
}