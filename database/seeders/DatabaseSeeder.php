<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
  public function run(): void
{
    // Pastikan ada user untuk relasi foreignId
    $user = \App\Models\User::first() ?? \App\Models\User::factory()->create(['role' => 'user']);

    // Buat Transaksi dummy
    \App\Models\Transaction::create([
        'user_id' => $user->id,
        'total_amount' => 50000, // Gunakan total_amount sesuai migrasi
        'status' => 'success',   // Gunakan success sesuai comment di migrasi
        'created_at' => now(),
    ]);

    // Tambah satu lagi untuk bulan depan/sebelumnya buat ngetes grafik
    \App\Models\Transaction::create([
        'user_id' => $user->id,
        'total_amount' => 75000,
        'status' => 'success',
        'created_at' => now()->subMonth(), 
    ]);
}
}
