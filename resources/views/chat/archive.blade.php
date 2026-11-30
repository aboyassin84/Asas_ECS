@extends('layouts.app')
@section('title', 'أرشيف المحادثات')

@section('content')
<div class="container py-3">
    <div class="page-surface">
        <div class="page-hero">
            <h1>أرشيف المحادثات</h1>
            <small>الغرف المغلقة التي شاركت فيها — للمشاركين فقط</small>
        </div>
        <div class="page-body">
            <form method="GET" class="filter-bar row g-3 align-items-end mb-4">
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
                    <button type="submit" class="btn w-100" style="background:linear-gradient(180deg,#f0d39a,#d4a856);color:#1a1407;font-weight:800;border:0;">تصفية</button>
                </div>
            </form>

            <div class="d-flex flex-wrap gap-2 mb-3">
                <a href="{{ route('chat.rooms.index') }}" class="btn btn-outline-dark btn-sm">الغرف المفتوحة</a>
                <a href="{{ route('chat.rooms.create') }}" class="btn btn-sm" style="background:#12161b;color:#f0d39a;">غرفة جديدة</a>
            </div>

            @if($rooms->isEmpty())
                <p class="text-center text-muted py-5">لا توجد محادثات ضمن هذا النطاق.</p>
            @else
                <div class="table-responsive">
                    <table class="table asas-table align-middle">
                        <thead>
                            <tr>
                                <th>الغرفة</th>
                                <th>أنشأها</th>
                                <th>المشاركون</th>
                                <th>تاريخ الإغلاق</th>
                                <th>الرسائل</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rooms as $room)
                                <tr>
                                    <td>
                                        <strong>{{ $room->title }}</strong>
                                        @if($room->topic)
                                            <div class="text-muted small">{{ $room->topic }}</div>
                                        @endif
                                    </td>
                                    <td>{{ $room->creator->profile?->official_name ?? $room->creator->name }}</td>
                                    <td>{{ $room->members->count() }}</td>
                                    <td>{{ optional($room->closed_at)->format('Y/m/d H:i') }}</td>
                                    <td>{{ $room->messages_count }}</td>
                                    <td>
                                        <a href="{{ route('chat.rooms.show', $room) }}" class="btn btn-sm" style="background:#12161b;color:#f0d39a;">عرض</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
