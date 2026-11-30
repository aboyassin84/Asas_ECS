@extends('layouts.app')
@section('title', 'مذكرة داخلية جديدة')

@section('content')
<div class="memo-studio" id="container">
    <div class="memo-sheet">
        <header class="memo-sheet-head">
            <div class="memo-seal">
                <img src="{{ asset('img/asas-logo.jpg') }}" alt="{{ config('app.company_name') }}">
            </div>
            <div class="memo-head-copy">
                <p class="memo-kicker">وثيقة رسمية داخلية</p>
                <h1>مذكرة داخلية</h1>
                <p class="memo-company">{{ config('app.company_name') }}</p>
            </div>
            <div class="memo-serial-plate">
                <span>الرقم الإشاري</span>
                <strong>يُولَّد عند الإرسال</strong>
                <em>{{ now()->translatedFormat('Y/m/d') }}</em>
            </div>
        </header>

        <form action="{{ route('documents.memo.store') }}" method="POST" enctype="multipart/form-data" class="memo-form">
            @csrf

            <label class="memo-field">
                <span>الموضوع <i>*</i></span>
                <input type="text" name="title" value="{{ old('title') }}" required maxlength="200" placeholder="عنوان المذكرة…">
            </label>

            <label class="memo-field">
                <span>نص المذكرة <i>*</i></span>
                <textarea name="content" rows="9" required placeholder="تحية طيبة وبعد،&#10;&#10;">{{ old('content') }}</textarea>
            </label>

            <div class="memo-grid">
                <div class="memo-panel">
                    <div class="memo-panel-title">
                        <span>إلى <i>*</i></span>
                        <button type="button" id="selectAllBtn" class="memo-mini">اختيار الكل</button>
                    </div>
                    <select name="recipients[]" id="recipients" multiple required>
                        @foreach ($users->sortBy(fn($user) => $user->profile?->official_name ?? $user->name) as $user)
                            <option value="{{ $user->id }}" @selected(collect(old('recipients', []))->contains($user->id))>
                                {{ $user->profile?->official_name ?? $user->name }}
                                @if ($user->profile?->department) — {{ $user->profile->department }} @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="memo-panel">
                    <label class="memo-switch">
                        <input class="form-check-input" type="checkbox" id="enableCC" name="enable_cc">
                        نسخة للإطلاع (CC)
                    </label>
                    <div id="ccSection" class="cc-block" hidden>
                        <div class="memo-panel-title">
                            <span>مستلمو النسخة</span>
                            <button type="button" id="selectAllCCBtn" class="memo-mini">اختيار الكل</button>
                        </div>
                        <select name="cc_recipients[]" id="ccRecipients" multiple>
                            @foreach ($users->sortBy(fn($user) => $user->profile?->official_name ?? $user->name) as $user)
                                <option value="{{ $user->id }}">
                                    {{ $user->profile?->official_name ?? $user->name }}
                                    @if ($user->profile?->department) — {{ $user->profile->department }} @endif
                                </option>
                            @endforeach
                        </select>
                        <small>يمكنهم الاطلاع دون الرد.</small>
                    </div>
                </div>
            </div>

            <div class="memo-drop">
                <label>
                    <i class="fas fa-paperclip"></i>
                    مرفقات آمنة (اختياري — حتى 8 ملفات، 10 ميجا لكل ملف)
                    <input type="file" name="attachments[]" multiple
                           accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx">
                </label>
                <p>PDF • صور JPEG/PNG • Word • Excel — يُرفض أي ملف تنفيذي أو HTML/JS/SVG</p>
            </div>

            <footer class="memo-actions">
                <button type="submit" class="memo-send"><i class="fas fa-paper-plane"></i> إرسال المذكرة</button>
                <button type="reset" class="memo-reset">إعادة تعيين</button>
            </footer>
        </form>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<style>
    .memo-studio { max-width: 920px; margin: 0 auto; padding: 8px 4px 24px; }
    .memo-sheet {
        background:
            linear-gradient(180deg, rgba(212,168,86,.12), transparent 90px),
            repeating-linear-gradient(0deg, transparent, transparent 31px, rgba(18,22,27,.035) 32px),
            #fbf7ee;
        border: 1px solid rgba(212, 168, 86, .45);
        border-radius: 20px;
        box-shadow: 0 24px 50px -28px rgba(18, 22, 27, .7);
        overflow: hidden;
    }
    .memo-sheet-head {
        display: grid;
        grid-template-columns: auto 1fr auto;
        gap: 16px;
        align-items: center;
        padding: 22px 24px;
        background: linear-gradient(135deg, #12161b, #1b2129);
        color: #f0d39a;
    }
    .memo-seal {
        width: 86px; height: 86px; background: #fff; border-radius: 16px;
        border: 2px solid #d4a856; display: grid; place-items: center; padding: 6px;
    }
    .memo-seal img { max-width: 100%; max-height: 100%; object-fit: contain; }
    .memo-kicker { margin: 0; letter-spacing: .28em; font-size: 11px; color: #8f99a6; text-transform: uppercase; }
    .memo-head-copy h1 { margin: 4px 0; font-size: 28px; font-weight: 800; color: #fff; }
    .memo-company { margin: 0; color: #d4a856; font-weight: 700; }
    .memo-serial-plate {
        min-width: 170px; text-align: center; padding: 10px 14px; border-radius: 12px;
        border: 1px solid rgba(212,168,86,.35); background: rgba(255,255,255,.06);
    }
    .memo-serial-plate span { display: block; font-size: 11px; color: #8f99a6; }
    .memo-serial-plate strong { display: block; font-size: 13px; color: #f0d39a; margin: 4px 0; }
    .memo-serial-plate em { font-style: normal; font-size: 12px; color: #d3d9e0; }
    .memo-form { padding: 22px 24px 28px; }
    .memo-field { display: block; margin-bottom: 16px; }
    .memo-field span, .memo-panel-title span { font-weight: 800; color: #1c232c; }
    .memo-field i, .memo-panel-title i { color: #b88a33; font-style: normal; }
    .memo-field input, .memo-field textarea {
        width: 100%; margin-top: 8px; border: 1px solid rgba(18,22,27,.12);
        border-radius: 12px; padding: 12px 14px; background: #fffdf8;
        font-family: inherit;
    }
    .memo-field textarea { min-height: 180px; line-height: 1.9; }
    .memo-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
    .memo-panel {
        background: #fff; border: 1px solid rgba(212,168,86,.25); border-radius: 14px; padding: 14px;
    }
    .memo-panel-title { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; gap: 8px; }
    .memo-mini {
        border: 1px solid #d4a856; background: transparent; color: #b88a33;
        border-radius: 999px; font-size: 12px; padding: 4px 10px; font-weight: 700;
    }
    .memo-switch { display: flex; align-items: center; gap: 8px; font-weight: 800; margin-bottom: 10px; }
    .cc-block small { display: block; margin-top: 8px; color: #6f7a88; }
    .memo-drop {
        border: 1.5px dashed #d4a856; border-radius: 14px; padding: 16px; background: rgba(212,168,86,.08); margin-bottom: 18px;
    }
    .memo-drop label { display: block; font-weight: 800; cursor: pointer; }
    .memo-drop input { display: block; margin-top: 10px; width: 100%; }
    .memo-drop p { margin: 8px 0 0; color: #6f7a88; font-size: 13px; }
    .memo-actions { display: flex; flex-wrap: wrap; gap: 10px; justify-content: space-between; }
    .memo-send {
        border: 0; border-radius: 12px; padding: 12px 28px; font-weight: 800;
        background: linear-gradient(180deg, #f0d39a, #d4a856 50%, #b88a33); color: #1a1407;
    }
    .memo-reset { border: 1px solid #c9c3b6; background: #fff; border-radius: 12px; padding: 12px 20px; }
    .ts-wrapper .ts-control { min-height: 48px !important; border-radius: 10px !important; background: #fffdf8 !important; }

    @media (max-width: 767.98px) {
        .memo-sheet-head, .memo-grid { grid-template-columns: 1fr; }
        .memo-serial-plate { justify-self: stretch; }
        .memo-head-copy h1 { font-size: 22px; }
        .memo-form { padding: 16px 14px 22px; }
        .memo-actions { flex-direction: column; }
        .memo-send, .memo-reset { width: 100%; }
    }
</style>
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const recipientsSelect = new TomSelect("#recipients", {
            plugins: ['remove_button'], persist: false, create: false, selectOnTab: true, placeholder: "اختر مستلمين..."
        });
        const ccSelect = new TomSelect("#ccRecipients", {
            plugins: ['remove_button'], persist: false, create: false, selectOnTab: true, placeholder: "اختر مستلمي النسخة..."
        });

        let allSelected = false;
        document.getElementById("selectAllBtn").addEventListener("click", function () {
            if (!allSelected) {
                recipientsSelect.setValue(Object.keys(recipientsSelect.options), true);
                this.textContent = 'إلغاء الكل';
                allSelected = true;
            } else {
                recipientsSelect.clear();
                this.textContent = 'اختيار الكل';
                allSelected = false;
            }
        });

        let allCCSelected = false;
        const enableCC = document.getElementById('enableCC');
        const ccSection = document.getElementById('ccSection');
        const selectAllCCBtn = document.getElementById('selectAllCCBtn');

        selectAllCCBtn.addEventListener("click", function () {
            if (!allCCSelected) {
                ccSelect.setValue(Object.keys(ccSelect.options), true);
                this.textContent = 'إلغاء الكل';
                allCCSelected = true;
            } else {
                ccSelect.clear();
                this.textContent = 'اختيار الكل';
                allCCSelected = false;
            }
        });

        enableCC.addEventListener('change', function () {
            ccSection.hidden = !this.checked;
            if (!this.checked) ccSelect.clear();
        });
    });
</script>
@endsection
