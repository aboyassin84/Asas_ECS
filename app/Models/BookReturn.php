<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookReturn extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_transaction_id',
        'book_type_id',
        'employee_name',
        'location',
        'books_count',
        'start_serial',
        'end_serial',
        'received_date',
        'returned_books_count',
    'returned_start_serial', 
    'returned_end_serial',
        'return_date',
        'is_returned',
        'notes'
    ];

    protected $casts = [
        'received_date' => 'date',
        'return_date' => 'date',
        'is_returned' => 'boolean'
    ];

    // العلاقة مع المعاملة الأصلية
    public function bookTransaction()
    {
        return $this->belongsTo(BookTransaction::class);
    }

    // العلاقة مع نوع الدفتر
    public function bookType()
    {
        return $this->belongsTo(BookType::class);
    }

    // scope للدفاتر المعلقة
    public function scopePending($query)
    {
        return $query->where('is_returned', false);
    }

    // scope للدفاتر المسلمة
    public function scopeReturned($query)
    {
        return $query->where('is_returned', true);
    }

    // الحصول على المدة منذ الاستلام
    public function getDaysSinceReceivedAttribute()
    {
        return $this->received_date->diffInDays(now());
    }
    
    
// دالة للحصول على المتبقي للإرجاع
public function getRemainingBooksAttribute()
{
    return $this->books_count - $this->returned_books_count;
}

// دالة للتحقق إذا كان هناك إرجاع جزئي
public function getHasPartialReturnAttribute()
{
    return $this->returned_books_count > 0 && !$this->is_returned;
}
}