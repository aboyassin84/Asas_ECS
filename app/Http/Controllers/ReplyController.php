<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Notification;
use App\Models\Reply;
use App\Support\SecureUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReplyController extends Controller
{
    public function store(Request $request, Document $document)
    {
        $request->validate([
            'content' => 'required|string',
            'recipients' => 'nullable|array',
            'recipients.*' => 'exists:users,id',
            ...SecureUpload::rules(),
        ]);

        // من سيتلقى الرد؟
        $recipientIds = $request->has('recipients')
            ? array_map('intval', $request->recipients)
            : [(int) $document->sender_id];

        try {
            DB::beginTransaction();

            // احفظ الرد
            $reply = $document->replies()->create([
                'user_id' => auth()->id(),
                'content' => $request->content,
                'recipient_ids' => $recipientIds,
            ]);

            // لوج لفحص recipient_ids
            Log::info('Reply created', [
                'document_id' => $document->id,
                'reply_id' => $reply->id,
                'recipient_ids' => $recipientIds,
                'user_id' => auth()->id(),
            ]);

            SecureUpload::storeMany($request->file('attachments'), 'replies/' . date('Y/m'), $document->id, $reply->id);

            // إنشاء DocumentReceipt وإشعارات
            foreach ($recipientIds as $userId) {
                if ($userId == auth()->id()) continue;

                \App\Models\DocumentReceipt::firstOrCreate([
                    'document_id' => $document->id,
                    'user_id' => $userId,
                ], [
                    'received_at' => now(),
                    'read_at' => null,
                ]);

                Notification::create([
                    'user_id' => $userId,
                    'type' => 'reply_received',
                    'data' => [
                        'document_id' => $document->id,
                        'document_number' => $document->document_number,
                        'title' => $document->title,
                        'sender_name' => auth()->user()->name,
                        'sender_id' => auth()->id(),
                        'reply_id' => $reply->id,
                    ],
                    'read_at' => null,
                ]);
            }

            DB::commit();
            return redirect()->back()->with('success', 'تم إرسال الرد بنجاح');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating reply: ' . $e->getMessage());
            return redirect()->back()->with('error', 'حدث خطأ أثناء إرسال الرد: ' . $e->getMessage());
        }
    }
}