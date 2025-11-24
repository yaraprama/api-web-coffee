<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Kolom yang boleh diisi massal
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * Kolom yang disembunyikan saat dikirim ke API
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Tipe data yang dikonversi otomatis
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Relasi ke model lain (jika kamu punya CRUD seperti Todo/Menu)
     * Contoh: User punya banyak Menu
     */
    /**public function menus()
    {
        return $this->hasMany(Menu::class);
    }**/
}
