<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    // Satu kategori memiliki banyak buku
    public function books()
    {
        return $this->hasMany(Book::class);
    }
}   