<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login_successfully(): void
    {
        // Create an existing user.
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
        ]);

        // Send the login request.
        // withHeader: Pretend this test request is coming from the React app so Laravel uses session login cookies.
        $response = $this->withHeader('Origin', 'http://localhost:5173')
            ->postJson('/api/login', [
                'email' => 'test@example.com',
                'password' => 'password123',
            ]);

        // Check the response.
        //$response->assertOk() checks that an HTTP response returned a 200 OK status code
        $response->assertOk()
            ->assertJson([
                'message' => 'Login successful.',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => 'test@example.com',
                    'role' => 'customer',
                ],
            ]);

        // Check that the user is authenticated.
        // verifies that the correct user logged in.
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_cannot_login_with_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->withHeader('Origin', 'http://localhost:5173')
            ->postJson('/api/login', [
                'email' => 'test@example.com',
                'password' => 'wrongpassword',
            ]);

        // Verify the user is not authenticated
        $response->assertUnauthorized()
            ->assertJson([
                'message' => 'The provided credentials are incorrect.',
            ]);

        // Ensure no user is logged in
        $this->assertGuest();
    }

    public function test_user_cannot_login_with_unregistered_email(): void
    {
        $response = $this->withHeader('Origin', 'http://localhost:5173')
            ->postJson('/api/login', [
                'email' => 'unknown@example.com',
                'password' => 'password123',
            ]);

        $response->assertUnauthorized()
            ->assertJson([
                'message' => 'The provided credentials are incorrect.',
            ]);

        $this->assertGuest();
    }

    public function test_login_requires_email_and_password(): void
    {
        $response = $this->withHeader('Origin', 'http://localhost:5173')
            ->postJson('/api/login', []);

        // Verify the request is rejected due to invalid input data
        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['email', 'password']);

        $this->assertGuest();
    }

    public function test_login_rejects_invalid_email(): void
    {
        $response = $this->withHeader('Origin', 'http://localhost:5173')
            ->postJson('/api/login', [
                'email' => 'not-an-email',
                'password' => 'password123',
            ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);

        $this->assertGuest();
    }
}

// The Origin header is important here because
// it makes the test request behave as a stateful request from your React frontend,
// allowing Laravel's session authentication middleware to run.