<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>تسجيل الدخول — منظومة المراسلات الإلكترونية</title>
    @include('layouts.meta-share')
    @include('partials.pwa-head')
    <link rel="icon" href="{{ asset('img/asas-logo.jpg') }}" type="image/jpeg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --bg: #0b0d10;
            --card: #12161b;
            --gold: #d4a856;
            --gold-light: #f0d39a;
            --gold-deep: #b88a33;
            --text: #eef0f3;
            --muted: #8f99a6;
            --line: rgba(255, 255, 255, .1);
            --danger: #ff7a70;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        html, body { height: 100%; }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f172a, #1e293b);
            font-family: 'Cairo', sans-serif;
            overflow: hidden;
            position: relative;
            color: var(--text);
        }

        .envelope {
            position: absolute;
            font-size: 28px;
            z-index: 1;
            opacity: 0;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.4));
            text-shadow: 0 2px 10px rgba(212, 168, 86, 0.45);
        }

        .envelope-right {
            color: rgba(212, 168, 86, 0.45);
            animation: flyRight 18s linear infinite;
        }

        .envelope-left {
            color: rgba(240, 211, 154, 0.4);
            animation: flyLeft 20s linear infinite;
            transform: scaleX(-1);
        }

        @keyframes flyRight {
            0% { transform: translateX(120vw) rotate(0deg); opacity: 0; }
            5% { opacity: 1; }
            95% { opacity: 1; }
            100% { transform: translateX(-150px) rotate(-8deg); opacity: 0; }
        }

        @keyframes flyLeft {
            0% { transform: translateX(-120px) rotate(0deg); opacity: 0; }
            5% { opacity: 1; }
            95% { opacity: 1; }
            100% { transform: translateX(120vw) rotate(8deg); opacity: 0; }
        }

        .envelope:nth-child(1) { top: 10%; animation-delay: 0s; }
        .envelope:nth-child(2) { top: 25%; animation-delay: 3s; }
        .envelope:nth-child(3) { top: 40%; animation-delay: 6s; }
        .envelope:nth-child(4) { top: 55%; animation-delay: 9s; }
        .envelope:nth-child(5) { top: 70%; animation-delay: 12s; }
        .envelope:nth-child(6) { top: 85%; animation-delay: 15s; }
        .envelope:nth-child(7) { top: 15%; animation-delay: 1s; }
        .envelope:nth-child(8) { top: 30%; animation-delay: 4s; }
        .envelope:nth-child(9) { top: 45%; animation-delay: 7s; }
        .envelope:nth-child(10) { top: 60%; animation-delay: 10s; }
        .envelope:nth-child(11) { top: 75%; animation-delay: 13s; }
        .envelope:nth-child(12) { top: 90%; animation-delay: 16s; }

        .login-fx {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 1;
            --hole-x: 50%;
            --hole-y: 50%;
            --hole-w: 440px;
            --hole-h: 640px;
            -webkit-mask-image: linear-gradient(#000 0 0), linear-gradient(#000 0 0);
            -webkit-mask-repeat: no-repeat;
            -webkit-mask-size: 100% 100%, var(--hole-w) var(--hole-h);
            -webkit-mask-position: 0 0, var(--hole-x) var(--hole-y);
            -webkit-mask-composite: xor;
            mask-image: linear-gradient(#000 0 0), linear-gradient(#000 0 0);
            mask-repeat: no-repeat;
            mask-size: 100% 100%, var(--hole-w) var(--hole-h);
            mask-position: 0 0, var(--hole-x) var(--hole-y);
            mask-composite: exclude;
        }

        .message-background {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 2;
        }

        .floating-message {
            position: absolute;
            background: rgba(18, 22, 27, 0.72);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(212, 168, 86, 0.28);
            border-radius: 10px;
            padding: 10px;
            max-width: 160px;
            animation: floatMessage 18s ease-in-out forwards;
            opacity: 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.35);
            z-index: 2;
            left: var(--start-x);
            top: var(--start-y);
        }

        @keyframes floatMessage {
            0% { transform: translateY(110vh) rotate(0deg) scale(0.8); opacity: 0; }
            8% { opacity: 1; transform: translateY(calc(90vh - var(--offset))) rotate(2deg) scale(1); }
            92% { opacity: 1; }
            100% { transform: translateY(-100px) rotate(4deg) scale(0.9); opacity: 0; }
        }

        .message-header { display: flex; align-items: center; gap: 6px; margin-bottom: 5px; }
        .message-avatar {
            width: 18px; height: 18px; border-radius: 50%;
            background: linear-gradient(45deg, #d4a856, #f0d39a);
        }
        .message-sender { font-size: 0.7rem; font-weight: 600; color: #f0d39a; }
        .message-content { font-size: 0.65rem; color: #cbd5e1; line-height: 1.2; }
        .message-time { font-size: 0.6rem; color: #94a3b8; text-align: left; margin-top: 3px; }

        .login-container {
            position: relative;
            z-index: 10;
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: max(20px, env(safe-area-inset-top, 0px)) 20px max(20px, env(safe-area-inset-bottom, 0px));
        }

        .login-card {
            position: relative;
            isolation: isolate;
            width: 100%;
            max-width: 440px;
            padding: 40px 38px 30px;
            border-radius: 22px;
            background: #12161b linear-gradient(180deg, #1b2129 0%, #12161b 55%, #0f1317 100%);
            border: 1px solid rgba(212, 168, 86, .3);
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, .09),
                inset 0 -1px 0 rgba(0, 0, 0, .55),
                0 2px 0 rgba(212, 168, 86, .22),
                0 7px 0 -1px #0a0c0f,
                0 8px 0 -1px rgba(212, 168, 86, .12),
                0 16px 28px -8px rgba(0, 0, 0, .65),
                0 38px 70px -18px rgba(0, 0, 0, .85),
                0 0 70px -24px rgba(212, 168, 86, .3);
            z-index: 10;
        }

        .login-card::after {
            content: "";
            position: absolute;
            inset-inline: 8%;
            bottom: -34px;
            height: 26px;
            border-radius: 50%;
            background: radial-gradient(closest-side, rgba(0, 0, 0, .65), transparent);
            filter: blur(6px);
            z-index: 0;
            pointer-events: none;
        }

        .brand { display: flex; flex-direction: column; align-items: center; text-align: center; margin-bottom: 28px; }
        .brand .app-kicker {
            display: inline-block;
            margin-bottom: 8px;
            padding: 4px 10px;
            border-radius: 999px;
            border: 1px solid rgba(212, 168, 86, .35);
            color: var(--gold);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .18em;
        }
        .brand img {
            width: 200px; height: 120px; object-fit: contain; border-radius: 18px;
            background: #fff; border: 2px solid var(--gold);
            box-shadow: 0 10px 26px -8px rgba(212, 168, 86, .5);
            margin-bottom: 16px;
        }
        .brand .name { font-size: 22px; font-weight: 800; color: var(--gold-light); line-height: 1.4; }
        .brand .sub { margin-top: 4px; font-size: 14.5px; color: var(--muted); }
        .brand .tagline { margin-top: 2px; font-size: 13px; color: #6f7a88; }

        .login-alert {
            display: flex; gap: 10px; padding: 11px 14px; margin-bottom: 20px;
            border: 1px solid rgba(255, 122, 112, .35); border-radius: 10px;
            background: rgba(255, 122, 112, .08); color: var(--danger); font-size: 13.5px;
        }

        .field { margin-bottom: 18px; }
        .field label { display: block; margin-bottom: 8px; font-size: 14px; font-weight: 600; color: #d3d9e0; }
        .control { position: relative; }
        .control .lead {
            position: absolute; inset-inline-start: 14px; top: 50%; transform: translateY(-50%);
            color: var(--gold); pointer-events: none;
        }
        .control input {
            width: 100%; height: 52px; padding-inline: 46px; text-align: center;
            border: 1px solid var(--line); border-radius: 12px;
            background: rgba(255, 255, 255, .06); color: var(--text);
            font: inherit; font-size: 15px;
        }
        .control input[name="login"],
        .control input[name="password"] { direction: ltr; unicode-bidi: plaintext; }
        .control input:focus {
            outline: none; background: rgba(255, 255, 255, .09);
            border-color: var(--gold); box-shadow: 0 0 0 3px rgba(212, 168, 86, .2);
        }
        .control input.invalid { border-color: var(--danger); }
        .control input:-webkit-autofill {
            -webkit-text-fill-color: var(--text);
            -webkit-box-shadow: 0 0 0 40px #1b2027 inset;
            caret-color: var(--text);
        }

        .toggle {
            position: absolute; inset-inline-end: 6px; top: 50%; transform: translateY(-50%);
            width: 40px; height: 40px; display: grid; place-items: center;
            border: 0; border-radius: 8px; background: transparent; color: var(--muted); cursor: pointer;
        }
        .toggle:hover { color: var(--text); background: rgba(255, 255, 255, .07); }
        .field-error { margin-top: 6px; color: var(--danger); font-size: 12.5px; }
        .caps-hint { display: none; margin-top: 6px; color: var(--gold); font-size: 12.5px; }
        .caps-hint.on { display: block; }

        .remember { display: flex; align-items: center; gap: 10px; margin: -4px 0 20px; }
        .remember input { width: 18px; height: 18px; accent-color: var(--gold); cursor: pointer; }
        .remember label { color: #d3d9e0; font-size: 14px; font-weight: 600; cursor: pointer; }

        .login-btn {
            width: 100%; height: 54px; margin-top: 8px;
            display: inline-flex; align-items: center; justify-content: center; gap: 10px;
            border: 0; border-radius: 12px;
            background: linear-gradient(180deg, var(--gold-light) 0%, var(--gold) 45%, var(--gold-deep) 100%);
            color: #1a1407; font: inherit; font-size: 17px; font-weight: 800; cursor: pointer;
            box-shadow: 0 10px 26px -10px rgba(212, 168, 86, .6), inset 0 1px 0 rgba(255, 255, 255, .45);
        }
        .login-btn:hover { filter: brightness(1.07); }
        .login-btn:active { transform: translateY(1px); }
        .login-btn[disabled] { filter: saturate(.7); cursor: progress; }
        .spinner {
            display: none; width: 18px; height: 18px;
            border: 2px solid rgba(26, 20, 7, .3); border-top-color: #1a1407;
            border-radius: 50%; animation: spin .7s linear infinite;
        }
        .login-btn.loading .spinner { display: inline-block; }
        @keyframes spin { to { transform: rotate(360deg); } }

        .producer {
            margin-top: auto; padding-top: 18px;
            text-align: center; font-size: 11px; color: var(--muted);
        }

        @media (max-width: 767.98px) {
            html, body { height: auto; min-height: 100%; overflow: auto; }
            body { background: #0b0d10; }
            .login-fx { display: none; }
            .login-container {
                padding: 0;
                align-items: stretch;
            }
            .login-card {
                max-width: none;
                min-height: 100vh;
                min-height: 100dvh;
                border-radius: 0;
                border: 0;
                padding: max(28px, env(safe-area-inset-top, 0px)) 22px max(18px, env(safe-area-inset-bottom, 0px));
                display: flex;
                flex-direction: column;
                justify-content: center;
                box-shadow: none;
            }
            .login-card::after { display: none; }
            .brand { margin-bottom: 22px; }
            .brand img {
                width: 92px; height: 92px; object-fit: cover; border-radius: 24px;
                margin-bottom: 14px;
            }
            .brand .name { font-size: 1.15rem; }
            .brand .sub { font-size: 13px; }
            .brand .tagline { font-size: 12px; }
            .control input { height: 50px; font-size: 16px; }
            .login-btn { height: 52px; font-size: 16px; border-radius: 14px; }
            .producer { margin-top: 22px; font-size: 10px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
        }
    </style>
</head>
<body>
    @include('partials.pwa-splash')
    @include('partials.pwa-gate')
    <div class="login-fx" id="loginFx" aria-hidden="true">
        <div class="envelope envelope-right"><i class="fas fa-envelope"></i></div>
        <div class="envelope envelope-right"><i class="fas fa-envelope"></i></div>
        <div class="envelope envelope-right"><i class="fas fa-envelope"></i></div>
        <div class="envelope envelope-right"><i class="fas fa-envelope"></i></div>
        <div class="envelope envelope-right"><i class="fas fa-envelope"></i></div>
        <div class="envelope envelope-right"><i class="fas fa-envelope"></i></div>
        <div class="envelope envelope-left"><i class="fas fa-envelope"></i></div>
        <div class="envelope envelope-left"><i class="fas fa-envelope"></i></div>
        <div class="envelope envelope-left"><i class="fas fa-envelope"></i></div>
        <div class="envelope envelope-left"><i class="fas fa-envelope"></i></div>
        <div class="envelope envelope-left"><i class="fas fa-envelope"></i></div>
        <div class="envelope envelope-left"><i class="fas fa-envelope"></i></div>
        <div class="message-background" id="messageBackground"></div>
    </div>

    <div class="login-container">
        <main class="login-card">
            <div class="brand">
                <img src="{{ asset('img/asas-logo.jpg') }}" alt="{{ config('app.company_name') }}">
                <div class="app-kicker">ECS</div>
                <div class="name">{{ config('app.company_name') }}</div>
                <div class="sub">منظومة المراسلات الإلكترونية</div>
                <div class="tagline">اتصال فعّال • تبادل آمن • متابعة دقيقة</div>
            </div>

            @if (session('error') || $errors->any())
                <div class="login-alert" role="alert">
                    <i class="fas fa-exclamation-circle mt-1"></i>
                    <div>{{ session('error') ?? $errors->first() }}</div>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="loginForm" novalidate>
                @csrf
                <div class="field">
                    <label for="login">البريد الإلكتروني أو اسم المستخدم</label>
                    <div class="control">
                        <span class="lead"><i class="fas fa-user"></i></span>
                        <input type="text" id="login" name="login" value="{{ old('login') }}"
                               autocomplete="username" autofocus required
                               class="@error('login') invalid @enderror">
                    </div>
                    @error('login') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="password">كلمة المرور</label>
                    <div class="control">
                        <span class="lead"><i class="fas fa-lock"></i></span>
                        <input type="password" id="password" name="password"
                               autocomplete="current-password" required
                               class="@error('password') invalid @enderror">
                        <button type="button" class="toggle" id="togglePassword" aria-label="إظهار كلمة المرور">
                            <i class="fas fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                    <div class="caps-hint" id="capsHint">مفتاح Caps Lock مفعّل.</div>
                    @error('password') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="remember">
                    <input type="checkbox" id="remember_me" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    <label for="remember_me">تذكرني على هذا الجهاز</label>
                </div>

                <button type="submit" class="login-btn" id="submitBtn">
                    <span class="spinner" aria-hidden="true"></span>
                    <span id="btnText">الدخول إلى المنظومة</span>
                </button>
            </form>

            <div class="producer">
                &copy; {{ date('Y') }} {{ config('app.company_name') }}
            </div>
        </main>
    </div>

    <script>
        function createFloatingMessages() {
            const background = document.getElementById('messageBackground');
            const messages = [
                { sender: "الإدارة", content: "مرحباً بك في منظومة المراسلات", time: "الآن" },
                { sender: "المدير العام", content: "تم استلام الوثيقة بنجاح", time: "2 د" },
                { sender: "موارد بشرية", content: "طلب الإجازة قيد المراجعة", time: "5 د" },
                { sender: "المالية", content: "تم اعتماد الميزانية", time: "10 د" },
                { sender: "التقنية", content: "النظام يعمل بكفاءة", time: "15 د" }
            ];

            messages.forEach(msg => {
                const message = document.createElement('div');
                message.className = 'floating-message';
                let x, y;
                do {
                    x = Math.random() * 100;
                    y = Math.random() * 100;
                } while (x > 25 && x < 75 && y > 30 && y < 70);

                message.style.setProperty('--start-x', `${x}%`);
                message.style.setProperty('--start-y', `${y}%`);
                message.style.setProperty('--offset', `${Math.random() * 300 + 100}px`);
                message.innerHTML = `
                    <div class="message-header">
                        <div class="message-avatar"></div>
                        <div class="message-sender">${msg.sender}</div>
                    </div>
                    <div class="message-content">${msg.content}</div>
                    <div class="message-time">${msg.time}</div>
                `;
                background.appendChild(message);
                message.addEventListener('animationend', () => message.remove());
            });
        }

        (function () {
            var pwd = document.getElementById('password');
            var toggle = document.getElementById('togglePassword');
            var eye = document.getElementById('eyeIcon');
            var caps = document.getElementById('capsHint');
            var form = document.getElementById('loginForm');
            var btn = document.getElementById('submitBtn');
            var btnText = document.getElementById('btnText');

            toggle.addEventListener('click', function () {
                var show = pwd.type === 'password';
                pwd.type = show ? 'text' : 'password';
                eye.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
                toggle.setAttribute('aria-label', show ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور');
            });

            function checkCaps(e) {
                if (e.getModifierState) caps.classList.toggle('on', e.getModifierState('CapsLock'));
            }
            pwd.addEventListener('keydown', checkCaps);
            pwd.addEventListener('keyup', checkCaps);
            pwd.addEventListener('blur', function () { caps.classList.remove('on'); });

            form.addEventListener('submit', function () {
                btn.disabled = true;
                btn.classList.add('loading');
                btnText.textContent = 'جارٍ تسجيل الدخول…';
            });
        })();

        function punchCardHole() {
            const fx = document.getElementById('loginFx');
            const card = document.querySelector('.login-card');
            if (!fx || !card) return;
            const r = card.getBoundingClientRect();
            const pad = 10;
            fx.style.setProperty('--hole-x', Math.round(r.left - pad) + 'px');
            fx.style.setProperty('--hole-y', Math.round(r.top - pad) + 'px');
            fx.style.setProperty('--hole-w', Math.round(r.width + pad * 2) + 'px');
            fx.style.setProperty('--hole-h', Math.round(r.height + pad * 2) + 'px');
        }

        document.addEventListener('DOMContentLoaded', () => {
            punchCardHole();
            createFloatingMessages();
            setInterval(createFloatingMessages, 18000);
            window.addEventListener('resize', punchCardHole);
            if (window.ResizeObserver) {
                new ResizeObserver(punchCardHole).observe(document.querySelector('.login-card'));
            }
        });
    </script>
</body>
</html>
