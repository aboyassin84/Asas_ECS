<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocumentType extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'department', // مثلاً: HR, Finance, Engineering
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
    public function templates()
    {
        return $this->hasMany(\App\Models\Template::class);
    }
}