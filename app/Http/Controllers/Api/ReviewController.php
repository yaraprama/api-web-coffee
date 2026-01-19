<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review; // Tambahkan import ini!
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Menampilkan semua ulasan (untuk Admin)
     */
    public function index()
    {
        // Mengambil ulasan terbaru beserta data user pengirimnya
        $reviews = Review::with('user')->latest()->get();
        return response()->json($reviews);
    }

    /**
     * Menyimpan ulasan baru (untuk Pelanggan)
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'comment' => 'required|string',
            'rating'  => 'required|integer|min:1|max:5',
        ]);

        // Pastikan user sudah login melalui Sanctum
        if (!Auth::check()) {
            return response()->json(['message' => 'Anda harus login'], 401);
        }

        $data['user_id'] = Auth::id();
        
        $review = Review::create($data);

        return response()->json([
            'message' => 'Ulasan berhasil dikirim!',
            'data'    => $review->load('user') // Load user agar data yang dikembalikan lengkap
        ], 201);
    }
}