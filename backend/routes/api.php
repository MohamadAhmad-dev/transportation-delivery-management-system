<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Registration route(/register: The API endpoint)
// Because this is inside routes/api.php, Laravel automatically adds the /api prefix.
Route::post('/register', [AuthController::class, 'register']);

// Login route
Route::post('/login', [AuthController::class, 'login']);

// Logout route. auth:sanctum protects the route. Only authenticated users can access it.
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:sanctum');

// Get the authenticated user
// This endpoint will be useful when React refreshes the page and needs to determine whether the user is still logged in.
Route::get('/user', function (Request $request) {
    return response()->json([
        'user' => $request->user(),
    ]);
})->middleware('auth:sanctum');