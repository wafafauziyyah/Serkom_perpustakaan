<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Denda extends Model
{
    use HasFactory;

    // Paksa Laravel menggunakan nama tabel 'denda' (bukan dendas)
    protected $table = 'denda';

    protected $fillable = [
        'pinjaman_id',
        'jumlah_denda',
        'status_pembayaran'
    ];

    // Relasi balik ke Pinjaman
    public function pinjaman()
    {
        return $this->belongsTo(Pinjaman::class, 'pinjaman_id');
    }
}
