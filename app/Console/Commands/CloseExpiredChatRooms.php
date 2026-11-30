<?php

namespace App\Console\Commands;

use App\Models\ChatMessage;
use App\Models\ChatRoom;
use Illuminate\Console\Command;

class CloseExpiredChatRooms extends Command
{
    protected $signature = 'chat:close-expired';

    protected $description = 'Close timed chat rooms that have reached their deadline';

    public function handle(): int
    {
        $rooms = ChatRoom::query()
            ->where('status', 'open')
            ->whereNotNull('closes_at')
            ->where('closes_at', '<=', now())
            ->get();

        foreach ($rooms as $room) {
            $room->close('expired');
            ChatMessage::create([
                'chat_room_id' => $room->id,
                'user_id' => null,
                'type' => 'system',
                'body' => 'أُغلقت الغرفة تلقائياً بانتهاء الوقت، وحُفظت في أرشيف المحادثات.',
            ]);
        }

        $this->info('Closed '.$rooms->count().' rooms.');

        return self::SUCCESS;
    }
}
