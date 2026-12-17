<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookRequest extends Model
{
    protected $fillable = [
        'request_code',
        'book_id',
        'requester_id',
        'quantity',
        'notes',
        'status',
    ];

    // Permintaan merujuk pada satu buku
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    // Permintaan diajukan oleh satu user (penerima)
    public function requester()
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    // Satu permintaan selesai memiliki satu bukti serah terima
    public function handover()
    {
        return $this->hasOne(Handover::class);
    }
}