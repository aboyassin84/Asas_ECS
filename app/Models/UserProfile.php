<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    protected $fillable = [
        'user_id',
        'official_name',
        'job_title',
        'department',
        'branch',
        'signature_path',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}