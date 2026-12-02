@php
    $pwaIcon = \App\Support\PwaUrl::staticUrl('pwa/notify-icon.png');
    $pwaBadge = \App\Support\PwaUrl::staticUrl('pwa/notify-badge.png');
    $pwaFavicon = \App\Support\PwaUrl::staticUrl('pwa/favicon-32.png');
@endphp
<script>
(function () {
    try {
        var standalone = window.matchMedia('(display-mode: standalone)').matches
            || window.matchMedia('(display-mode: fullscreen)').matches
            || window.navigator.standalone === true;
        if (standalone && sessionStorage.getItem('ecsSplashShown') !== '1') {
            document.documentElement.classList.add('ecs-splash-on');
        }
    } catch (e) {}
})();
</script>
<style>
    html.ecs-splash-on, html.ecs-splash-on body { background: #12161b !important; }
    #ecsSplash {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 40000;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 18px;
        background: #12161b;
        transition: opacity .45s ease, visibility .45s ease;
    }
    html.ecs-splash-on #ecsSplash { display: flex; }
    #ecsSplash.is-hide { opacity: 0; visibility: hidden; pointer-events: none; }
    .ecs-logo-stage {
        width: 168px; height: 168px;
        position: relative;
        display: grid;
        place-items: center;
    }
    .ecs-glow {
        position: absolute;
        width: 240px; height: 240px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(212, 168, 86, .28) 0%, rgba(212, 168, 86, .08) 42%, transparent 70%);
        animation: ecsGlow 3.6s ease-in-out infinite;
    }
    .ecs-orbit, .ecs-seal {
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
    }
    .ecs-orbit {
        inset: -6px;
        border: 1.5px solid transparent;
        border-top-color: #f0d39a;
        border-right-color: rgba(212, 168, 86, .55);
        animation: ecsOrbit 2.8s linear infinite;
        filter: drop-shadow(0 0 6px rgba(212, 168, 86, .55));
    }
    .ecs-orbit-2 {
        inset: -18px;
        border-width: 1px;
        border-top-color: transparent;
        border-right-color: transparent;
        border-bottom-color: rgba(240, 211, 154, .85);
        border-left-color: rgba(212, 168, 86, .2);
        animation-duration: 4.6s;
        animation-direction: reverse;
        filter: none;
        opacity: .9;
    }
    .ecs-seal {
        inset: 10px;
        border: 1px solid rgba(212, 168, 86, .45);
        box-shadow: inset 0 0 0 4px rgba(18, 22, 27, .35), 0 0 0 1px rgba(255, 255, 255, .04);
    }
    .ecs-logo-stage img {
        width: 108px; height: 108px;
        object-fit: contain;
        border-radius: 26px;
        background: #0e1218;
        position: relative;
        z-index: 2;
        opacity: 0;
        animation: ecsReveal 1.05s cubic-bezier(.16, 1, .3, 1) forwards, ecsFloat 3.4s ease-in-out 1.05s infinite;
        box-shadow: 0 16px 36px rgba(0, 0, 0, .45), 0 0 0 3px #12161b, 0 0 0 4px rgba(212, 168, 86, .7);
    }
    .ecs-splash-name {
        color: #f8fafc;
        font-weight: 700;
        font-size: 1.08rem;
        letter-spacing: .04em;
        opacity: 0;
        animation: ecsNameIn .9s cubic-bezier(.16, 1, .3, 1) .28s forwards;
    }
    .ecs-splash-line {
        width: 0;
        height: 1px;
        margin-top: -10px;
        background: linear-gradient(90deg, transparent, #f0d39a, transparent);
        animation: ecsLine 1s cubic-bezier(.16, 1, .3, 1) .45s forwards;
    }
    @keyframes ecsOrbit { to { transform: rotate(360deg); } }
    @keyframes ecsGlow {
        0%, 100% { opacity: .55; transform: scale(.96); }
        50% { opacity: 1; transform: scale(1.06); }
    }
    @keyframes ecsReveal {
        from { opacity: 0; transform: scale(.86); filter: blur(3px); }
        to { opacity: 1; transform: scale(1); filter: blur(0); }
    }
    @keyframes ecsFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }
    @keyframes ecsNameIn {
        from { opacity: 0; transform: translateY(10px); letter-spacing: .16em; }
        to { opacity: 1; transform: translateY(0); letter-spacing: .04em; }
    }
    @keyframes ecsLine { to { width: 132px; } }
    @media (prefers-reduced-motion: reduce) {
        .ecs-glow, .ecs-orbit, .ecs-logo-stage img, .ecs-splash-name, .ecs-splash-line { animation: none !important; }
        .ecs-logo-stage img, .ecs-splash-name { opacity: 1; }
        .ecs-splash-line { width: 132px; }
    }
</style>
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="application-name" content="{{ config('app.company_name') }}">
<meta name="apple-mobile-web-app-title" content="مراسلات أساس">
<link rel="manifest" href="{{ route('pwa.manifest') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ $pwaFavicon }}">
<link rel="icon" type="image/png" sizes="96x96" href="{{ $pwaBadge }}">
<link rel="apple-touch-icon" href="{{ $pwaIcon }}">
@php
    $pwaLaunchScreens = [
        [440, 956, 3, '1320x2868'],
        [430, 932, 3, '1290x2796'],
        [428, 926, 3, '1284x2778'],
        [393, 852, 3, '1179x2556'],
        [390, 844, 3, '1170x2532'],
        [375, 667, 2, '750x1334'],
        [320, 568, 2, '640x1136'],
    ];
@endphp
@foreach ($pwaLaunchScreens as [$screenWidth, $screenHeight, $screenRatio, $screenFile])
<link rel="apple-touch-startup-image" media="screen and (device-width: {{ $screenWidth }}px) and (device-height: {{ $screenHeight }}px) and (-webkit-device-pixel-ratio: {{ $screenRatio }}) and (orientation: portrait)" href="{{ \App\Support\PwaUrl::staticUrl('pwa/splash/'.$screenFile.'.png') }}">
@endforeach
<link rel="preload" as="image" href="{{ $pwaIcon }}">
<script>
    window.__ecsDeferredPrompt = window.__ecsDeferredPrompt || null;
    window.addEventListener('beforeinstallprompt', function (event) {
        event.preventDefault();
        window.__ecsDeferredPrompt = event;
        window.dispatchEvent(new Event('ecs-install-ready'));
    });
</script>
