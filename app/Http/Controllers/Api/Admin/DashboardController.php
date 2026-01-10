<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
   public function index()
{
    try {
        $totalUser = User::where('role', 'user')->count();
        $totalMenu = Product::count();
        $totalPesanan = Transaction::count();
        
        // SESUAIKAN: Gunakan total_amount dan status 'success' (sesuai comment di migrasi kamu)
        $totalPendapatan = Transaction::where('status', 'success')->sum('total_amount');

        $chartData = Transaction::select(
            DB::raw('sum(total_amount) as total'),
            DB::raw("DATE_FORMAT(created_at, '%m') as month")
        )
        ->where('status', 'success')
        ->groupBy('month')
        ->get();

        $recentOrders = Transaction::with('user')
            ->latest()
            ->take(5)
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'stats' => [
                    'total_user' => $totalUser,
                    'total_menu' => $totalMenu,
                    'total_pesanan' => $totalPesanan,
                    'total_pendapatan' => (int) $totalPendapatan,
                ],
                'chart' => $chartData,
                'recent_orders' => $recentOrders
            ]
        ]);
    } catch (\Exception $e) {
        return response()->json(['message' => $e->getMessage()], 500);
    }
}
}