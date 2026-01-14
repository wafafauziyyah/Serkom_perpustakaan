<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class favorites extends Model
{
    // Mengizinkan kolom untuk diisi massal
    protected $fillable = ['user_id', 'books_id'];

    /**
     * Relasi ke model books
     */
    public function book()
    {
        // Parameter:
        // 1. Model tujuan (books)
        // 2. Foreign Key di tabel favorites (books_id)
        // 3. Primary Key di tabel books (id)
        return $this->belongsTo(books::class, 'books_id', 'id');
    }
}
