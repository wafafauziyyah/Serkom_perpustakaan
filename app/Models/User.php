<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Menggunakan guarded agar id tidak bisa diisi manual,
     * sisanya (nama, email, password, dll) bisa diisi secara massal.
     */
    protected $guarded = ['id'];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // --- RELASI TAMBAHAN ---

    /**
     * Relasi ke Pinjaman: Seorang user bisa memiliki banyak pinjaman.
     * Kita menggunakan tabel 'pinjaman' (tanpa 's') sesuai model Pinjaman kamu.
     */
    public function pinjamans()
    {
        return $this->hasMany(Pinjaman::class, 'user_id');
    }

    /**
     * Relasi ke Denda: Seorang user bisa memiliki banyak catatan denda.
     * Memudahkan Admin untuk melihat total denda per user.
     */
    public function dendas()
    {
        return $this->hasMany(Denda::class, 'user_id');
    }
}
