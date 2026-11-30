@extends('layouts.app')
@section('title', 'عرض الوثيقة: ' . $document->document_number)

@section('content')
    <div class="container" id="container">
        <div class="col-lg-10 mx-auto">
            
            <!-- تنبيه أن هذه الصفحة للإطلاع فقط -->
            <div class="alert alert-warning d-print-none">
                <i class="fas fa-info-circle"></i>
                <strong>ملاحظة:</strong> هذه الصفحة للعرض والإطلاع فقط - غير مسموح بالرد على الوثائق من هنا
            </div>

            <!-- باقي كود عرض الوثيقة (مشابه لـ show_default.blade.php) -->
            <!-- لكن بدون قسم الردود أو نموذج الرد -->
            
            @include('partials.document_header')
            @include('partials.document_preview')
            @include('partials.attachments')
            @include('partials.replies_view_only') {{-- لعرض الردود بدون إمكانية الرد --}}

            <!-- أزرار التحكم -->
            <div class="text-center mb-4 d-print-none">
                <a href="{{ route('admin.documents.overview') }}" class="btn btn-secondary px-4">◀ العودة للوحة التحكم</a>
                <button onclick="window.print()" class="btn btn-success px-4">
                    <i class="fas fa-print"></i> 🖨 طباعة
                </button>
            </div>
        </div>
    </div>
@endsection