<?php

namespace App\Observers;

use App\Models\Notification;
use App\Services\WebPushService;
use Throwable;

class NotificationObserver
{
    public bool $afterCommit = true;

    public function created(Notification $notification): void
    {
        try {
            app(WebPushService::class)->sendForNotification($notification);
        } catch (Throwable) {
            // Push must never block document or chat writes.
        }
    }
}
