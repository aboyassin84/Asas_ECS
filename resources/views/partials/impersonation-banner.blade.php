@if(!empty($impersonating))
<div class="impersonation-banner" role="status">
    <div class="impersonation-banner__text">
        <i class="fas fa-eye"></i>
        <span>
            <span class="impersonation-banner__title">وضع العرض فقط</span>
            <span class="impersonation-banner__detail">تشاهد حساب <strong>{{ auth()->user()->name ?? 'مستخدم' }}</strong></span>
            @if(!empty($impersonatorName))
                <span class="impersonation-banner__actor">حسابك: {{ $impersonatorName }}</span>
            @endif
        </span>
    </div>
    <form method="POST" action="{{ route('impersonation.stop') }}" data-impersonation-exit="1">
        @csrf
        <button type="submit" class="impersonation-banner__exit">
            <i class="fas fa-right-left"></i>
            إنهاء التقمص
        </button>
    </form>
</div>
<style>
.impersonation-banner {
    position: fixed;
    left: 0;
    right: 0;
    bottom: 0;
    top: auto;
    z-index: 20050;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    padding: 10px 18px;
    padding-bottom: max(10px, env(safe-area-inset-bottom, 0px));
    background: linear-gradient(90deg, #7c2d12, #b45309 55%, #92400e);
    color: #fff;
    box-shadow: 0 -8px 24px rgba(124, 45, 18, .35);
    font-family: Cairo, sans-serif;
}
body.is-impersonating {
    padding-bottom: 72px;
}
.impersonation-banner__text {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 700;
    font-size: .92rem;
}
.impersonation-banner__actor {
    display: inline-block;
    margin-right: 8px;
    padding: 2px 8px;
    border-radius: 999px;
    background: rgba(255,255,255,.16);
    font-size: .78rem;
    font-weight: 600;
}
.impersonation-banner__exit {
    border: 0;
    border-radius: 999px;
    background: #fff;
    color: #7c2d12;
    font-weight: 800;
    padding: 7px 14px;
    font-size: .85rem;
}
.impersonation-banner__title { display: inline; }
.impersonation-banner__detail { display: inline; }
@media (max-width: 991.98px) {
    .impersonation-banner {
        flex-direction: column;
        align-items: stretch;
        text-align: center;
        gap: 8px;
        padding: 8px 12px calc(8px + env(safe-area-inset-bottom, 0px));
    }
    .impersonation-banner__text {
        flex-direction: column;
        gap: 4px;
        font-size: .78rem;
        line-height: 1.4;
        font-weight: 600;
    }
    .impersonation-banner__title {
        display: block;
        font-weight: 800;
        font-size: .85rem;
    }
    .impersonation-banner__detail { display: block; }
    .impersonation-banner__actor {
        display: block;
        margin: 4px auto 0;
        width: fit-content;
    }
    .impersonation-banner form { width: 100%; }
    .impersonation-banner__exit {
        width: 100%;
        padding: 10px 14px;
    }
    body.is-impersonating { padding-bottom: 128px; }
}
@media print {
    .impersonation-banner { display: none !important; }
}
</style>
<script>
window.ECS_IMPERSONATING = true;
function ecsImpersonationWarn() {
    if (window.toastr) {
        toastr.warning('وضع التقمص للعرض فقط. لا يمكن الحفظ أو التعديل.');
    } else {
        alert('وضع التقمص للعرض فقط. لا يمكن الحفظ أو التعديل.');
    }
}
document.addEventListener('submit', function (e) {
    if (e.target && e.target.getAttribute('data-impersonation-exit') === '1') {
        return;
    }
    var method = ((e.target.getAttribute('method') || 'GET')).toUpperCase();
    if (method === 'GET') {
        return;
    }
    e.preventDefault();
    e.stopPropagation();
    ecsImpersonationWarn();
}, true);
document.addEventListener('click', function (e) {
    var btn = e.target.closest && e.target.closest('button[type="submit"], input[type="submit"]');
    if (!btn) return;
    if (btn.closest('[data-impersonation-exit="1"]')) return;
    var form = btn.closest('form');
    if (!form || ((form.getAttribute('method') || 'GET').toUpperCase() === 'GET')) return;
    e.preventDefault();
    e.stopPropagation();
    ecsImpersonationWarn();
}, true);
(function () {
    var origFetch = window.fetch;
    if (!origFetch) return;
    window.fetch = function (input, init) {
        init = init || {};
        var method = (init.method || 'GET').toUpperCase();
        if (['POST', 'PUT', 'PATCH', 'DELETE'].indexOf(method) !== -1) {
            var url = typeof input === 'string' ? input : (input && input.url) || '';
            if (url.indexOf('/impersonation/stop') === -1) {
                if (window.toastr) {
                    toastr.warning('وضع التقمص للعرض فقط. لا يمكن تنفيذ هذا الإجراء.');
                }
                return Promise.resolve(new Response(JSON.stringify({ message: 'view only' }), { status: 403 }));
            }
        }
        return origFetch.apply(this, arguments);
    };
})();
</script>
@endif
