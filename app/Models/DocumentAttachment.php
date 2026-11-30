<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocumentAttachment extends Model
{
    use SoftDeletes;
    protected $fillable = ['document_id', 'file_path', 'original_name', 'mime_type', 'size', 'uploaded_by',];
    protected $casts = ['size' => 'integer',];
    public function document()
    {
        return $this->belongsTo(Document::class);
    }
    public function uploader()
    {
        return $this->belongsTo(\App\Models\User::class, 'uploaded_by');
    }
}