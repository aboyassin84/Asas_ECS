<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookStock extends Model
{
    use HasFactory;

    protected $fillable = ['book_type_id', 'total_books', 'next_serial'];

    public function bookType()
    {
        return $this->belongsTo(BookType::class);
    }
}