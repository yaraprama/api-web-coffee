<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->string('name');             // Contoh: Biji Kopi Arabica
            $table->string('category');         // Contoh: Coffee, Dairy, Sweetener
            $table->decimal('qty', 10, 2);      // Jumlah stok (pake decimal biar bisa 1.5 kg)
            $table->string('unit');             // Satuan: Kg, Liter, Bottle, Gram
            $table->integer('min_qty')->default(2); // Batas minimal sebelum muncul peringatan "Hampir Habis"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stocks');
    }
};