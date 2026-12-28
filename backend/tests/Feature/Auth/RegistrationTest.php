<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    /**
     * A basic feature test example.
     */

    // Resets the test database so tests don't interfere with one another.
    use RefreshDatabase;

    public function test_user_can_register_successfully(): void
    {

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
}
