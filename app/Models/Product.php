<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Pastikan SEMUA kolom yang ada di database kamu terdaftar di sini
    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'category',
        'image'
    ];
}