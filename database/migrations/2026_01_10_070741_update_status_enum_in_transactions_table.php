<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Kita ubah kolom status agar bisa menerima 'diproses'
            // Menggunakan string agar lebih aman dan fleksibel ke depannya
            $table->string('status')->default('pending')->change();
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Jika rollback, kembalikan ke enum lama
            $table->enum('status', ['pending', 'success', 'failed'])->default('pending')->change();
        });
    }
};