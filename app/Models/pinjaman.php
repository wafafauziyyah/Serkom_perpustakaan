<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pinjaman extends Model
{
    use HasFactory;

    // Paksa Laravel menggunakan nama tabel 'pinjaman' (bukan pinjamans)
    protected $table = 'pinjaman';

    protected $fillable = [
        'user_id',
        'books_id',
        'tanggal_pinjaman',
        'tanggal_pengembalian',
        'status',
        'jumlah_denda'
    ];

    // Relasi ke User (Anggota)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke Buku
    public function book()
    {
        // Sesuaikan nama model 'books' jika nama model buku kamu berbeda
        return $this->belongsTo(books::class, 'books_id');
    }

    // Relasi ke tabel Denda (One-to-One)
    public function denda()
    {
        return $this->hasOne(Denda::class, 'pinjaman_id');
    }
}
