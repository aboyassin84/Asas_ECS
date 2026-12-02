<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'remind_at',
        'is_completed',
        'push_sent_at',
        'is_recurring',
        'recurrence_type',
        'recurrence_interval',
    ];

    protected $casts = [
        'remind_at' => 'datetime',
        'is_completed' => 'boolean',
        'push_sent_at' => 'datetime',
        'is_recurring' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function duplicateForNextOccurrence(): self
    {
        $interval = max(1, (int) ($this->recurrence_interval ?: 1));

        $nextDate = match ($this->recurrence_type) {
            'daily' => $this->remind_at->copy()->addDays($interval),
            'weekly' => $this->remind_at->copy()->addWeeks($interval),
            'monthly' => $this->remind_at->copy()->addMonths($interval),
            default => $this->remind_at->copy()->addDay(),
        };

        return $this->replicate()->fill([
            'remind_at' => $nextDate,
            'is_completed' => false,
        ]);
    }
}