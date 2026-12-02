@extends('layouts.app')
@section('title', 'محضر · '.$room->title)

@section('content')
@php
    $creatorName = $room->creator->profile?->official_name ?? $room->creator->name;
    $reason = $room->closed_reason === 'expired' ? 'أُغلقت بانتهاء الوقت' : 'أُغلقت يدوياً من المضيف';
@endphp
<div class="sealed-page">
    <header class="sealed-head">
        <div class="sealed-head__brand">
            <span class="sealed-wax"><i class="fas fa-stamp"></i></span>
            <div>
                <p class="sealed-kicker">محضر محادثة محفوظ</p>
                <h1>{{ $room->title }}</h1>
                @if($room->topic)<p class="sealed-topic">{{ $room->topic }}</p>@endif
            </div>
        </div>
        <div class="sealed-facts">
            <span><i class="fas fa-user-pen"></i> {{ $creatorName }}</span>
            <span><i class="fas fa-lock"></i> {{ $reason }}</span>
            <span><i class="fas fa-clock"></i> {{ optional($room->closed_at)->format('Y/m/d H:i') }}</span>
            <span><i class="fas fa-comments"></i> {{ $messages->count() }} رسالة</span>
        </div>
        <div class="sealed-people">
            @foreach($room->members as $member)
                @php $name = $member->user->profile?->official_name ?? $member->user->name ?? '؟'; @endphp
                <span class="sealed-chip" title="{{ $name }}">
                    <b>{{ mb_substr($name, 0, 1) }}</b>{{ $name }}
                </span>
            @endforeach
        </div>
    </header>

    <div class="sealed-well">
        @forelse($messages as $message)
            @php
                $mine = $message->user_id === auth()->id();
                $name = $message->user?->profile?->official_name ?? $message->user?->name ?? 'النظام';
            @endphp
            @if($message->type === 'system')
                <div class="sealed-sys">{{ $message->body }}</div>
            @else
                <article class="sealed-msg {{ $mine ? 'mine' : '' }}">
                    <span class="sealed-ava">{{ mb_substr($name, 0, 1) }}</span>
                    <div class="sealed-bubble">
                        <div class="sealed-who">
                            <strong>{{ $name }}</strong>
                            <time>{{ $message->created_at->timezone(config('app.timezone'))->format('Y/m/d H:i') }}</time>
                        </div>
                        @if($message->body)<p>{{ $message->body }}</p>@endif
                        @if($message->file_path)
                            @if($message->isImage())
                                <a href="{{ route('chat.rooms.attachment', [$room, $message]) }}" target="_blank" rel="noopener">
                                    <img class="sealed-img" src="{{ route('chat.rooms.attachment', [$room, $message]) }}" alt="{{ $message->original_name }}">
                                </a>
                            @else
                                <a class="sealed-file" href="{{ route('chat.rooms.attachment', [$room, $message]) }}">
                                    <i class="fas fa-paperclip"></i> {{ $message->original_name }}
                                </a>
                            @endif
                        @endif
                    </div>
                </article>
            @endif
        @empty
            <div class="sealed-sys">لا توجد رسائل في هذا المحضر.</div>
        @endforelse
    </div>

    <div class="sealed-foot">
        <a href="{{ route('chat.rooms.archive') }}" class="sealed-back"><i class="fas fa-arrow-right"></i> عودة للأرشيف</a>
    </div>
