<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class ChatRoom extends Model
{
    protected $guarded = [];

    protected $casts = [
        'opens_at' => 'datetime',
        'closes_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(ChatRoomMember::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ChatMessage::class);
    }

    public function isOpen(): bool
    {
        if ($this->status !== 'open') {
            return false;
        }

        return ! $this->closes_at || $this->closes_at->isFuture();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function remainingSeconds(): int
    {
        if (! $this->closes_at) {
            return 0;
        }

        return max(0, $this->closes_at->getTimestamp() - now()->getTimestamp());
    }

    public function close(string $reason = 'expired'): void
    {
        if ($this->status === 'closed') {
            return;
        }

        $this->update([
            'status' => 'closed',
            'closed_at' => now(),
            'closed_reason' => $reason,
        ]);
    }

    public function hasMember(int $userId): bool
    {
        return $this->members()->where('user_id', $userId)->exists();
    }

    public function isHost(int $userId): bool
    {
        return (int) $this->creator_id === $userId
            || $this->members()->where('user_id', $userId)->where('role', 'host')->exists();
    }
}
