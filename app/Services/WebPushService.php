<?php

namespace App\Services;

use App\Models\ChatRoom;
use App\Models\Notification;
use App\Support\PwaUrl;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;
use Throwable;

class WebPushService
{
    public function sendToUser(int $userId, string $title, string $body, string $url, ?int $notificationId = null): int
    {
        $subscriptions = DB::table('push_subscriptions')
            ->where('user_id', $userId)
            ->where('is_active', 1)
            ->get();

        if ($subscriptions->isEmpty()) {
            return 0;
        }

        $webPush = $this->client();
        if (! $webPush) {
            return 0;
        }

        $payload = json_encode([
            'title' => $title,
            'body' => $body,
            'url' => $url,
            'notification_id' => $notificationId,
            'icon' => PwaUrl::staticUrl('pwa/notify-icon.png'),
            'badge' => PwaUrl::staticUrl('pwa/notify-badge.png'),
            'image' => PwaUrl::staticUrl('pwa/notify-banner.jpg'),
        ], JSON_UNESCAPED_UNICODE);

        foreach ($subscriptions as $row) {
            try {
                $webPush->queueNotification(
                    Subscription::create([
                        'endpoint' => $row->endpoint,
                        'publicKey' => $row->p256dh,
                        'authToken' => $row->auth,
                        'contentEncoding' => 'aes128gcm',
                    ]),
                    $payload
                );
            } catch (Throwable $e) {
                Log::warning('web-push queue failed', ['user_id' => $userId, 'error' => $e->getMessage()]);
            }
        }

        $sent = 0;
        try {
            foreach ($webPush->flush() as $report) {
                $endpoint = $report->getRequest()->getUri()->__toString();
                if ($report->isSuccess()) {
                    $sent++;
                    continue;
                }

                DB::table('push_subscriptions')
                    ->where('endpoint_hash', hash('sha256', $endpoint))
                    ->update([
                        'is_active' => $report->isSubscriptionExpired() ? 0 : 1,
                        'updated_at' => now(),
                    ]);
            }
        } catch (Throwable $e) {
            Log::warning('web-push flush failed', ['user_id' => $userId, 'error' => $e->getMessage()]);
        }

        return $sent;
    }

    public function sendForNotification(Notification $notification): int
    {
        $data = $notification->data;
        if (is_string($data)) {
            $data = json_decode($data, true) ?: [];
        }
        $data = is_array($data) ? $data : [];

        [$title, $body] = $this->copyFor($notification->type, $data);

        return $this->sendToUser(
            (int) $notification->user_id,
            $title,
            $body,
            $this->urlFor($notification->type, $data, $notification->id),
            $notification->id
        );
    }

    public function sendChatMessage(int $userId, ChatRoom $room, string $senderName, string $preview): int
    {
        $body = $preview !== '' ? $preview : 'أُرسل ملف في الغرفة.';

        return $this->sendToUser(
            $userId,
            'رسالة في '.$room->title,
            $senderName.': '.$body,
            route('chat.rooms.show', $room)
        );
    }

    public function copyFor(string $type, array $data): array
    {
        $docTitle = (string) ($data['title'] ?? '');
        $sender = (string) ($data['sender'] ?? $data['sender_name'] ?? '');

        return match ($type) {
            'document_received' => [
                ! empty($data['is_cc']) ? 'نسخة وثيقة جديدة' : 'وثيقة واردة',
                trim(($sender ? $sender.' — ' : '').($docTitle ?: 'وصلك مستند جديد')),
            ],
            'reply_received' => [
                'رد جديد',
                trim(($sender ? $sender.' — ' : '').($docTitle ?: 'وصلك رد على وثيقة')),
            ],
            'chat_invite', 'chat_added' => [
                'دعوة لغرفة محادثة',
                trim(($sender ? $sender.' دعاك إلى ' : '').($docTitle ?: 'غرفة جديدة')),
            ],
            'reminder' => [
                'تذكير شخصي',
                $docTitle !== '' ? $docTitle : 'حان موعد تنبيهك',
            ],
            default => ['إشعار جديد', $docTitle !== '' ? $docTitle : 'لديك تحديث في منظومة المراسلات'],
        };
    }

    public function urlFor(string $type, array $data, ?int $notificationId = null): string
    {
        $url = url('/');

        if (! empty($data['slug']) && \App\Models\ChatRoom::where('slug', $data['slug'])->exists()) {
            $url = url('/chat-rooms/'.$data['slug']);
        } elseif (in_array($type, ['chat_invite', 'chat_added'], true)) {
            $url = url('/chat-rooms');
        } elseif (in_array($type, ['document_received', 'reply_received'], true) && ! empty($data['document_id'])) {
            $url = url('/documents/'.$data['document_id']);
        } elseif ($type === 'reminder') {
            $url = url('/reminders');
        }

        if ($notificationId) {
            $url .= (str_contains($url, '?') ? '&' : '?').'notification_id='.$notificationId;
        }

        return $url;
    }

    private function client(): ?WebPush
    {
        $public = config('services.webpush.vapid_public_key');
        $private = config('services.webpush.vapid_private_key');
        $subject = config('services.webpush.vapid_subject');

        if (! $public || ! $private) {
            Log::warning('VAPID keys missing. Run php artisan pwa:vapid');

            return null;
        }

        return new WebPush([
            'VAPID' => [
                'subject' => $subject,
                'publicKey' => $public,
                'privateKey' => $private,
            ],
        ]);
    }
}
