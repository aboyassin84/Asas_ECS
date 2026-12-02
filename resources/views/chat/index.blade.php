@extends('layouts.app')
@section('title', 'غرف المحادثة')

@section('content')
<div class="container py-3">
    <div class="page-surface orbit-wrap">
        <div class="page-hero orbit-hero">
            <div class="orbit-pulse" aria-hidden="true"><i class="fas fa-comments"></i></div>
            <h1>غرف المحادثة</h1>
            <small>غرف مؤقتة للنقاش — تُغلق بانتهاء الوقت وتُحفظ في الأرشيف</small>
        </div>
        <div class="page-body">
            <div class="orbit-toolbar">
                <a href="{{ route('chat.rooms.create') }}" class="orbit-btn gold"><i class="fas fa-plus"></i> غرفة جديدة</a>
                <a href="{{ route('chat.rooms.archive') }}" class="orbit-btn"><i class="fas fa-box-archive"></i> أرشيف المحادثات</a>
            </div>

            @if($live->isEmpty())
                <div class="orbit-empty">
                    <i class="fas fa-satellite"></i>
                    <p>لا توجد غرف مفتوحة لك الآن.</p>
                    <a href="{{ route('chat.rooms.create') }}" class="orbit-btn gold">ابدأ غرفة</a>
                </div>
            @else
                <div class="orbit-grid">
                    @foreach($live as $room)
                        @php
                            $mins = max(1, (int) ceil($room->remainingSeconds() / 60));
                            $urgent = $room->remainingSeconds() <= 180;
                            $creatorName = $room->creator->profile?->official_name ?? $room->creator->name;
                            $pct = $room->duration_minutes > 0
                                ? max(4, min(100, (int) round(($room->remainingSeconds() / ($room->duration_minutes * 60)) * 100)))
                                : 100;
                        @endphp
                        <a class="orbit-card {{ $urgent ? 'urgent' : '' }}" href="{{ route('chat.rooms.show', $room) }}">
                            <div class="orbit-card__time {{ $urgent ? 'is-urgent' : '' }}">
                                <span class="orbit-ring" style="--pct: {{ $pct }}"></span>
                                <strong>{{ $mins }}</strong>
                                <small>دقيقة</small>
                            </div>
                            <div class="orbit-card__body">
                                <h2>{{ $room->title }}</h2>
                                @if($room->topic)
                                    <p>{{ $room->topic }}</p>
                                @endif
                                <div class="orbit-card__meta">
                                    <span><i class="fas fa-user-pen"></i> {{ $creatorName }}</span>
                                    <span><i class="fas fa-users"></i> {{ $room->members->count() }} مشاركون</span>
                                </div>
                                <div class="orbit-card__people">
                                    @foreach($room->members->take(6) as $member)
                                        @php $name = $member->user->profile?->official_name ?? $member->user->name ?? '؟'; @endphp
                                        <span class="orbit-ava" title="{{ $name }}">{{ mb_substr($name, 0, 1) }}</span>
                                    @endforeach
                                    @if($room->members->count() > 6)
                                        <span class="orbit-ava more">+{{ $room->members->count() - 6 }}</span>
                                    @endif
                                </div>
                            </div>
                            <span class="orbit-card__enter">دخول الغرفة <i class="fas fa-chevron-left"></i></span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
