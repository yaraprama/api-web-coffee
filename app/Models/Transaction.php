<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'transactions';

    // Kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'user_id',
        'total_amount',
        'status',
    ];

    /**
     * Relasi ke TransactionDetail (Satu transaksi punya banyak rincian barang)
     */
    public function details()
    {
        return $this->hasMany(TransactionDetail::class, 'transaction_id');
    }

    /**
     * Relasi ke User (Transaksi ini milik siapa)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}