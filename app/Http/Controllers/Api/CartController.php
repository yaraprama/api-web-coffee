<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;

class CartController extends Controller
{
    /**
     * Tampilkan semua cart milik user yang sedang login
     */
    public function index(Request $request)
    {
        $carts = Cart::with('product')
            ->where('user_id', $request->user()->id)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $carts
        ]);
    }

    /**
     * Tambah product ke cart atau increment qty jika sudah ada
     */
    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        // Cari cart user + product, jika tidak ada buat baru
        $cart = Cart::firstOrCreate(
            [
                'user_id' => $request->user()->id,
                'product_id' => $data['product_id']
            ],
            ['qty' => 0]
        );

        // Tambah quantity 1
        $cart->increment('qty');

        // Ambil data terbaru dengan relasi product
        $cart->load('product');

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan ke keranjang',
            'cart' => $cart
        ]);
    }

    /**
     * Hapus product dari cart
     */
    public function remove(Request $request, Cart $cart)
    {
        // Pastikan hanya user pemilik cart yang bisa hapus
        if ($cart->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $cart->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus dari keranjang'
        ]);
    }
}
