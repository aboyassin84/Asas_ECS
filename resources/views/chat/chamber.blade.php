<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $room->title }}</title>
    @include('partials.pwa-head')
    <script>window.ECS_IMPERSONATING = @json(!empty($impersonating));</script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    @include('layouts.prefs')
    <style>
        :root { --gold:#d4a856; --gold-l:#f0d39a; --ink:#07080b; }
        * { box-sizing: border-box; }
        html, body { height: 100%; height: 100dvh; margin: 0; }
        body {
            font-family: Cairo, sans-serif;
            color: #eef0f3;
            background:
                radial-gradient(circle at 20% 10%, rgba(212,168,86,.18), transparent 28%),
                radial-gradient(circle at 80% 90%, rgba(184,138,51,.12), transparent 32%),
                #07080b;
            overflow: hidden;
        }
        .stars {
            position: fixed; inset: 0; pointer-events: none;
            background-image:
                radial-gradient(1px 1px at 10% 20%, #fff, transparent),
                radial-gradient(1px 1px at 80% 40%, #f0d39a, transparent),
                radial-gradient(1.5px 1.5px at 40% 70%, #fff, transparent),
                radial-gradient(1px 1px at 90% 80%, #d4a856, transparent);
            animation: drift 40s linear infinite;
        }
        @keyframes drift { to { background-position: 80px 40px, -40px 60px, 30px -50px, -20px 20px; } }
        .chamber { position: relative; z-index: 1; height: 100%; display: grid; grid-template-rows: auto 1fr auto; }
        .topbar {
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
            padding: calc(12px + env(safe-area-inset-top, 0px)) 16px 12px; backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(212,168,86,.2);
        }
        .brand { display: flex; align-items: center; gap: 12px; }
        .ring-wrap { position: relative; width: 64px; height: 64px; }
        .ring-wrap svg { transform: rotate(-90deg); }
        .clock {
            position: absolute; inset: 0; display: grid; place-items: center;
            font-size: 11px; font-weight: 800; color: var(--gold-l);
        }
        .titles h1 { margin: 0; font-size: 18px; }
        .titles p { margin: 0; color: #8f99a6; font-size: 12px; }
        .actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .ghost, .gold {
            border: 1px solid rgba(212,168,86,.35); background: transparent; color: var(--gold-l);
            border-radius: 999px; padding: 7px 12px; font: inherit; font-weight: 700; cursor: pointer; text-decoration: none;
        }
        .gold { background: linear-gradient(180deg,#f0d39a,#b88a33); color: #1a1407; border: 0; }
        .orbit {
            position: relative; overflow: hidden; display: grid; grid-template-columns: 92px 1fr; min-height: 0;
        }
        .constellation {
            position: relative; padding: 12px 6px;
        }
        .planet {
            width: 44px; height: 44px; border-radius: 50%; margin: 8px auto;
            display: grid; place-items: center; font-weight: 800;
            border: 2px solid var(--gold); background: #12161b; position: relative;
        }
        .planet.online::after {
            content: ""; position: absolute; bottom: 2px; left: 2px; width: 9px; height: 9px;
            background: #4ade80; border-radius: 50%; box-shadow: 0 0 8px #4ade80;
        }
        .well {
            margin: 8px 12px 8px 0; border-radius: 24px;
            background: linear-gradient(180deg, rgba(18,22,27,.7), rgba(7,8,11,.85));
            border: 1px solid rgba(212,168,86,.2);
            overflow: auto; padding: 18px 16px 28px;
            box-shadow: inset 0 0 80px rgba(212,168,86,.05);
        }
        .flare {
            max-width: min(78%, 520px); margin: 10px 0; padding: 10px 14px;
            border-radius: 18px 18px 18px 4px;
            background: rgba(255,255,255,.06); animation: rise .35s ease;
        }
        .flare.mine { margin-right: auto; margin-left: 0; border-radius: 18px 18px 4px 18px; background: linear-gradient(180deg, rgba(240,211,154,.2), rgba(212,168,86,.12)); }
        .chat-img { display:block; max-width:min(280px, 70vw); max-height:220px; border-radius:12px; margin-top:8px; }
        .chat-file { display:inline-flex; align-items:center; gap:8px; margin-top:8px; color:var(--gold-l); text-decoration:none; font-weight:700; }
        .attach-name { font-size:12px; color:#c9b27a; margin-top:4px; }
        .flare.system { margin-inline: auto; background: transparent; border: 1px dashed rgba(212,168,86,.3); color: #c9b27a; font-size: 13px; text-align: center; }
        .flare .who { font-size: 11px; color: var(--gold); font-weight: 800; }
        .flare .when { float: left; color: #6f7a88; font-size: 11px; }
        @keyframes rise { from { opacity: 0; transform: translateY(10px) scale(.98); } }
        .composer {
            display: grid; grid-template-columns: auto 1fr auto; gap: 8px;
            padding: 12px 16px calc(18px + env(safe-area-inset-bottom, 0px));
            background: rgba(7,8,11,.8); border-top: 1px solid rgba(212,168,86,.2);
            align-items: end;
        }
        .composer textarea {
            width: 100%; min-height: 48px; max-height: 120px; resize: none; border-radius: 16px;
            border: 1px solid rgba(212,168,86,.3); background: rgba(255,255,255,.05); color: #fff;
            padding: 12px; font: inherit;
        }
        .sig { width: 48px; border-radius: 16px; border: 1px solid rgba(212,168,86,.3); background: transparent; color: var(--gold); cursor: pointer; }
        .sig.on { background: var(--gold); color: #1a1407; }
        .drawer {
            display: none; position: fixed; inset: 0; background: rgba(0,0,0,.55); z-index: 20; place-items: center;
        }
        .drawer.open { display: grid; }
        .drawer form {
            width: min(92vw, 420px); background: #12161b; border: 1px solid rgba(212,168,86,.3);
            border-radius: 18px; padding: 18px;
        }
        .drawer select { width: 100%; min-height: 140px; background: #0b0d10; color: #fff; border-radius: 10px; }
        .urgent { animation: pulse 1.2s infinite; }
        @keyframes pulse { 50% { filter: drop-shadow(0 0 12px #ff7a70); } }
        @media (max-width: 700px) {
            .orbit { grid-template-columns: 1fr; }
            .constellation { display: flex; gap: 8px; overflow-x: auto; padding: 8px 12px; }
            .planet { margin: 0; flex: none; }
            .well { margin: 0 10px 8px; }
            .titles h1 { font-size: 16px; }
            .actions { justify-content: flex-end; }
            .ghost, .gold { padding: 8px 10px; font-size: 13px; min-height: 40px; }
            .composer textarea { font-size: 16px; }
        }
    </style>
</head>
<body class="{{ !empty($impersonating) ? 'is-impersonating' : '' }}">
    @include('partials.pwa-splash')
    @include('partials.pwa-gate')
<div class="stars"></div>
<div class="chamber">
    <header class="topbar">
        <div class="brand">
            <div class="ring-wrap" id="ringWrap">
                <svg width="64" height="64" viewBox="0 0 64 64">
                    <circle cx="32" cy="32" r="26" fill="none" stroke="rgba(255,255,255,.08)" stroke-width="5"/>
                    <circle id="arc" cx="32" cy="32" r="26" fill="none" stroke="#d4a856" stroke-width="5"
                            stroke-linecap="round" stroke-dasharray="163.36" stroke-dashoffset="0"/>
                </svg>
                <div class="clock" id="clock">--:--</div>
            </div>
            <div class="titles">
                <h1>{{ $room->title }}</h1>
                <p>{{ $room->topic ?: 'غرفة مؤقتة — تُغلق عند انتهاء الوقت' }} · أنشأها {{ $room->creator->profile?->official_name ?? $room->creator->name }}</p>
            </div>
        </div>
        <div class="actions">
            @if($room->isHost(auth()->id()))
                <button class="ghost" id="inviteBtn">دعوة</button>
                <button class="ghost" id="extendBtn">+15 د</button>
                <form method="POST" action="{{ route('chat.rooms.close', $room) }}" onsubmit="return confirm('إغلاق الغرفة وحفظها في الأرشيف؟')">
                    @csrf
                    <button class="ghost">إغلاق الغرفة</button>
                </form>
            @endif
            <a class="gold" href="{{ route('chat.rooms.index') }}">خروج</a>
        </div>
    </header>

    <div class="orbit">
        <aside class="constellation" id="constellation">
            @foreach($room->members as $m)
                <div class="planet" data-user="{{ $m->user_id }}" title="{{ $m->user->profile?->official_name ?? $m->user->name }}">
                    {{ mb_substr($m->user->profile?->official_name ?? $m->user->name, 0, 1) }}
                </div>
            @endforeach
        </aside>
        <div class="well" id="well">
            @foreach($messages as $message)
                <div class="flare {{ $message->type }} {{ $message->user_id === auth()->id() ? 'mine' : '' }}" data-id="{{ $message->id }}">
                    @if($message->type !== 'system')
                        <div class="who">{{ $message->user?->profile?->official_name ?? $message->user?->name }} <span class="when">{{ $message->created_at->format('H:i') }}</span></div>
                    @endif
                    @if($message->body)<div>{{ $message->body }}</div>@endif
                    @if($message->file_path)
                        @if($message->isImage())
                            <a href="{{ route('chat.rooms.attachment', [$room, $message]) }}" target="_blank" rel="noopener">
                                <img class="chat-img" src="{{ route('chat.rooms.attachment', [$room, $message]) }}" alt="{{ $message->original_name }}">
                            </a>
                        @else
                            <a class="chat-file" href="{{ route('chat.rooms.attachment', [$room, $message]) }}">
                                <i class="fas fa-paperclip"></i> {{ $message->original_name }}
                            </a>
                        @endif
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <form class="composer" id="composer">
        <label class="sig" title="إرفاق صورة أو ملف" for="file">
            <i class="fas fa-paperclip"></i>
        </label>
        <input type="file" id="file" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx,image/jpeg,image/png" hidden>
        <div>
            <textarea id="body" maxlength="2000" placeholder="اكتب رسالتك… Enter للإرسال"></textarea>
            <div class="attach-name" id="fileName"></div>
        </div>
        <button class="gold" type="submit">إرسال</button>
    </form>
</div>

<div class="drawer" id="drawer">
    <form method="POST" action="{{ route('chat.rooms.members', $room) }}">
        @csrf
        <h3>دعوة للمشاركة</h3>
        <p style="color:#8f99a6;font-size:13px">سيصل المدعوون تنبيهاً فورياً.</p>
        <select name="members[]" multiple>
            @foreach($users as $user)
                @if(!$room->hasMember($user->id))
                    <option value="{{ $user->id }}">{{ $user->profile?->official_name ?? $user->name }}</option>
                @endif
            @endforeach
        </select>
        <div style="display:flex;gap:8px;margin-top:12px">
            <button class="gold" type="submit">دعوة</button>
            <button class="ghost" type="button" id="closeDrawer">إلغاء</button>
        </div>
    </form>
</div>

<script>
(function () {
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const well = document.getElementById('well');
    const clock = document.getElementById('clock');
    const arc = document.getElementById('arc');
    const ring = document.getElementById('ringWrap');
    const CIRC = 163.36;
    const total = {{ max(1, $room->duration_minutes * 60) }};
    let remaining = {{ $room->remainingSeconds() }};
    let lastId = {{ $messages->max('id') ?? 0 }};
    const fileInput = document.getElementById('file');
    const fileName = document.getElementById('fileName');

    function pad(n) { return String(n).padStart(2, '0'); }
    function tickClock() {
        const m = Math.floor(remaining / 60), s = remaining % 60;
        clock.textContent = pad(m) + ':' + pad(s);
        const offset = CIRC - (CIRC * Math.min(1, remaining / total));
        arc.setAttribute('stroke-dashoffset', String(offset));
        arc.setAttribute('stroke', remaining < 60 ? '#ff7a70' : '#d4a856');
        ring.classList.toggle('urgent', remaining < 60);
        if (remaining <= 0) { location.reload(); return; }
        remaining = Math.max(0, remaining - 1);
    }
    tickClock();
    setInterval(tickClock, 1000);

    function render(msg) {
        if (document.querySelector('[data-id="'+msg.id+'"]')) return;
        const el = document.createElement('div');
        el.className = 'flare ' + msg.type + (msg.mine ? ' mine' : '');
        el.dataset.id = msg.id;
        if (msg.type === 'system') {
            const d = document.createElement('div');
            d.textContent = msg.body;
            el.appendChild(d);
        } else {
            const who = document.createElement('div');
            who.className = 'who';
            who.textContent = msg.name + ' ';
            const t = document.createElement('span'); t.className = 'when'; t.textContent = msg.at;
            who.appendChild(t);
            el.appendChild(who);
            if (msg.body) {
                const text = document.createElement('div');
                text.textContent = msg.body;
                el.appendChild(text);
            }
            if (msg.file) {
                if (msg.file.image) {
                    const a = document.createElement('a');
                    a.href = msg.file.url; a.target = '_blank'; a.rel = 'noopener';
                    const img = document.createElement('img');
                    img.className = 'chat-img'; img.src = msg.file.url; img.alt = msg.file.name;
                    a.appendChild(img);
                    el.appendChild(a);
                } else {
                    const a = document.createElement('a');
                    a.className = 'chat-file'; a.href = msg.file.url;
                    a.innerHTML = '<i class="fas fa-paperclip"></i> ';
                    a.appendChild(document.createTextNode(msg.file.name));
                    el.appendChild(a);
                }
            }
        }
        well.appendChild(el);
        well.scrollTop = well.scrollHeight;
        lastId = Math.max(lastId, msg.id);
        if (!msg.mine && msg.type !== 'system') {
            if (window.playAsasSound) window.playAsasSound();
        }
    }

    well.scrollTop = well.scrollHeight;

    async function poll() {
        const res = await fetch(@json(route('chat.rooms.messages', $room)) + '?after=' + lastId, { headers: { 'X-Requested-With': 'XMLHttpRequest' }});
        const data = await res.json();
        if (data.status === 'closed') { location.reload(); return; }
        remaining = data.remaining;
        (data.messages || []).forEach(render);
        (data.presence || []).forEach(p => {
            const planet = document.querySelector('.planet[data-user="'+p.id+'"]');
            if (planet) planet.classList.toggle('online', !!p.online);
        });
    }
    setInterval(poll, 2000);

    fileInput.addEventListener('change', function () {
        fileName.textContent = this.files[0] ? this.files[0].name : '';
    });

    document.getElementById('composer').addEventListener('submit', async (e) => {
        e.preventDefault();
        const body = document.getElementById('body');
        const text = body.value.trim();
        if (!text && !fileInput.files[0]) return;
        const form = new FormData();
        form.append('body', text);
        if (fileInput.files[0]) form.append('file', fileInput.files[0]);
        const res = await fetch(@json(route('chat.rooms.send', $room)), {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            body: form
        });
        if (!res.ok) { alert('تعذر الإرسال. تأكد من نوع الملف أو أن الغرفة ما زالت مفتوحة.'); return; }
        render(await res.json());
        body.value = '';
        fileInput.value = '';
        fileName.textContent = '';
    });

    document.getElementById('body').addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); document.getElementById('composer').requestSubmit(); }
    });

    const drawer = document.getElementById('drawer');
    const inviteBtn = document.getElementById('inviteBtn');
    if (inviteBtn) {
        inviteBtn.addEventListener('click', () => drawer.classList.add('open'));
        document.getElementById('closeDrawer').addEventListener('click', () => drawer.classList.remove('open'));
    }
    const extendBtn = document.getElementById('extendBtn');
    if (extendBtn) {
        extendBtn.addEventListener('click', async () => {
            const res = await fetch(@json(route('chat.rooms.extend', $room)), { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }});
            const data = await res.json();
            if (data.remaining) remaining = data.remaining;
        });
    }
})();
</script>
@include('partials.impersonation-banner')
</body>
</html>
