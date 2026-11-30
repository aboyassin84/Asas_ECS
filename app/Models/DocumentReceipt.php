<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocumentReceipt extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'document_id',
        'user_id',
        'recipient_type',
        'received_at',
        'read_at',
    ];

    protected $casts = [
        'received_at' => 'datetime',
        'read_at' => 'datetime',
    ];

    // العلاقات
    public function document()
    {
        return $this->belongsTo(Document::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
    
    
    /**
     * نطاق للحصول على إيصالات المستلمين الأساسيين
     */
    public function scopeMainRecipients($query)
    {
        return $query->where('recipient_type', 'to');
    }
    
    /**
     * نطاق للحصول على إيصالات مستلمي CC
     */
    public function scopeCCRecipients($query)
    {
        return $query->where('recipient_type', 'cc');
    }
    
    /**
     * التحقق إذا كانت الإيصال لـ CC
     */
    public function isCC()
    {
        return $this->recipient_type === 'cc';
    }
}