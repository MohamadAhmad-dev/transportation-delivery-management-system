<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request){
        // Validate the registration data
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Create the user
         $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'customer',
        ]);

        // Log in the newly registered user
        Auth::login($user);

        // Regenerate the session ID for security
        $request->session()->regenerate();

        // Return the registered user
        return response()->json([
            'message' => 'Registration successful.',
            'user' => $user,
        ], 201);
    }


    public function login(Request $request){
        // Validate the login data.
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Find the user by email. first(): first matching user record.
        $user = User::where('email', $validated['email'])->first();

        // Check if the user exists and the password is correct.
        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'message' => 'The provided credentials are incorrect.',
            ], 401);
        }

        // Log in the user.
        Auth::login($user);

        // Regenerate the session ID for security.
        $request->session()->regenerate();

        // Return the authenticated user.
        return response()->json([
            'message' => 'Login successful.',
            'user' => $user,
        ]);
    }


public function logout(Request $request)
{
    // Log out the authenticated user who is currently authenticated through the default browser session (web) guard.
    Auth::guard('web')->logout();

    // Invalidate the current session.
    $request->session()->invalidate();

    // Regenerate the CSRF token.
    $request->session()->regenerateToken();

    // Return a success response.
    return response()->json([
        'message' => 'Logout successful.',
    ]);
}

}
