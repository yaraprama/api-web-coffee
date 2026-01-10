<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    /**
     * AMBIL SEMUA DATA (UNTUK ADMIN)
     */
    public function index()
    {
        try {
            // Mengambil semua data reservasi beserta info user
            $reservations = Reservation::with('user')->orderBy('created_at', 'desc')->get();
            return response()->json([
                'status' => 'success', 
                'data' => $reservations
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error', 
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * AMBIL DATA KHUSUS USER LOGIN (UNTUK RIWAYAT USER)
     */
    public function myReservations()
    {
        try {
            // Hanya mengambil data milik user yang sedang login
            $reservations = Reservation::where('user_id', auth()->id())
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'status' => 'success',
                'data' => $reservations
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * SIMPAN RESERVASI BARU (DARI USER)
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'date'  => 'required|date',
            'time'  => 'required',
            'guest' => 'required|integer|min:1',
            'note'  => 'nullable|string',
        ]);

        $reservation = Reservation::create([
            'user_id' => auth()->id(),
            'date'    => $data['date'],
            'time'    => $data['time'],
            'guest'   => $data['guest'],
            'note'    => $data['note'] ?? null,
            'status'  => 'pending', // Default status saat baru buat
        ]);

        return response()->json([
            'message' => 'Reservasi berhasil dibuat', 
            'data' => $reservation
        ], 201);
    }

    /**
     * UPDATE STATUS (UNTUK ADMIN: Confirm/Reject)
     */
    public function updateStatus(Request $request, $id)
    {
        try {
            $reservation = Reservation::findOrFail($id);
            
            // Validasi input status agar tidak sembarangan string
            $request->validate([
                'status' => 'required|in:pending,success,failed'
            ]);

            $reservation->update(['status' => $request->status]);

            return response()->json([
                'message' => 'Status berhasil diperbarui', 
                'data' => $reservation
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal memperbarui status',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * HAPUS DATA (ADMIN)
     */
    public function destroy($id)
    {
        try {
            $reservation = Reservation::findOrFail($id);
            $reservation->delete();
            return response()->json(['message' => 'Data berhasil dihapus']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menghapus data'], 500);
        }
    }
}