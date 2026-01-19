<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ReviewController; // Tambahkan import ini
use App\Http\Controllers\Api\Admin\DashboardController;

/*
|--------------------------------------------------------------------------
| API Routes - Arua Coffee System
|--------------------------------------------------------------------------
*/

// =============================================================
// PUBLIC ROUTES (Tanpa Login)
// =============================================================
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{product}', [ProductController::class, 'show']);


// =============================================================
// AUTH ROUTES (Wajib Login - Sanctum)
// =============================================================
Route::middleware('auth:sanctum')->group(function () {
    
    // INFO USER
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    Route::post('/logout', [AuthController::class, 'logout']);

    // KERANJANG (CART)
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart', [CartController::class, 'add']);
    Route::delete('/cart/{cart}', [CartController::class, 'remove']);

    // TRANSAKSI / CHECKOUT (Sisi User)
    Route::post('/checkout', [TransactionController::class, 'checkout']);
    Route::get('/transactions', [TransactionController::class, 'index']);

    // RESERVASI MEJA (Sisi User)
    Route::post('/reservations', [ReservationController::class, 'store']);
    Route::get('/my-reservations', [ReservationController::class, 'myReservations']);
    
    // ULASAN / REVIEW (Sisi User)
    Route::post('/reviews', [ReviewController::class, 'store']); // Pelanggan kirim ulasan

    // =============================================================
    // ADMIN ONLY ROUTES (Hanya Role Admin)
    // =============================================================
    Route::middleware('role:admin')->prefix('admin')->group(function () {

        // MANAJEMEN USER
        Route::get('/users', function () {
            return \App\Models\User::all();
        });

        // MANAJEMEN PRODUK (CRUD)
        Route::post('/products', [ProductController::class, 'store']);
        Route::patch('/products/{product}', [ProductController::class, 'update']);
        Route::delete('/products/{product}', [ProductController::class, 'destroy']);
        
        // MONITORING TRANSAKSI (Sisi Admin)
        Route::get('/all-transactions', [TransactionController::class, 'allTransactions']);
        Route::patch('/transactions/{id}/status', [TransactionController::class, 'updateStatus']);

        // MONITORING RESERVASI (Sisi Admin)
        Route::get('/reservations', [ReservationController::class, 'index']); 
        Route::patch('/reservations/{id}/status', [ReservationController::class, 'updateStatus']);
        Route::delete('/reservations/{id}', [ReservationController::class, 'destroy']);

        // MANAJEMEN ULASAN (Sisi Admin)
        Route::get('/reviews', [ReviewController::class, 'index']); // Admin melihat semua ulasan

        // STATISTIK DASHBOARD
        Route::get('/dashboard-stats', [DashboardController::class, 'index']);
    });
});