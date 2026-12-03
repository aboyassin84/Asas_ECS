<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
     protected $guarded = [];


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
    protected $with = ['permissions', 'profile'];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'permission_user');
    }
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** @var array<string, int>|null */
    private ?array $permissionNameSet = null;

    public function hasPermission($permissionName): bool
    {
        return (bool) app(\App\Support\Permissions\PermissionRegistry::class)->check($this, (string) $permissionName);
    }

    public function hasPermissionName(string $name): bool
    {
        $this->permissionNameSet ??= $this->permissions->pluck('name')->flip()->all();

        return isset($this->permissionNameSet[$name]);
    }

    public function forgetPermissionCache(): void
    {
        $this->permissionNameSet = null;
        $this->unsetRelation('permissions');
    }

    public function canAccess(string ...$permissions): bool
    {
        foreach ($permissions as $permission) {
            if ($this->hasPermission($permission)) {
                return true;
            }
        }

        return false;
    }

    public function profile()
    {
        return $this->hasOne(UserProfile::class);
    }
    /**
     * Get all documents sent by this user.
     */
    public function sentDocuments()
    {
        return $this->hasMany(Document::class, 'sender_id');
    }
    public function replies()
    {
        return $this->hasMany(Reply::class, 'user_id');
    }
    
    public function reminders()
{
    return $this->hasMany(Reminder::class);
}



    /**
     * ✅ العلاقة الجديدة: إيصالات الاستلام للمستخدم
     */
    public function receivedReceipts()
    {
        return $this->hasMany(DocumentReceipt::class, 'user_id');
    }

    /**
     * ✅ العلاقة الجديدة: الوثائق المستلمة كمستلم أساسي
     */
    public function receivedDocuments()
    {
        return $this->belongsToMany(Document::class, 'document_receipts', 'user_id', 'document_id')
            ->where('recipient_type', 'to')
            ->withPivot('received_at', 'read_at')
            ->withTimestamps();
    }

    /**
     * ✅ العلاقة الجديدة: الوثائق المستلمة كمستلم CC
     */
    public function ccDocuments()
    {
        return $this->belongsToMany(Document::class, 'document_receipts', 'user_id', 'document_id')
            ->where('recipient_type', 'cc')
            ->withPivot('received_at', 'read_at')
            ->withTimestamps();
    }
}