<style>
    .orbit-hero { position: relative; overflow: hidden; }
    .orbit-pulse {
        width: 56px; height: 56px; margin: 0 auto 10px; border-radius: 50%;
        display: grid; place-items: center;
        background: radial-gradient(circle at 35% 30%, #f0d39a, #b88a33);
        color: #12161b; font-size: 22px;
        box-shadow: 0 0 0 6px rgba(212,168,86,.18), 0 8px 18px rgba(0,0,0,.25);
        animation: orbitGlow 2.4s ease-in-out infinite;
    }
    @keyframes orbitGlow {
        0%, 100% { box-shadow: 0 0 0 6px rgba(212,168,86,.16), 0 8px 18px rgba(0,0,0,.25); }
        50% { box-shadow: 0 0 0 10px rgba(212,168,86,.28), 0 8px 18px rgba(0,0,0,.25); }
    }
    .orbit-toolbar { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 22px; }
    .orbit-btn {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 9px 16px; border-radius: 999px; text-decoration: none; font-weight: 800; font-size: 13px;
        border: 1px solid rgba(18,22,27,.18); color: #12161b; background: #fff;
    }
    .orbit-btn.gold {
        background: linear-gradient(180deg, #f0d39a, #d4a856);
        color: #1a1407; border-color: transparent;
    }
    .orbit-empty { text-align: center; padding: 48px 16px; color: #6f7a88; display: grid; gap: 12px; place-items: center; }
    .orbit-empty i { font-size: 36px; color: #d4a856; }
    .orbit-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 16px;
    }
    .orbit-card {
        display: grid;
        grid-template-columns: auto 1fr;
        grid-template-rows: auto auto;
        gap: 12px 14px;
        padding: 18px 16px 14px;
        border-radius: 20px;
        text-decoration: none;
        color: #eef0f3;
        background:
            radial-gradient(circle at 0 0, rgba(212,168,86,.2), transparent 40%),
            linear-gradient(165deg, #1b2129, #12161b 70%);
        border: 1px solid rgba(212,168,86,.3);
        box-shadow: 0 16px 32px -22px rgba(18,22,27,.8);
        transition: transform .18s ease, box-shadow .18s ease;
    }
    .orbit-card:hover { transform: translateY(-4px); color: #eef0f3; box-shadow: 0 22px 40px -18px rgba(18,22,27,.9); }
    .orbit-card.urgent { border-color: rgba(255,122,112,.55); }
    .orbit-card__time {
        grid-row: 1 / 3;
        width: 72px; height: 72px; align-self: center;
        border-radius: 50%;
        display: grid; place-items: center;
        position: relative;
        background: #0e1218;
        color: #f0d39a;
    }
    .orbit-card__time strong { font-size: 1.25rem; line-height: 1; z-index: 1; }
    .orbit-card__time small { position: absolute; bottom: 12px; font-size: 10px; color: #8f99a6; z-index: 1; }
    .orbit-ring {
        position: absolute; inset: 0; border-radius: 50%;
        background: conic-gradient(#d4a856 calc(var(--pct) * 1%), rgba(255,255,255,.08) 0);
        -webkit-mask: radial-gradient(farthest-side, transparent 62%, #000 64%);
        mask: radial-gradient(farthest-side, transparent 62%, #000 64%);
    }
    .orbit-card__time.is-urgent { color: #ffb4ae; }
    .orbit-card__time.is-urgent .orbit-ring { background: conic-gradient(#ff7a70 calc(var(--pct) * 1%), rgba(255,255,255,.08) 0); }
    .orbit-card__body h2 { margin: 0; font-size: 1.08rem; color: #fff; font-weight: 800; }
    .orbit-card__body p { margin: 4px 0 8px; color: #8f99a6; font-size: 13px; }
    .orbit-card__meta { display: flex; flex-wrap: wrap; gap: 8px 12px; font-size: 12px; color: #c9b27a; }
    .orbit-card__meta i { margin-left: 4px; }
    .orbit-card__people { display: flex; gap: 6px; flex-wrap: wrap; margin-top: 10px; }
    .orbit-ava {
        width: 28px; height: 28px; border-radius: 50%;
        display: inline-grid; place-items: center;
        background: #0e1218; color: #f0d39a; font-size: 12px; font-weight: 800;
        border: 1px solid rgba(212,168,86,.45);
    }
    .orbit-ava.more { font-size: 10px; color: #fff; }
    .orbit-card__enter {
        grid-column: 1 / -1;
        font-size: 13px; font-weight: 800; color: #f0d39a;
    }
    @media (max-width: 767.98px) {
        .orbit-grid { grid-template-columns: 1fr; }
        .orbit-card { grid-template-columns: 64px 1fr; padding: 16px 14px 12px; }
        .orbit-card__time { width: 64px; height: 64px; }
        .orbit-card__time strong { font-size: 1.1rem; }
    }
</style>
@endsection
