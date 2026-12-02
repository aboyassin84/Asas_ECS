@php
    $pwaLoggedIn = auth()->check();
    $pwaIcon = \App\Support\PwaUrl::staticUrl('pwa/notify-icon.png');
@endphp

<div id="pwaInstallDock" class="pwa-install-dock" hidden>
    <div class="pwa-install-dock__copy">
        <strong>ثبّت المنظومة على جهازك</strong>
        <span id="pwaDockHint">للوصول السريع والإشعارات مثل تطبيق مستقل</span>
    </div>
    <button type="button" id="pwaInstallDockBtn" class="pwa-install-dock__btn">تثبيت</button>
    <button type="button" id="pwaInstallDockLater" class="pwa-install-dock__later" aria-label="لاحقاً">لاحقاً</button>
</div>

<div id="pwaGate" class="pwa-gate" hidden>
    <div class="pwa-gate__card">
        <div class="pwa-gate__brand">
            <img src="{{ $pwaIcon }}" alt="{{ config('app.company_name') }}" width="72" height="72">
            <h2>تفعيل التطبيق إلزامي</h2>
            <p>أولاً ثبّت منظومة المراسلات على الجهاز. بعد نجاح التثبيت يظهر زر تشغيل الإشعارات للوثائق والغرف.</p>
        </div>

        <ol class="pwa-gate__steps">
            <li id="pwaStepInstall" class="pwa-step">
                <div class="pwa-step__head">
                    <span class="pwa-step__num">1</span>
                    <strong>تثبيت التطبيق على الجهاز</strong>
                    <span id="pwaInstallStatus" class="pwa-badge">مطلوب</span>
                </div>
                <p id="pwaInstallHint" class="pwa-step__hint"></p>
                <button type="button" id="pwaInstallBtn" class="pwa-btn pwa-btn--primary">تثبيت التطبيق</button>
            </li>
            <li id="pwaStepNotify" class="pwa-step" hidden>
                <div class="pwa-step__head">
                    <span class="pwa-step__num">2</span>
                    <strong>تشغيل الإشعارات</strong>
                    <span id="pwaNotifyStatus" class="pwa-badge">مطلوب</span>
                </div>
                <p id="pwaNotifyHint" class="pwa-step__hint"></p>
                <button type="button" id="pwaNotifyBtn" class="pwa-btn pwa-btn--primary">تشغيل الإشعارات</button>
            </li>
        </ol>
        <p id="pwaError" class="pwa-error" hidden></p>
    </div>
</div>

<style>
    .pwa-gate {
        position: fixed;
        inset: 0;
        z-index: 20000;
        background: rgba(12, 16, 22, 0.94);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: max(16px, env(safe-area-inset-top)) 16px max(16px, env(safe-area-inset-bottom));
        backdrop-filter: blur(10px);
    }
    .pwa-gate[hidden] { display: none !important; }
    .pwa-step[hidden] { display: none !important; }
    .pwa-gate__card {
        width: min(420px, 100%);
        background: #fff;
        color: #12161b;
        border-radius: 24px;
        padding: 24px 20px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35);
        font-family: Cairo, Tahoma, 'Segoe UI', sans-serif;
        border: 1px solid rgba(212, 168, 86, .35);
    }
    .pwa-gate__brand { text-align: center; margin-bottom: 18px; }
    .pwa-gate__brand img { border-radius: 16px; }
    .pwa-gate__brand h2 { font-size: 1.2rem; margin: 12px 0 8px; }
    .pwa-gate__brand p { margin: 0; color: #475569; font-size: 0.9rem; line-height: 1.6; }
    .pwa-gate__steps { list-style: none; margin: 0; padding: 0; display: grid; gap: 12px; }
    .pwa-step {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 14px;
        background: #f8fafc;
    }
    .pwa-step.is-done { border-color: #d4a856; background: #fffaf0; }
    .pwa-step__head { display: flex; align-items: center; gap: 8px; }
    .pwa-step__num {
        width: 24px; height: 24px; border-radius: 50%;
        background: #12161b; color: #d4a856; display: inline-flex;
        align-items: center; justify-content: center; font-size: 12px;
        flex-shrink: 0;
    }
    .pwa-step__head strong { flex: 1; font-size: 0.95rem; }
    .pwa-badge {
        font-size: 11px;
        background: #fee2e2;
        color: #b91c1c;
        border-radius: 999px;
        padding: 3px 8px;
    }
    .pwa-step.is-done .pwa-badge { background: #f0d39a; color: #5c4310; }
    .pwa-step__hint { margin: 10px 0; color: #64748b; font-size: 0.82rem; line-height: 1.55; }
    .pwa-btn {
        width: 100%;
        border: 0;
        border-radius: 12px;
        padding: 11px 14px;
        font-size: 0.95rem;
        cursor: pointer;
        font-weight: 700;
    }
    .pwa-btn--primary { background: #d4a856; color: #12161b; }
    .pwa-btn:disabled { opacity: 0.45; cursor: not-allowed; }
    .pwa-error { margin: 12px 0 0; color: #b91c1c; font-size: 0.82rem; line-height: 1.5; }
    .pwa-install-dock {
        position: fixed;
        z-index: 10940;
        left: 12px;
        right: 12px;
        bottom: max(12px, env(safe-area-inset-bottom, 0px));
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 12px;
        border-radius: 16px;
        background: #12161b;
        color: #f7e7c1;
        box-shadow: 0 16px 36px rgba(18,22,27,.4);
        border: 1px solid rgba(212,168,86,.4);
        font-family: Cairo, Tajawal, sans-serif;
    }
    .pwa-install-dock[hidden] { display: none !important; }
    .pwa-install-dock__copy { flex: 1; min-width: 0; }
    .pwa-install-dock__copy strong { display: block; font-size: 13px; }
    .pwa-install-dock__copy span { display: block; font-size: 11px; color: #8f99a6; }
    .pwa-install-dock__btn {
        border: 0;
        border-radius: 999px;
        padding: 9px 14px;
        font-weight: 800;
        background: linear-gradient(180deg, #f0d39a, #d4a856);
        color: #1a1407;
        white-space: nowrap;
    }
    .pwa-install-dock__later {
        border: 0;
        background: transparent;
        color: #c9b27a;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }
    body.pwa-dock-on { padding-bottom: 76px; }
</style>

<script>
    window.EcsPwa = {
        swUrl: @json(route('pwa.sw')),
        swScope: @json(\App\Support\PwaUrl::scopePath()),
        vapidPublicKey: @json(config('services.webpush.vapid_public_key')),
        subscribeUrl: @json(route('push.subscribe')),
        notificationStatusBase: @json(url('/push/notifications')),
        csrfToken: @json(csrf_token()),
        loggedIn: @json($pwaLoggedIn),
        startUrl: @json($pwaLoggedIn ? url('/') : url('/login')),
        relaxGate: @json(! app()->environment('production') || ! request()->secure()),
    };
</script>
<script src="{{ \App\Support\PwaUrl::staticUrl('js/pwa-gate.js') }}?v=3"></script>
