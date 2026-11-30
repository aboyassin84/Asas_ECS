@extends('layouts.app')

@section('title', 'المظهر والصوت')

@section('content')
<div class="container-fluid">
    <div class="app-page p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="mb-1 fw-bold">المظهر والصوت</h3>
                <p class="text-muted mb-0">إعدادات عامة للمنظومة على هذا الجهاز: لون الواجهة وصوت كل التنبيهات (وثائق، محادثة، تذكيرات).</p>
            </div>
        </div>

        <h5 class="mb-3">اللون العام</h5>
        <div class="row g-3 mb-5" id="themeGrid">
            @foreach($themes as $key => $theme)
                <div class="col-6 col-md-4 col-lg">
                    <button type="button" class="theme-swatch w-100" data-theme="{{ $key }}">
                        <span class="theme-preview" style="background: linear-gradient(135deg, {{ $theme['navy'] }} 55%, {{ $theme['accent'] }} 55%);"></span>
                        <strong>{{ $theme['name'] }}</strong>
                    </button>
                </div>
            @endforeach
        </div>

        <h5 class="mb-3">صوت التنبيه العام</h5>
        <div class="row g-3" id="soundGrid">
            @foreach($sounds as $key => $label)
                <div class="col-md-6 col-lg">
                    <button type="button" class="sound-choice w-100" data-sound="{{ $key }}">
                        <span>
                            <i class="fas fa-volume-up me-2"></i>{{ $label }}
                        </span>
                        <small>تجربة واختيار</small>
                    </button>
                </div>
            @endforeach
        </div>
    </div>
</div>

<style>
.theme-swatch, .sound-choice {
    border: 2px solid #e6e1d6;
    background: #fff;
    border-radius: 14px;
    padding: 14px;
    text-align: right;
    transition: border-color .15s, transform .15s;
}
.theme-swatch.is-active, .sound-choice.is-active {
    border-color: var(--asas-gold);
    box-shadow: 0 0 0 3px color-mix(in srgb, var(--asas-gold) 28%, transparent);
}
.theme-preview {
    display: block;
    height: 64px;
    border-radius: 10px;
    margin-bottom: 10px;
}
.sound-choice {
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-height: 84px;
}
.sound-choice small { color: #6f7a88; }
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const prefs = window.asasPrefs;
    if (!prefs) return;

    function mark(selector, attr, value) {
        document.querySelectorAll(selector).forEach(function (el) {
            el.classList.toggle('is-active', el.getAttribute(attr) === value);
        });
    }

    mark('.theme-swatch', 'data-theme', prefs.theme());
    mark('.sound-choice', 'data-sound', prefs.sound());

    document.querySelectorAll('.theme-swatch').forEach(function (btn) {
        btn.addEventListener('click', function () {
            prefs.applyTheme(this.getAttribute('data-theme'));
            mark('.theme-swatch', 'data-theme', prefs.theme());
        });
    });
    document.querySelectorAll('.sound-choice').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const key = this.getAttribute('data-sound');
            prefs.setSound(key);
            prefs.playSound(key);
            mark('.sound-choice', 'data-sound', key);
        });
    });
});
</script>
@endsection
