<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    // Menentukan kolom mana saja yang bisa diisi secara massal
    protected $fillable = [
        'user_id',
        'comment',
        'rating',
    ];

    /**
     * Relasi ke model User.
     * Satu ulasan dimiliki oleh satu User.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}