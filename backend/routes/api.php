<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

// Registration route(/register: The API endpoint)
// Because this is inside routes/api.php, Laravel automatically adds the /api prefix.
Route::post('/register', [AuthController::class, 'register']);

// Login route
Route::post('/login', [AuthController::class, 'login']);