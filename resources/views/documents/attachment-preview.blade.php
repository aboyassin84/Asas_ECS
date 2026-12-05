@extends('layouts.app')
@section('title', 'عرض المرفق: '.$attachment->original_name)

@section('content')
<div class="preview-shell">
    <div class="preview-bar">
        <div class="preview-name">
            <i class="fas fa-paperclip"></i>
            <span>{{ $attachment->original_name }}</span>
        </div>
        <div class="preview-actions">
            <a class="btn btn-sm btn-outline-light" href="{{ url()->previous() }}">رجوع</a>
            <a class="btn btn-sm btn-warning" href="{{ route('attachment.download', $attachment) }}">تحميل</a>
        </div>
    </div>

    <div class="preview-stage">
        @if ($kind === 'image')
            <img src="{{ $signedUrl }}" alt="{{ $attachment->original_name }}">
        @elseif ($kind === 'pdf')
            <iframe src="{{ $signedUrl }}" title="معاينة PDF"></iframe>
        @elseif ($kind === 'office')
            <iframe src="https://view.officeapps.live.com/op/embed.aspx?src={{ urlencode($signedUrl) }}" title="معاينة المستند"></iframe>
        @else
            <div class="preview-empty">
                <p>لا يمكن عرض هذا النوع داخل المتصفح.</p>
                <a class="btn btn-primary" href="{{ route('attachment.download', $attachment) }}">تحميل الملف</a>
            </div>
        @endif
    </div>
</div>

<style>
    .preview-shell {
        background: #12161b;
        border-radius: 16px;
        overflow: hidden;
        min-height: calc(100dvh - 140px);
        display: flex;
        flex-direction: column;
    }
    .preview-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        background: #1b2129;
        color: #f0d39a;
        flex-wrap: wrap;
    }
    .preview-name {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 700;
        min-width: 0;
    }
    .preview-name span {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        max-width: 70vw;
    }
    .preview-stage {
        flex: 1;
        min-height: 70vh;
        background: #0e1218;
        display: flex;
        align-items: stretch;
        justify-content: center;
    }
    .preview-stage iframe,
    .preview-stage img {
        width: 100%;
        height: 100%;
        min-height: 70vh;
        border: 0;
        object-fit: contain;
        background: #fff;
    }
    .preview-empty {
        margin: auto;
        text-align: center;
        color: #d9d0bc;
        padding: 40px 16px;
    }
</style>
@endsection
