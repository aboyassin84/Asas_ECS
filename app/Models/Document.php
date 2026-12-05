<?php

namespace App\Models;

use App\Models\Concerns\HasJsonUserScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use SoftDeletes, HasFactory, HasJsonUserScope;

    const TYPE_INCOMING = 'واردة';
    const TYPE_OUTGOING = 'صادرة';

    protected $fillable = [
        'title',
        'content', // النص العام أو الملاحظات
        'type', // واردة / صادرة
        'document_number',
        'template_id',
        'data', // JSON: البيانات المعبأة من القالب
        'sender_id',
        'sender_type', // مثلاً: user, department
        'recipient_type', // user, department, branch
        'recipient_ids', // JSON: [1, 5, 8] (user IDs)
        'cc_recipients',
        'priority', // عادية، عالية، فورية
        'status', // مرسَلة، مستلمة، مقروءة، مغلقة
        'category', // مثلاً: HR, Finance
        'department', // القسم
        'branch', // الفرع
        'issued_at', // تاريخ الإصدار
    ];

    protected $casts = [
        'data' => 'array',
        'recipient_ids' => 'array',
        'cc_recipients' => 'array',
        'issued_at' => 'datetime',
    ];

    // العلاقات
    public function template()
    {
        return $this->belongsTo(Template::class);
    }

    public function sender()
    {
        return $this->belongsTo(\App\Models\User::class, 'sender_id');
    }

    public function attachments()
    {
        return $this->hasMany(DocumentAttachment::class);
    }

    public function receipts()
    {
        return $this->hasMany(DocumentReceipt::class);
    }

    public function resolveRouteBinding($value, $field = null)
    {
        $field = $field ?? $this->getRouteKeyName();

        return $this->newQuery()
            ->where(function ($query) use ($field, $value) {
                $query->where($field, $value);
                if (! is_numeric($value)) {
                    $query->orWhere('document_number', $value);
                }
            })
            ->first();
    }

    public function replies()
    {
        return $this->hasMany(Reply::class)->orderBy('created_at', 'asc');
    }
       /**
     * التحقق إذا كان المستخدم من مستلمي CC
     */
    public function isCCRecipient($userId)
    {
        return in_array($userId, $this->cc_recipients ?? []);
    }
    
    /**
     * التحقق إذا كان المستخدم من المستلمين الأساسيين
     */
    public function isMainRecipient($userId)
    {
        return in_array($userId, $this->recipient_ids ?? []);
    }
    
    /**
     * الحصول على مستلمي CC ككائنات User
     */
    public function ccRecipients()
    {
        return User::whereIn('id', $this->cc_recipients ?? [])->get();
    }


 /**
     * التحقق مما إذا كانت الوثيقة غير مقروءة من قبل مستخدم معين
     */
    public function isUnreadByUser($userId)
    {
        // إذا كان المستخدم هو المرسل، تعتبر مقروءة
        if ($this->sender_id == $userId) {
            return false;
        }

        // البحث في receipts للتحقق من حالة القراءة
        $receipt = $this->receipts()
            ->where('user_id', $userId)
            ->first();

        // إذا لم يكن هناك إيصال، أو كان غير مقروء
        if (!$receipt || is_null($receipt->read_at)) {
            return true;
        }

        return false;
    }
}