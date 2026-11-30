@extends('layouts.app')
@section('title', 'غرف المحادثة')

@section('content')
<div class="container py-3">
    <div class="page-surface">
        <div class="page-hero">
            <h1>غرف المحادثة</h1>
            <small>غرف مؤقتة للنقاش — تُغلق بانتهاء الوقت وتُحفظ في الأرشيف</small>
        </div>
        <div class="page-body">
            <div class="d-flex flex-wrap gap-2 justify-content-between mb-4">
                <a href="{{ route('chat.rooms.create') }}" class="btn" style="background:linear-gradient(180deg,#f0d39a,#d4a856);color:#1a1407;font-weight:800;border:0;">
                    غرفة جديدة
                </a>
                <a href="{{ route('chat.rooms.archive') }}" class="btn btn-outline-dark">أرشيف المحادثات</a>
            </div>

            @if($live->isEmpty())
                <p class="text-center text-muted py-5">لا توجد غرف مفتوحة لك الآن.</p>
            @else
                <div class="choice-grid">
                    @foreach($live as $room)
                        <a class="choice-card" href="{{ route('chat.rooms.show', $room) }}">
                            <i class="fas fa-comments"></i>
                            <strong>{{ $room->title }}</strong>
                            <span class="fw-normal">أنشأها: {{ $room->creator->profile?->official_name ?? $room->creator->name }}</span>
                            <span class="text-muted fw-normal">{{ $room->members->count() }} مشاركون</span>
                            <span class="fw-normal" style="color:#b88a33">تغلق خلال {{ max(1, (int) ceil($room->remainingSeconds()/60)) }} د</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
