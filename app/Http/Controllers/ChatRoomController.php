<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\ChatRoom;
use App\Models\ChatRoomMember;
use App\Models\Notification;
use App\Models\User;
use App\Services\WebPushService;
use App\Support\SecureUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ChatRoomController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $live = ChatRoom::query()
            ->where('status', 'open')
            ->whereHas('members', fn ($q) => $q->where('user_id', $userId))
            ->with(['creator.profile', 'members.user.profile'])
            ->latest()
            ->get()
            ->each(fn (ChatRoom $room) => $this->expireIfNeeded($room));

        $live = $live->filter(fn (ChatRoom $room) => $room->status === 'open');

        return view('chat.index', compact('live'));
    }

    public function archive(Request $request)
    {
        $dateFrom = $request->input('date_from', now()->subMonth()->startOfMonth()->toDateString());
        $dateTo = $request->input('date_to', now()->toDateString());
        $q = trim((string) $request->input('q', ''));

        $rooms = ChatRoom::query()
            ->where('status', 'closed')
            ->whereHas('members', fn ($query) => $query->where('user_id', Auth::id()))
            ->when($dateFrom, fn ($query) => $query->whereDate('closed_at', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('closed_at', '<=', $dateTo))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('title', 'like', '%'.$q.'%')
                        ->orWhere('topic', 'like', '%'.$q.'%')
                        ->orWhereHas('messages', fn ($m) => $m->where('body', 'like', '%'.$q.'%'));
                });
            })
            ->with(['creator.profile', 'members.user.profile'])
            ->withCount('messages')
            ->latest('closed_at')
            ->get();

        return view('chat.archive', compact('rooms', 'dateFrom', 'dateTo', 'q'));
    }

    public function create()
    {
        $users = User::with('profile')
            ->where('id', '!=', Auth::id())
            ->orderBy('name')
            ->get();

        return view('chat.create', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:80',
            'topic' => 'nullable|string|max:160',
            'duration' => 'required|in:15,30,60,120',
            'members' => 'required|array|min:1|max:20',
            'members.*' => 'exists:users,id',
        ]);

        $memberIds = collect($data['members'])
            ->map(fn ($id) => (int) $id)
            ->reject(fn ($id) => $id === Auth::id())
            ->unique()
            ->values();

        $room = DB::transaction(function () use ($data, $memberIds) {
            $minutes = (int) $data['duration'];
            $room = ChatRoom::create([
                'slug' => Str::lower(Str::random(10)),
                'title' => $data['title'],
                'topic' => $data['topic'] ?? null,
                'creator_id' => Auth::id(),
                'status' => 'open',
                'duration_minutes' => $minutes,
                'opens_at' => now(),
                'closes_at' => now()->addMinutes($minutes),
                'theme' => 'orbit',
            ]);

            $this->addMember($room, Auth::id(), 'host', now());

            foreach ($memberIds as $userId) {
                $this->addMember($room, $userId, 'member');
                $this->inviteNotify($room, $userId, 'chat_invite');
            }

            ChatMessage::create([
                'chat_room_id' => $room->id,
                'user_id' => Auth::id(),
                'type' => 'system',
                'body' => 'فُتحت الغرفة لمدة '.$minutes.' دقيقة. عند انتهاء الوقت تُحفظ تلقائياً في أرشيف المحادثات.',
            ]);

            return $room;
        });

        return redirect()->route('chat.rooms.show', $room);
    }

    public function show(ChatRoom $room)
    {
        $this->authorizeMember($room);
        $this->expireIfNeeded($room);

        Notification::where('user_id', Auth::id())
            ->whereIn('type', ['chat_invite', 'chat_added'])
            ->whereNull('read_at')
            ->get()
            ->each(function (Notification $n) use ($room) {
                if (($n->data['slug'] ?? null) === $room->slug) {
                    $n->update(['read_at' => now()]);
                }
            });

        $member = $room->members()->where('user_id', Auth::id())->first();
        $member?->update([
            'joined_at' => $member->joined_at ?? now(),
            'last_seen_at' => now(),
            'last_read_at' => now(),
        ]);

        $room->load(['members.user.profile', 'creator.profile']);
        $messages = $room->messages()->with('user.profile')->orderBy('id')->get();
        $users = User::with('profile')->where('id', '!=', Auth::id())->orderBy('name')->get();

        if ($room->status === 'closed') {
            return view('chat.sealed', compact('room', 'messages'));
        }

        return view('chat.chamber', compact('room', 'messages', 'users'));
    }

    public function messages(Request $request, ChatRoom $room)
    {
        $this->authorizeMember($room);
        $this->expireIfNeeded($room);

        $after = (int) $request->query('after', 0);
        $messages = $room->messages()
            ->with('user.profile')
            ->when($after > 0, fn ($q) => $q->where('id', '>', $after))
            ->orderBy('id')
            ->get()
            ->map(fn (ChatMessage $m) => $this->serializeMessage($m, $room));

        $room->members()->where('user_id', Auth::id())->update([
            'last_seen_at' => now(),
            'last_read_at' => now(),
        ]);

        $presence = $room->members()->with('user.profile')->get()->map(function (ChatRoomMember $m) {
            return [
                'id' => $m->user_id,
                'name' => $this->displayName($m->user),
                'role' => $m->role,
                'online' => $m->last_seen_at && $m->last_seen_at->gt(now()->subSeconds(20)),
            ];
        });

        return response()->json([
            'status' => $room->status,
            'remaining' => $room->remainingSeconds(),
            'closes_at' => optional($room->closes_at)?->toIso8601String(),
            'messages' => $messages,
            'presence' => $presence,
        ]);
    }

    public function send(Request $request, ChatRoom $room)
    {
        $this->authorizeMember($room);
        $this->expireIfNeeded($room);

        if (! $room->isOpen()) {
            return response()->json(['message' => 'الغرفة مغلقة.'], 422);
        }

        $data = $request->validate([
            'body' => 'nullable|string|max:2000',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx|max:'.SecureUpload::MAX_KILOBYTES,
        ]);

        $body = trim((string) ($data['body'] ?? ''));
        $file = $request->file('file');

        if ($body === '' && ! $file) {
            return response()->json(['message' => 'اكتب رسالة أو أرفق ملفاً.'], 422);
        }

        $stored = null;
        if ($file) {
            $stored = SecureUpload::storeOne($file, 'chat/'.$room->id);
        }

        $message = ChatMessage::create([
            'chat_room_id' => $room->id,
            'user_id' => Auth::id(),
            'type' => $stored ? 'file' : 'text',
            'body' => $body,
            'file_path' => $stored['file_path'] ?? null,
            'original_name' => $stored['original_name'] ?? null,
            'mime_type' => $stored['mime_type'] ?? null,
            'size' => $stored['size'] ?? null,
        ]);

        $message->load('user.profile');

        $preview = $body !== '' ? mb_substr($body, 0, 120) : '';
        $senderName = $this->displayName(Auth::user());
        $push = app(WebPushService::class);
        $room->members()->with('user')->get()->each(function (ChatRoomMember $member) use ($push, $room, $senderName, $preview) {
            if ((int) $member->user_id === (int) Auth::id()) {
                return;
            }
            if ($member->last_seen_at && $member->last_seen_at->gt(now()->subSeconds(20))) {
                return;
            }
            try {
                $push->sendChatMessage((int) $member->user_id, $room, $senderName, $preview);
            } catch (\Throwable) {
            }
        });

        return response()->json($this->serializeMessage($message, $room));
    }

    public function attachment(ChatRoom $room, ChatMessage $message)
    {
        $this->authorizeMember($room);
        abort_unless((int) $message->chat_room_id === (int) $room->id && $message->file_path, 404);

        $disk = Storage::disk('public');
        abort_unless($disk->exists($message->file_path), 404);

        $disposition = $message->isImage() ? 'inline' : 'attachment';

        return $disk->response($message->file_path, $message->original_name, [
            'Content-Disposition' => $disposition.'; filename="'.$message->original_name.'"',
        ]);
    }

    public function addMembers(Request $request, ChatRoom $room)
    {
        $this->authorizeHost($room);
        $this->expireIfNeeded($room);

        if (! $room->isOpen()) {
            return back()->with('error', 'لا يمكن إضافة أعضاء لغرفة مغلقة.');
        }

        $data = $request->validate([
            'members' => 'required|array|min:1|max:20',
            'members.*' => 'exists:users,id',
        ]);

        foreach ($data['members'] as $userId) {
            $userId = (int) $userId;
            if ($room->hasMember($userId)) {
                continue;
            }
            $this->addMember($room, $userId, 'member');
            $this->inviteNotify($room, $userId, 'chat_added');
            ChatMessage::create([
                'chat_room_id' => $room->id,
                'user_id' => Auth::id(),
                'type' => 'system',
                'body' => 'أُضيف '.$this->displayName(User::with('profile')->find($userId)).' إلى الغرفة.',
            ]);
        }

        return back()->with('success', 'تمت دعوة المشاركين الجدد.');
    }

    public function extend(ChatRoom $room)
    {
        $this->authorizeHost($room);
        $this->expireIfNeeded($room);

        if (! $room->isOpen()) {
            return response()->json(['message' => 'الغرفة مغلقة.'], 422);
        }

        $room->update([
            'closes_at' => $room->closes_at->copy()->addMinutes(15),
            'duration_minutes' => $room->duration_minutes + 15,
        ]);

        ChatMessage::create([
            'chat_room_id' => $room->id,
            'user_id' => Auth::id(),
            'type' => 'system',
            'body' => 'مُدّد الوقت ربع ساعة إضافية.',
        ]);

        return response()->json([
            'remaining' => $room->fresh()->remainingSeconds(),
            'closes_at' => $room->fresh()->closes_at->toIso8601String(),
        ]);
    }

    public function close(ChatRoom $room)
    {
        $this->authorizeHost($room);

        if ($room->status !== 'closed') {
            $room->close('manual');
            ChatMessage::create([
                'chat_room_id' => $room->id,
                'user_id' => Auth::id(),
                'type' => 'system',
                'body' => 'أُغلقت الغرفة وحُفظت في أرشيف المحادثات.',
            ]);
        }

        return redirect()->route('chat.rooms.show', $room)->with('success', 'أُغلقت الغرفة وحُفظت.');
    }

    private function expireIfNeeded(ChatRoom $room): void
    {
        if ($room->status === 'open' && $room->closes_at && $room->closes_at->isPast()) {
            $room->close('expired');
            ChatMessage::create([
                'chat_room_id' => $room->id,
                'user_id' => null,
                'type' => 'system',
                'body' => 'أُغلقت الغرفة تلقائياً بانتهاء الوقت، وحُفظت في أرشيف المحادثات.',
            ]);
            $room->refresh();
        }
    }

    private function authorizeMember(ChatRoom $room): void
    {
        abort_unless($room->hasMember(Auth::id()), 403, 'هذه الغرفة مخصصة للمشاركين فقط.');
    }

    private function authorizeHost(ChatRoom $room): void
    {
        abort_unless($room->isHost(Auth::id()), 403);
    }

    private function addMember(ChatRoom $room, int $userId, string $role, $joinedAt = null): void
    {
        ChatRoomMember::firstOrCreate(
            ['chat_room_id' => $room->id, 'user_id' => $userId],
            [
                'role' => $role,
                'invited_at' => now(),
                'joined_at' => $joinedAt,
            ]
        );
    }

    private function inviteNotify(ChatRoom $room, int $userId, string $type): void
    {
        Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'data' => [
                'room_id' => $room->id,
                'slug' => $room->slug,
                'title' => $room->title,
                'sender' => $this->displayName(Auth::user()),
                'closes_at' => optional($room->closes_at)?->toDateTimeString(),
            ],
            'read_at' => null,
        ]);
    }

    private function serializeMessage(ChatMessage $message, ChatRoom $room): array
    {
        return [
            'id' => $message->id,
            'type' => $message->type === 'signal' ? 'text' : $message->type,
            'body' => $message->body,
            'mine' => $message->user_id === Auth::id(),
            'user_id' => $message->user_id,
            'name' => $message->user ? $this->displayName($message->user) : 'النظام',
            'initial' => mb_substr($message->user ? $this->displayName($message->user) : 'ن', 0, 1),
            'at' => $message->created_at->timezone(config('app.timezone'))->format('H:i'),
            'file' => $message->file_path ? [
                'url' => route('chat.rooms.attachment', [$room, $message]),
                'name' => $message->original_name,
                'image' => $message->isImage(),
            ] : null,
        ];
    }

    private function displayName(?User $user): string
    {
        if (! $user) {
            return 'مجهول';
        }

        return $user->profile?->official_name ?: $user->name;
    }
}
