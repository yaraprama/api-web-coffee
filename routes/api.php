<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TodoController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Semua route API akan otomatis memiliki prefix "/api"
| Contoh: /api/auth/login, /api/todos, dll.
*/

// Endpoint health check (tanpa auth)
Route::get('/health', fn() => response()->json(['status' => 'ok']));

// ==========================
// AUTH (Public / tanpa token)
// ==========================
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// ==========================
// AUTH (Private / butuh token)
// ==========================
Route::middleware('auth:sanctum')->prefix('auth')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

// ==========================
// TODOS (Private / butuh token)
// ==========================
Route::middleware('auth:sanctum')->apiResource('todos', TodoController::class);
