<div id="ecsSplash">
    <div class="ecs-logo-stage">
        <span class="ecs-glow"></span>
        <span class="ecs-orbit"></span>
        <span class="ecs-orbit ecs-orbit-2"></span>
        <span class="ecs-seal"></span>
        <img src="{{ \App\Support\PwaUrl::staticUrl('pwa/notify-icon.png') }}" alt="{{ config('app.company_name') }}" width="108" height="108">
    </div>
    <div class="ecs-splash-name">{{ config('app.company_name') }}</div>
    <div class="ecs-splash-line"></div>
</div>
<script>
(function () {
    var el = document.getElementById('ecsSplash');
    if (!el || !document.documentElement.classList.contains('ecs-splash-on')) {
        if (el) el.remove();
        return;
    }
    try { sessionStorage.setItem('ecsSplashShown', '1'); } catch (e) {}
    setTimeout(function () {
        el.classList.add('is-hide');
        document.documentElement.classList.remove('ecs-splash-on');
        setTimeout(function () { el.remove(); }, 500);
    }, 2600);
})();
</script>
