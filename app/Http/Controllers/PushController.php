<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PushController extends Controller
{
    public function subscribe(Request $request)
    {
        $data = $request->validate([
            'endpoint' => 'required|string|max:4096',
            'keys.p256dh' => 'required|string',
            'keys.auth' => 'required|string',
        ]);

        $hash = hash('sha256', $data['endpoint']);
        $payload = [
            'user_id' => $request->user()->id,
            'endpoint' => $data['endpoint'],
            'endpoint_hash' => $hash,
            'p256dh' => $data['keys']['p256dh'],
            'auth' => $data['keys']['auth'],
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
            'is_active' => 1,
            'updated_at' => now(),
        ];

        $existing = DB::table('push_subscriptions')->where('endpoint_hash', $hash)->first();
        if ($existing) {
            DB::table('push_subscriptions')->where('id', $existing->id)->update($payload);
        } else {
            $payload['created_at'] = now();
            DB::table('push_subscriptions')->insert($payload);
        }

        return response()->json(['ok' => true]);
    }

    public function unsubscribe(Request $request)
    {
        $data = $request->validate([
            'endpoint' => 'required|string|max:4096',
        ]);

        DB::table('push_subscriptions')
            ->where('user_id', $request->user()->id)
            ->where('endpoint_hash', hash('sha256', $data['endpoint']))
            ->update([
                'is_active' => 0,
                'updated_at' => now(),
            ]);

        return response()->json(['ok' => true]);
    }

    public function delivered(Request $request, int $id)
    {
        return response()->json(['ok' => true]);
    }

    public function opened(Request $request, int $id)
    {
        Notification::query()
            ->where('id', $id)
            ->where('user_id', $request->user()->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json(['ok' => true]);
    }
}
