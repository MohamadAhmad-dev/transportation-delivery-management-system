<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;

class RegistrationTest extends TestCase
{
    /**
     * A basic feature test example.
     */

    // Resets the test database so tests don't interfere with one another.
    use RefreshDatabase;

    public function test_user_can_register_successfully(): void{

        //postJson(): Sends a simulated JSON POST request to our registration endpoint.
        $response = $this->withHeader('Origin', 'http://localhost:5173')->postJson('/api/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        // Check the response.
        //assertCreated(): Checks that Laravel returned HTTP 201.
        //assertJson(): Checks the response contains the expected user information.
        $response->assertCreated()
            ->assertJson([
                'message' => 'Registration successful.',
                'user' => [
                    'name' => 'Test User',
                    'email' => 'test@example.com',
                    'role' => 'customer',
                ],
            ]);

        // Check that the user was saved in the database
        //assertDatabaseHas(): Confirms the user was actually saved.
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'role' => 'customer',
        ]);

        // Check that the user is authenticated
        //assertAuthenticated(): Confirms Laravel logged in the newly registered user
        $this->assertAuthenticated();
        
    }

    public function test_registration_requires_all_fields(): void{
        $response = $this->withHeader('Origin', 'http://localhost:5173')
            ->postJson('/api/register', []);

        // Check that validation errors are returned.
        //assertUnprocessable(): checks for HTTP 422.
        //assertJsonValidationErrors(): checks that Laravel reports errors for all three required fields.
        $response->assertUnprocessable()
            ->assertJsonValidationErrors([
                'name',
                'email',
                'password',
            ]);

        // Make sure no user was created.
        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_rejects_invalid_email(): void{
        $response = $this->withHeader('Origin', 'http://localhost:5173')
            ->postJson('/api/register', [
                'name' => 'Test User',
                'email' => 'invalid-email',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ]);

        // Check that the email validation error is returned.
        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);

        // Make sure no user was created.
        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_rejects_short_password(): void{
        $response = $this->withHeader('Origin', 'http://localhost:5173')
            ->postJson('/api/register', [
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => '12345',
                'password_confirmation' => '12345',
            ]);

        // Check that the password validation error is returned.
        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['password']);

        // Make sure no user was created.
        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_rejects_unconfirmed_password(): void{
        $response = $this->withHeader('Origin', 'http://localhost:5173')
            ->postJson('/api/register', [
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => 'password123',
                'password_confirmation' => 'different123',
            ]);

        // Check that the password confirmation error is returned.
        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['password']);

        // Make sure no user was created.
        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_rejects_duplicate_email(): void{
        // Create an existing user.
        User::factory()->create([
            'email' => 'test@example.com',
        ]);

        $response = $this->withHeader('Origin', 'http://localhost:5173')
            ->postJson('/api/register', [
                'name' => 'Another User',
                'email' => 'test@example.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ]);

        // Check that the email validation error is returned.
        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);

        // Make sure the database still contains only the original user.
        $this->assertDatabaseCount('users', 1);
    }

    public function test_registration_rejects_non_string_name(): void{
        $response = $this->withHeader('Origin', 'http://localhost:5173')
            ->postJson('/api/register', [
                'name' => 12345,
                'email' => 'test@example.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ]);
        // Check that the name validation error is returned.
        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['name']);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_rejects_name_longer_than_255_characters(): void{
        $response = $this->withHeader('Origin', 'http://localhost:5173')
            ->postJson('/api/register', [
                'name' => str_repeat('a', 256),
                'email' => 'test@example.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['name']);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_rejects_email_longer_than_255_characters(): void{
        $response = $this->withHeader('Origin', 'http://localhost:5173')
            ->postJson('/api/register', [
                'name' => 'Test User',
                'email' => str_repeat('a', 245) . '@example.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_rejects_non_string_password(): void{
        $response = $this->withHeader('Origin', 'http://localhost:5173')
            ->postJson('/api/register', [
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => 12345678,
                'password_confirmation' => 12345678,
            ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['password']);

        $this->assertDatabaseCount('users', 0);
    }

public function test_registration_does_not_allow_users_to_choose_their_role(): void{
        $response = $this->withHeader('Origin', 'http://localhost:5173')
            ->postJson('/api/register', [
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => 'admin',
            ]);

        $response->assertCreated();

        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'role' => 'customer',
        ]);
    }
}
