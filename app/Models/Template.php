<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Template extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'document_type_id',
        'fields', // JSON: قائمة الحقول المطلوبة
        'blade_view', // اسم ملف العرض (مثلاً: templates.hr.hiring)
        'is_active',
    ];

    protected $casts = [
        'fields' => 'array',
        'is_active' => 'boolean',
    ];

    // علاقة مع نوع الوثيقة
    public function documentType()
    {
        return $this->belongsTo(DocumentType::class);
    }
}