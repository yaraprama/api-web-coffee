<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TodoController;
use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

// Health Check
Route::get('/health', fn() => ['status' => 'ok']);

// Auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {

    // ===========================
    // ROUTE DOWNLOAD FOTO PRODUK
    // (Harus diletakkan SEBELUM {product})
    // ===========================
    Route::get('/products/{product}/foto', function (Product $product) {

        if (! $product->foto || ! Storage::disk('public')->exists($product->foto)) {
            abort(404, 'Foto tidak ditemukan');
        }

        return response()->download(
            Storage::disk('public')->path($product->foto)
        );
    });


    // ===========================
    // PRODUCT ROUTES
    // ===========================
    Route::get('/products', [TodoController::class, 'index']);
    Route::post('/products', [TodoController::class, 'store']);
    Route::get('/products/{product}', [TodoController::class, 'show']);
    Route::patch('/products/{product}', [TodoController::class, 'update']);
    Route::delete('/products/{product}', [TodoController::class, 'destroy']);


    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);


    // ===========================
    // ADMIN ONLY
    // ===========================
    Route::middleware('role:admin')->prefix('admin')->group(function () {

        // List semua users
        Route::get('/users', function () {
            return User::select('id','name','email','role','created_at')->get();
        });

        // List semua produk
        Route::get('/products', function () {
            return Product::all();
        });

    });

});
