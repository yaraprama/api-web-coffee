<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date',
        'time',
        'guest',
        'note',
        'status', // Pastikan status juga ada di fillable
    ];

    // TAMBAHKAN FUNGSI INI
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}