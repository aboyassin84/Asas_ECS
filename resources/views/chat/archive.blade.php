@extends('layouts.app')
@section('title', 'أرشيف المحادثات')

@section('content')
<div class="container py-3">
    <div class="page-surface vault-wrap">
        <div class="page-hero vault-hero">
            <div class="vault-seal" aria-hidden="true"><i class="fas fa-stamp"></i></div>
            <h1>أرشيف المحادثات</h1>
            <small>غرف أُغلقت وحُفظت — للمشاركين فقط، تُفتح للقراءة كمحضر رسمي</small>
        </div>
        <div class="page-body">
            <form method="GET" class="filter-bar vault-filter row g-3 align-items-end mb-4">
                <div class="col-md-3">
                    <label class="form-label fw-bold" for="date_from">من تاريخ</label>
                    <input type="date" name="date_from" id="date_from" class="form-control" value="{{ $dateFrom }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold" for="date_to">إلى تاريخ</label>
                    <input type="date" name="date_to" id="date_to" class="form-control" value="{{ $dateTo }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold" for="q">بحث داخل المحادثة</label>
                    <input type="text" name="q" id="q" class="form-control" value="{{ $q }}" placeholder="كلمة من الرسائل أو اسم الغرفة…">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn vault-btn-gold w-100">تصفية</button>
                </div>
            </form>

            <div class="vault-toolbar">
                <a href="{{ route('chat.rooms.index') }}" class="vault-link"><i class="fas fa-bolt"></i> الغرف المفتوحة</a>
                <a href="{{ route('chat.rooms.create') }}" class="vault-link dark"><i class="fas fa-plus"></i> غرفة جديدة</a>
            </div>

            @if($rooms->isEmpty())
                <div class="vault-empty">
                    <i class="fas fa-box-archive"></i>
                    <p>لا توجد محادثات ضمن هذا النطاق.</p>
                </div>
            @else
                <div class="vault-grid">
                    @foreach($rooms as $room)
                        @php
                            $creatorName = $room->creator->profile?->official_name ?? $room->creator->name;
                            $reason = $room->closed_reason === 'expired' ? 'انتهى الوقت' : 'أُغلقت يدوياً';
                        @endphp
                        <a class="vault-card" href="{{ route('chat.rooms.show', $room) }}">
                            <div class="vault-card__ribbon">{{ $reason }}</div>
                            <div class="vault-card__top">
                                <span class="vault-card__wax"><i class="fas fa-lock"></i></span>
                                <div>
                                    <h2>{{ $room->title }}</h2>
                                    @if($room->topic)
                                        <p>{{ $room->topic }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="vault-card__meta">
                                <span><i class="fas fa-user-pen"></i> {{ $creatorName }}</span>
                                <span><i class="fas fa-comments"></i> {{ $room->messages_count }} رسالة</span>
                                <span><i class="fas fa-clock"></i> {{ optional($room->closed_at)->format('Y/m/d H:i') }}</span>
                            </div>
                            <div class="vault-card__people">
                                @foreach($room->members->take(6) as $member)
                                    @php $name = $member->user->profile?->official_name ?? $member->user->name ?? '؟'; @endphp
                                    <span class="vault-avatar" title="{{ $name }}">{{ mb_substr($name, 0, 1) }}</span>
                                @endforeach
                                @if($room->members->count() > 6)
                                    <span class="vault-avatar more">+{{ $room->members->count() - 6 }}</span>
                                @endif
                                <em>{{ $room->members->count() }} مشاركون</em>
                            </div>
                            <span class="vault-card__open">فتح المحضر <i class="fas fa-chevron-left"></i></span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
<style>
    .vault-hero { position: relative; overflow: hidden; }
    .vault-seal {
        width: 54px; height: 54px; margin: 0 auto 10px; border-radius: 50%;
        display: grid; place-items: center;
        background: radial-gradient(circle at 35% 30%, #f0d39a, #b88a33);
        color: #12161b; font-size: 22px;
        box-shadow: 0 0 0 4px rgba(18,22,27,.35), 0 8px 18px rgba(0,0,0,.25);
    }
    .vault-btn-gold {
        background: linear-gradient(180deg, #f0d39a, #d4a856);
        color: #1a1407; font-weight: 800; border: 0; min-height: 42px; border-radius: 12px;
    }
    .vault-toolbar { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 22px; }
    .vault-link {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 8px 14px; border-radius: 999px; text-decoration: none; font-weight: 700; font-size: 13px;
        border: 1px solid rgba(18,22,27,.18); color: #12161b; background: #fff;
    }
    .vault-link.dark { background: #12161b; color: #f0d39a; border-color: #12161b; }
    .vault-empty { text-align: center; padding: 48px 16px; color: #6f7a88; }
    .vault-empty i { font-size: 36px; color: #d4a856; display: block; margin-bottom: 12px; }
    .vault-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 16px;
    }
    .vault-card {
        position: relative;
        display: flex; flex-direction: column; gap: 14px;
        padding: 20px 18px 16px;
        border-radius: 20px;
        text-decoration: none; color: inherit;
        background:
            radial-gradient(circle at 100% 0, rgba(212,168,86,.18), transparent 42%),
            linear-gradient(180deg, #1b2129, #12161b);
        color: #eef0f3;
        border: 1px solid rgba(212,168,86,.28);
        box-shadow: 0 16px 32px -22px rgba(18,22,27,.8);
        overflow: hidden;
        transition: transform .18s ease, box-shadow .18s ease;
    }
    .vault-card:hover { transform: translateY(-4px); box-shadow: 0 22px 40px -20px rgba(18,22,27,.9); color: #eef0f3; }
    .vault-card__ribbon {
        position: absolute; top: 14px; left: 14px;
        font-size: 11px; font-weight: 800; color: #1a1407;
        background: linear-gradient(180deg, #f0d39a, #d4a856);
        border-radius: 999px; padding: 3px 10px;
    }
    .vault-card__top { display: flex; gap: 12px; align-items: flex-start; padding-top: 8px; }
    .vault-card__wax {
        width: 42px; height: 42px; flex: none; border-radius: 12px;
        display: grid; place-items: center;
        background: rgba(212,168,86,.12); color: #f0d39a; border: 1px solid rgba(212,168,86,.3);
    }
    .vault-card h2 { margin: 0; font-size: 1.05rem; color: #fff; font-weight: 800; }
    .vault-card p { margin: 4px 0 0; color: #8f99a6; font-size: 13px; }
    .vault-card__meta {
        display: flex; flex-wrap: wrap; gap: 8px 12px;
        font-size: 12px; color: #c9b27a;
    }
    .vault-card__meta i { margin-left: 4px; opacity: .8; }
    .vault-card__people { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
    .vault-avatar {
        width: 28px; height: 28px; border-radius: 50%;
        display: inline-grid; place-items: center;
        background: #0e1218; color: #f0d39a; font-size: 12px; font-weight: 800;
        border: 1px solid rgba(212,168,86,.45);
    }
    .vault-avatar.more { font-size: 10px; color: #fff; }
    .vault-card__people em { font-style: normal; font-size: 12px; color: #8f99a6; margin-right: 4px; }
    .vault-card__open {
        margin-top: auto; align-self: flex-start;
        font-size: 13px; font-weight: 800; color: #f0d39a;
    }
    @media (max-width: 767.98px) {
        .vault-grid { grid-template-columns: 1fr; }
        .vault-card { padding: 18px 14px 14px; }
    }
</style>
@endsection
