<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookType extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'serials_per_book','minimum_order'];

    protected $casts = [
        'serials_per_book' => 'integer',
    ];

    // للتأكد من أن الاسم فريد عند الحفظ
    public static function boot()
    {
        parent::boot();
        static::saving(function ($model) {
            $model->name = trim($model->name);
        });
    }
}