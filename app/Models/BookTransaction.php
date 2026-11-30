<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_type_id',
        'transaction_type', // 'receipt' أو 'delivery'
        'books_count',
        'start_serial',
        'end_serial',
        'location',
        'recipient',
        'notes',
        'date',
        'created_by'
    ];

    protected $casts = [
        'date' => 'date',
        'books_count' => 'integer',
        'start_serial' => 'integer',
        'end_serial' => 'integer',
    ];

    public function bookType()
    {
        return $this->belongsTo(BookType::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}