<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Handover extends Model
{
    protected $fillable = [
        'book_request_id',
        'method',
        'completed_at',
        'cost_saved',
        'paper_saved_grams',
        'recipient_review',
    ];

    protected function casts(): array
    {
        return [
            'completed_at' => 'date',
        ];
    }

    // Bukti serah terima milik satu permintaan buku
    public function bookRequest()
    {
        return $this->belongsTo(BookRequest::class);
    }
}