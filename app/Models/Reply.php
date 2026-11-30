<?php

namespace App\Models;

use App\Models\Concerns\HasJsonUserScope;
use Illuminate\Database\Eloquent\Model;

class Reply extends Model
{
    use HasJsonUserScope;

    protected $fillable = ['document_id', 'user_id', 'recipient_ids','content'];


    protected $casts = [
        'recipient_ids' => 'array', // ✅ هذا هو الحل!
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function document()
    {
        return $this->belongsTo(Document::class);
    }
    public function attachments()
    {
        return $this->hasMany(DocumentAttachment::class, 'reply_id');
    }
}