<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionDetail extends Model
{
    protected $table = 'transaction_details';

    protected $fillable = [
        'transaction_id',
        'product_id',
        'quantity',
        'price',
    ];

    // Relasi balik ke produk (Sangat berguna untuk menampilkan nama produk di invoice/struk)
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}