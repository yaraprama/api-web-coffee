<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category; // WAJIB ADA

class Product extends Model
{
    protected $fillable = [
        'nama_produk',
        'stok',
        'harga',
        'deskripsi',
        'foto'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);  // INI DIJAMIN BEKERJA
    }

    public function getFotoUrlAttribute()
    {
        if (! $this->foto) {
            return null;
        }

        return asset('storage/' . $this->foto);
    }
}
