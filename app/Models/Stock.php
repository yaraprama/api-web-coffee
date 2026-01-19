<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'stocks';

    // Kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'name',
        'category',
        'qty',
        'unit',
        'min_qty',
    ];

    /**
     * Optional: Logika untuk cek apakah stok sudah kritis
     * Bisa dipanggil di Controller atau API
     */
    public function isLowStock()
    {
        return $this->qty <= $this->min_qty;
    }
}