</div>
<style>
    .sealed-page {
        max-width: 820px;
        margin: 0 auto;
        padding: 8px 8px 28px;
    }
    .sealed-head {
        background: linear-gradient(160deg, #1b2129 0%, #12161b 55%, #0c1014 100%);
        color: #eef0f3;
        border-radius: 22px;
        padding: 22px 20px 18px;
        border: 1px solid rgba(212,168,86,.32);
        box-shadow: 0 18px 40px -24px rgba(18,22,27,.7);
        position: relative;
        overflow: hidden;
    }
    .sealed-head::after {
        content: "";
        position: absolute; left: 0; right: 0; bottom: 0; height: 3px;
        background: linear-gradient(90deg, transparent, #d4a856, transparent);
    }
    .sealed-head__brand { display: flex; gap: 14px; align-items: flex-start; }
    .sealed-wax {
        width: 52px; height: 52px; flex: none; border-radius: 50%;
        display: grid; place-items: center;
        background: radial-gradient(circle at 35% 30%, #f0d39a, #b88a33);
        color: #12161b; font-size: 20px;
        box-shadow: 0 0 0 4px rgba(18,22,27,.4);
    }
    .sealed-kicker { margin: 0; color: #f0d39a; font-size: 12px; font-weight: 800; letter-spacing: .04em; }
    .sealed-head h1 { margin: 4px 0 0; font-size: 1.35rem; color: #fff; }
    .sealed-topic { margin: 6px 0 0; color: #8f99a6; font-size: 13px; }
    .sealed-facts {
        display: flex; flex-wrap: wrap; gap: 8px 14px;
        margin-top: 14px; font-size: 12px; color: #c9b27a;
    }
    .sealed-facts i { margin-left: 5px; }
    .sealed-people { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 14px; }
    .sealed-chip {
        display: inline-flex; align-items: center; gap: 6px;
        background: rgba(255,255,255,.05); border: 1px solid rgba(212,168,86,.22);
        border-radius: 999px; padding: 4px 10px 4px 4px; font-size: 12px; color: #eef0f3;
    }
    .sealed-chip b {
        width: 22px; height: 22px; border-radius: 50%;
        display: grid; place-items: center;
        background: #0e1218; color: #f0d39a; font-size: 11px;
    }
    .sealed-well {
        margin-top: 16px;
        background:
            radial-gradient(circle at 20% 0, rgba(212,168,86,.08), transparent 36%),
            linear-gradient(180deg, #161b22, #0f1318);
        border: 1px solid rgba(212,168,86,.2);
        border-radius: 22px;
        padding: 18px 14px 22px;
        min-height: 240px;
        display: flex; flex-direction: column; gap: 12px;
    }
    .sealed-sys {
        align-self: center;
        max-width: 90%;
        text-align: center;
        color: #c9b27a;
        font-size: 12px;
        border: 1px dashed rgba(212,168,86,.35);
        border-radius: 999px;
        padding: 6px 14px;
    }
    .sealed-msg { display: flex; gap: 8px; max-width: min(92%, 560px); align-items: flex-end; }
    .sealed-msg.mine { align-self: flex-end; flex-direction: row-reverse; }
    .sealed-msg:not(.mine) { align-self: flex-start; }
    .sealed-ava {
        width: 32px; height: 32px; flex: none; border-radius: 50%;
        display: grid; place-items: center;
        background: #12161b; color: #f0d39a; font-weight: 800; font-size: 13px;
        border: 1px solid rgba(212,168,86,.4);
    }
    .sealed-bubble {
        background: rgba(255,255,255,.06);
        border: 1px solid rgba(255,255,255,.06);
        border-radius: 16px 16px 4px 16px;
        padding: 10px 12px;
        color: #eef0f3;
    }
    .sealed-msg.mine .sealed-bubble {
        background: linear-gradient(180deg, rgba(240,211,154,.22), rgba(212,168,86,.1));
        border-color: rgba(212,168,86,.28);
        border-radius: 16px 16px 16px 4px;
        color: #fff8e8;
    }
    .sealed-who { display: flex; justify-content: space-between; gap: 10px; margin-bottom: 4px; }
    .sealed-who strong { font-size: 12px; color: #d4a856; }
    .sealed-msg.mine .sealed-who strong { color: #f0d39a; }
    .sealed-who time { font-size: 11px; color: #8f99a6; white-space: nowrap; }
    .sealed-bubble p { margin: 0; font-size: 14px; line-height: 1.65; white-space: pre-wrap; }
    .sealed-img { display: block; max-width: min(260px, 68vw); max-height: 220px; border-radius: 12px; margin-top: 8px; }
    .sealed-file {
        display: inline-flex; align-items: center; gap: 8px; margin-top: 8px;
        color: #f0d39a; font-weight: 700; text-decoration: none; font-size: 13px;
    }
    .sealed-foot { margin-top: 16px; }
    .sealed-back {
        display: inline-flex; align-items: center; gap: 8px;
        background: #12161b; color: #f0d39a; text-decoration: none;
        font-weight: 800; border-radius: 12px; padding: 10px 16px;
    }
    .sealed-back:hover { color: #fff; }
    @media (max-width: 767.98px) {
        .sealed-page { padding: 0 0 24px; }
        .sealed-head { border-radius: 18px; padding: 16px 14px; }
        .sealed-head h1 { font-size: 1.15rem; }
        .sealed-well { border-radius: 18px; padding: 14px 10px 18px; }
        .sealed-msg { max-width: 96%; }
        .sealed-facts { font-size: 11px; }
    }
</style>
@endsection
