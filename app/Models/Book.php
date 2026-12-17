<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'user_id',
        'book_category_id',
        'title',
        'author',
        'condition',
        'type',
        'stock',
        'estimated_price',
        'weight_grams',
        'cover_image',
        'description',
        'status',
    ];

    // Buku dimiliki oleh satu user (donatur)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Buku masuk ke satu kategori
    public function category()
    {
        return $this->belongsTo(BookCategory::class, 'book_category_id');
    }

    // Satu buku bisa memiliki banyak pengajuan permintaan
    public function requests()
    {
        return $this->hasMany(BookRequest::class);
    }
}