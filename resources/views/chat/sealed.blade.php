@extends('layouts.app')
@section('title', 'محادثة مغلقة · '.$room->title)

@section('content')
<div class="container py-3">
    <div class="page-surface" style="max-width:860px;margin:0 auto;">
        <div class="page-hero">
            <h1>{{ $room->title }}</h1>
            <small>
                أنشأها {{ $room->creator->profile?->official_name ?? $room->creator->name }}
                · أُغلقت {{ optional($room->closed_at)->format('Y/m/d H:i') }}
                · {{ $room->closed_reason === 'expired' ? 'انتهى الوقت' : 'أُغلقت يدوياً' }}
            </small>
        </div>
        <div class="page-body">
            <p class="text-muted mb-4">
                المشاركون:
                {{ $room->members->map(fn($m) => $m->user->profile?->official_name ?? $m->user->name)->implode('، ') }}
            </p>
            <div class="archive-thread">
                @foreach($messages as $message)
                    <div class="archive-msg {{ $message->type }}">
                        @if($message->type === 'system')
                            <em>{{ $message->body }}</em>
                        @else
                            <div class="d-flex justify-content-between gap-2">
                                <strong>{{ $message->user?->profile?->official_name ?? $message->user?->name }}</strong>
                                <small class="text-muted">{{ $message->created_at->format('Y/m/d H:i') }}</small>
                            </div>
                            @if($message->body)<div>{{ $message->body }}</div>@endif
                            @if($message->file_path)
                                @if($message->isImage())
                                    <a href="{{ route('chat.rooms.attachment', [$room, $message]) }}" target="_blank" rel="noopener">
                                        <img src="{{ route('chat.rooms.attachment', [$room, $message]) }}" alt="{{ $message->original_name }}" style="max-width:240px;border-radius:10px;margin-top:8px;">
                                    </a>
                                @else
                                    <a href="{{ route('chat.rooms.attachment', [$room, $message]) }}">{{ $message->original_name }}</a>
                                @endif
                            @endif
                        @endif
                    </div>
                @endforeach
            </div>
            <a href="{{ route('chat.rooms.archive') }}" class="btn btn-outline-dark mt-3">عودة للأرشيف</a>
        </div>
    </div>
</div>
<style>
    .archive-thread { display: flex; flex-direction: column; gap: 10px; }
    .archive-msg {
        background: #fffdf8;
        border: 1px solid rgba(212,168,86,.25);
        border-radius: 14px;
        padding: 12px 14px;
    }
    .archive-msg.system {
        background: transparent;
        border-style: dashed;
        text-align: center;
        color: #6f7a88;
    }
</style>
@endsection
