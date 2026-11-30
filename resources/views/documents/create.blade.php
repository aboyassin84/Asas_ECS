@extends('layouts.app')
@section('title', 'إنشاء وثيقة جديدة')
@section('content')
    <div class="container py-3">
        <div class="page-surface">
            <div class="page-hero">
                <h4>إنشاء جديد</h4>
                <small>اختر نوع الوثيقة أو افتح غرفة محادثة</small>
            </div>
            <div class="page-body" id="container">
                <h5 class="mb-3 fw-bold">المراسلات</h5>
                <div class="choice-grid mb-4">
                    <a href="{{ route('documents.memo.create') }}" class="choice-card">
                        <i class="fas fa-file-signature"></i> مذكرة داخلية
                    </a>
                    <a href="{{ route('chat.rooms.create') }}" class="choice-card">
                        <i class="fas fa-comments"></i> غرفة محادثة
                    </a>
                </div>

                @if(
                    auth()->user()->isAdmin()
                    || auth()->user()->can('المدير')
                    || (auth()->user()->profile && in_array(auth()->user()->profile->department, ['الموارد البشرية', 'الشؤون الادارية'], true))
                )
                <h5 class="mb-3 fw-bold">الموارد البشرية</h5>
                <div class="choice-grid">
                    <a href="{{ route('hr.hiring') }}" class="choice-card"><i class="fas fa-user-plus"></i> قرار تعيين</a>
                    <a href="{{ route('hr.end_of_service') }}" class="choice-card"><i class="fas fa-user-times"></i> إنهاء خدمة</a>
                    <a href="{{ route('hr.permission') }}" class="choice-card"><i class="fas fa-clock"></i> إذن انصراف</a>
                    <a href="{{ route('hr.return_to_work') }}" class="choice-card"><i class="fas fa-user-check"></i> رجوع للعمل</a>
                </div>
                @endif
            </div>
        </div>
    </div>
@endsection
