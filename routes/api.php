<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TodoController;
use App\Models\User;
use App\Models\Todo;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Semua route API otomatis memiliki prefix "/api"
*/

// ========== Public Routes ==========
Route::get('/health', fn() => ['status' => 'ok']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);


// ========== Protected Routes (Harus Login) ==========
Route::middleware('auth:sanctum')->group(function () {

    // User routes (todos pribadi)
    Route::apiResource('todos', TodoController::class);

    // logout
    Route::post('/logout', [AuthController::class, 'logout']);


    // ===========================
    // ADMIN ONLY ROUTES
    // ===========================
    Route::middleware('role:admin')->prefix('admin')->group(function () {

        // List semua users
        Route::get('/users', function () {
            return User::select('id','name','email','role','created_at')->get();
        });

        // List semua todos + relasi user
        Route::get('/todos', function () {
            return Todo::with('user')->get();
        });

    });

});