<?php

namespace App\Console\Commands;

use App\Models\Reminder;
use App\Services\WebPushService;
use Illuminate\Console\Command;
use Throwable;

class DispatchDueReminders extends Command
{
    protected $signature = 'reminders:dispatch-due';

    protected $description = 'Send web-push for due personal reminders';

    public function handle(WebPushService $push): int
    {
        $due = Reminder::query()
            ->where('is_completed', false)
            ->whereNull('push_sent_at')
            ->where('remind_at', '<=', now())
            ->where('remind_at', '>=', now()->subHours(12))
            ->get();

        foreach ($due as $reminder) {
            try {
                $push->sendToUser(
                    (int) $reminder->user_id,
                    'تذكير شخصي',
                    $reminder->title,
                    url('/reminders')
                );
                $reminder->forceFill(['push_sent_at' => now()])->save();
            } catch (Throwable) {
                // Keep the scheduler healthy even if one device fails.
            }
        }

        return self::SUCCESS;
    }
}
