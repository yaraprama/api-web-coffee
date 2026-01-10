<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Cart;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    // USER: Proses Checkout
    public function checkout(Request $request)
    {
        $user = Auth::user();
        $cartItems = Cart::where('user_id', $user->id)->with('product')->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['message' => 'Keranjang masih kosong'], 400);
        }

        $totalAmount = $cartItems->sum(function ($item) {
            return ($item->product->price ?? 0) * $item->qty;
        });

        DB::beginTransaction();
        try {
            $transaction = Transaction::create([
                'user_id' => $user->id,
                'total_amount' => $totalAmount,
                'status' => 'pending',
            ]);

            foreach ($cartItems as $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id'     => $item->product_id,
                    'quantity'       => $item->qty,
                    'price'          => $item->product->price,
                ]);
            }

            Cart::where('user_id', $user->id)->delete();
            DB::commit();

            return response()->json([
                'message' => 'Pesanan berhasil dibuat!',
                'transaction' => $transaction->load('details.product')
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Gagal', 'error' => $e->getMessage()], 500);
        }
    }

    // USER: Riwayat Transaksi Sendiri
    public function index(Request $request)
    {
        return response()->json(Transaction::with('details.product')
            ->where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')->get());
    }

    // ADMIN: Update Status (Penting: Sudah ditambah 'diproses')
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,diproses,success,failed'
        ]);

        try {
            $transaction = Transaction::findOrFail($id);
            $transaction->status = $request->status;
            $transaction->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Status berhasil diperbarui ke ' . $request->status,
                'data' => $transaction
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memperbarui status',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    // ADMIN: Ambil Semua Transaksi
    public function allTransactions()
    {
        $transactions = Transaction::with(['user', 'details.product'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        return response()->json([
            'status' => 'success',
            'data' => $transactions
        ]);
    }
}