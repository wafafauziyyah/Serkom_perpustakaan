<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class books extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'publisher',
        'isbn',
        'cover',
        'sinopsis',
        'available_copies',
        'category_id',
        'file_buku'
    ];

    public function category()
    {
        return $this->belongsTo(categories::class);
    }
}
