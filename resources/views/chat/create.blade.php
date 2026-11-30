@extends('layouts.app')
@section('title', 'غرفة محادثة جديدة')

@section('content')
<div class="container py-3">
    <div class="page-surface" style="max-width:760px;margin:0 auto;">
        <div class="page-hero">
            <h1>غرفة محادثة جديدة</h1>
            <small>حدد المشاركين ومدة الغرفة — تُغلق وحدها وتُحفظ في الأرشيف</small>
        </div>
        <form class="page-body" method="POST" action="{{ route('chat.rooms.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-bold">اسم الغرفة</label>
                <input name="title" class="form-control" required maxlength="80" placeholder="مثال: تنسيق اجتماع الغد">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">الموضوع (اختياري)</label>
                <input name="topic" class="form-control" maxlength="160" placeholder="عن ماذا تتحدث هذه الغرفة؟">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">مدة الغرفة</label>
                <div class="d-flex flex-wrap gap-2">
                    @foreach([15 => 'ربع ساعة', 30 => 'نصف ساعة', 60 => 'ساعة', 120 => 'ساعتان'] as $mins => $label)
                        <label class="choice-card mb-0" style="flex:1;min-width:120px;cursor:pointer;">
                            <input type="radio" name="duration" value="{{ $mins }}" {{ $mins === 30 ? 'checked' : '' }}>
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-bold">المدعوون</label>
                <select name="members[]" id="members" multiple required>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">
                            {{ $user->profile?->official_name ?? $user->name }}
                            @if($user->profile?->department) — {{ $user->profile->department }} @endif
                        </option>
                    @endforeach
                </select>
                <small class="text-muted">سيصلهم تنبيه للانضمام.</small>
            </div>
            <button class="btn w-100" style="background:linear-gradient(180deg,#f0d39a,#b88a33);color:#1a1407;font-weight:800;padding:12px;">بدء المحادثة</button>
        </form>
    </div>
</div>
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        new TomSelect('#members', { plugins: ['remove_button'], persist: false, create: false, placeholder: 'اختر المشاركين...' });
    });
</script>
@endsection
