<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'HelixSafe Lead Abatement') — Lead Paint Inspection & Remediation</title>
    <meta name="description" content="@yield('meta_description', 'HelixSafe Lead Abatement provides EPA RRP-minded lead paint testing, removal, encapsulation, and clearance across Providence and Southern New England.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #12181F;
            --graphite: #1C2733;
            --teal: #0F766E;
            --teal-deep: #0A4F4A;
            --signal: #F0B429;
            --mist: #E7EEF2;
            --paper: #F3F7F9;
            --slate: #4A5B6A;
            --font-display: "Sora", sans-serif;
            --font-body: "Manrope", sans-serif;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            font-family: var(--font-body);
            color: var(--ink);
            background:
                radial-gradient(1100px 520px at 100% -10%, rgba(15,118,110,.16), transparent 55%),
                radial-gradient(820px 440px at 0% 25%, rgba(240,180,41,.10), transparent 50%),
                linear-gradient(180deg, #f6fafb 0%, var(--paper) 48%, #e3ecef 100%);
            min-height: 100vh;
        }
        a { color: inherit; text-decoration: none; }
        .wrap { width: min(1120px, calc(100% - 2rem)); margin-inline: auto; }
        .site-header {
            position: sticky; top: 0; z-index: 40;
            backdrop-filter: blur(12px);
            background: rgba(243,247,249,.92);
            border-bottom: 1px solid rgba(18,24,31,.08);
        }
        .nav { display: flex; align-items: center; justify-content: space-between; padding: .95rem 0; gap: 1rem; }
        .brand { font-family: var(--font-display); font-size: 1.35rem; letter-spacing: -0.02em; font-weight: 700; }
        .brand span { color: var(--teal); }
        .nav-links { display: flex; flex-wrap: wrap; gap: .9rem 1.1rem; align-items: center; }
        .nav-links a { color: var(--slate); font-size: .95rem; font-weight: 500; }
        .nav-links a:hover { color: var(--teal-deep); }
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: .4rem;
            padding: .8rem 1.25rem; border-radius: 999px; font-weight: 600; border: 0; cursor: pointer;
            transition: transform .2s ease, background .2s ease, box-shadow .2s ease;
        }
        .btn:hover { transform: translateY(-2px); }
        .btn-primary { background: var(--teal); color: #fff; box-shadow: 0 10px 28px rgba(15,118,110,.28); }
        .btn-primary:hover { background: var(--teal-deep); }
        .btn-ghost { background: transparent; color: #fff; border: 1px solid rgba(255,255,255,.35); }
        .btn-dark { background: var(--ink); color: #fff; }
        .hero {
            min-height: calc(100vh - 68px); display: grid; align-items: end; position: relative;
            overflow: hidden; color: #fff;
            background:
                linear-gradient(180deg, rgba(18,24,31,.28) 0%, rgba(18,24,31,.86) 100%),
                url('https://images.unsplash.com/photo-1568605114967-8130f3a36994?auto=format&fit=crop&w=2000&q=80') center/cover no-repeat;
        }
        .hero-inner { padding: 5rem 0 3.75rem; max-width: 660px; animation: rise .85s ease both; }
        .hero h1 {
            font-family: var(--font-display); font-size: clamp(2.6rem, 6vw, 4.5rem);
            line-height: 1.05; margin: 0 0 1rem; letter-spacing: -0.03em;
        }
        .hero p { font-size: 1.08rem; line-height: 1.6; color: rgba(255,255,255,.9); margin: 0 0 1.5rem; max-width: 36rem; }
        .hero-ctas { display: flex; flex-wrap: wrap; gap: .75rem; }
        .eyebrow { color: var(--teal); font-weight: 700; letter-spacing: .08em; text-transform: uppercase; font-size: .75rem; }
        .section { padding: 4.5rem 0; }
        .section h2 { font-family: var(--font-display); font-size: clamp(1.9rem, 3.5vw, 2.7rem); margin: 0 0 .75rem; }
        .lede { color: var(--slate); max-width: 40rem; line-height: 1.6; margin: 0 0 2rem; }
        .grid-3 { display: grid; gap: 1.25rem; grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .grid-2 { display: grid; gap: 1.5rem; grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .service-tile { position: relative; overflow: hidden; min-height: 280px; color: #fff; isolation: isolate; border-radius: 1.2rem; }
        .service-tile img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; z-index: -2; transition: transform .6s ease; }
        .service-tile:hover img { transform: scale(1.06); }
        .service-tile::after { content: ""; position: absolute; inset: 0; z-index: -1; background: linear-gradient(180deg, transparent 25%, rgba(18,24,31,.88)); }
        .service-tile .pad { position: absolute; left: 0; right: 0; bottom: 0; padding: 1.3rem; }
        .service-tile h3 { margin: 0 0 .35rem; font-family: var(--font-display); }
        .service-tile p { margin: 0; color: rgba(255,255,255,.85); font-size: .92rem; }
        .panel { background: rgba(255,255,255,.78); border: 1px solid rgba(18,24,31,.06); padding: 1.4rem; border-radius: 1rem; }
        .panel h3 { margin: 0 0 .5rem; font-family: var(--font-display); }
        .dash-preview { display: grid; gap: 1rem; grid-template-columns: 1.2fr .8fr; background: var(--graphite); color: #fff; padding: 1.5rem; border-radius: 1.2rem; overflow: hidden; }
        .metric { padding: 1rem; background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.08); border-radius: .7rem; }
        .metric strong { display: block; font-size: 1.6rem; color: var(--signal); font-family: var(--font-display); }
        .bars { display: flex; align-items: end; gap: .45rem; height: 140px; margin-top: 1rem; }
        .bars span { flex: 1; border-radius: 4px 4px 0 0; background: linear-gradient(180deg, var(--signal), var(--teal)); animation: grow .9s ease both; }
        form.stack { display: grid; gap: .85rem; }
        label { font-weight: 600; font-size: .9rem; }
        input, textarea, select { width: 100%; padding: .8rem .9rem; border: 1px solid rgba(18,24,31,.14); background: #fff; font: inherit; border-radius: .7rem; }
        .flash { background: rgba(15,118,110,.12); border: 1px solid rgba(15,118,110,.35); color: #0a4f4a; padding: .9rem 1rem; margin-bottom: 1rem; border-radius: .7rem; }
        .site-footer { background: var(--ink); color: rgba(255,255,255,.78); padding: 2.5rem 0; margin-top: 2rem; }
        .wa-float { position: fixed; right: 1.1rem; bottom: 1.1rem; z-index: 50; width: 56px; height: 56px; border-radius: 999px; display: grid; place-items: center; background: #25d366; color: #fff; font-weight: 800; box-shadow: 0 12px 28px rgba(0,0,0,.25); animation: pulse 2.4s ease infinite; }
        .chat-widget { position: fixed; left: 1.1rem; bottom: 1.1rem; z-index: 50; width: min(360px, calc(100vw - 2rem)); }
        .chat-toggle { background: var(--teal); color: #fff; border: 0; padding: .8rem 1rem; font-weight: 700; cursor: pointer; width: 100%; border-radius: .8rem; }
        .chat-panel { display: none; background: #fff; border: 1px solid rgba(18,24,31,.1); box-shadow: 0 18px 40px rgba(18,24,31,.18); overflow: hidden; border-radius: 1rem; margin-bottom: .55rem; }
        .chat-panel.open { display: block; animation: rise .25s ease; }
        .chat-log { height: 240px; overflow: auto; padding: .9rem; background: var(--mist); }
        .bubble { margin: .4rem 0; padding: .65rem .75rem; border-radius: .8rem; max-width: 90%; font-size: .9rem; line-height: 1.4; white-space: pre-wrap; }
        .bubble.bot { background: #fff; border: 1px solid rgba(18,24,31,.08); }
        .bubble.user { background: var(--ink); color: #fff; margin-left: auto; }
        .chat-form { display: flex; gap: .4rem; padding: .65rem; }
        .chat-form input { flex: 1; }
        .page-hero { padding: 3.5rem 0 1.5rem; background: linear-gradient(135deg, #d4ebe8, #eef3f6 50%, #fff4d6); }
        @keyframes rise { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: none; } }
        @keyframes grow { from { transform: scaleY(.2); transform-origin: bottom; } to { transform: scaleY(1); } }
        @keyframes pulse { 0%,100% { transform: scale(1); } 50% { transform: scale(1.05); } }
        @media (max-width: 900px) {
            .grid-3, .grid-2, .dash-preview { grid-template-columns: 1fr; }
            .nav-links { display: none; }
            .hero { min-height: 78vh; }
        }
    </style>
    @stack('head')
</head>
<body>
<header class="site-header">
    <div class="wrap nav">
        <a class="brand" href="{{ route('home') }}">Helix<span>Safe</span> Lead Abatement</a>
        <nav class="nav-links">
            <a href="{{ route('services') }}">Services</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('blog') }}">Journal</a>
            <a href="{{ route('knowledge') }}">Knowledge</a>
            <a href="{{ route('contact') }}">Contact</a>
            <a class="btn btn-primary" href="{{ route('contact') }}">Request Assessment</a>
        </nav>
    </div>
</header>

<main>@yield('content')</main>

<footer class="site-footer">
    <div class="wrap">
        <div class="brand" style="color:#fff;margin-bottom:.5rem;">Helix<span style="color:var(--signal)">Safe</span> Lead Abatement</div>
        <p>Providence · Warwick · Cranston · Southern New England lead inspection & abatement.</p>
        <p style="margin-top:1rem;font-size:.9rem;">(401) 555-0188 · hello@helixsafe.example · <a href="/admin" style="color:var(--signal)">Admin ERP</a></p>
    </div>
</footer>

<a class="wa-float" href="https://wa.me/14015550188" target="_blank" rel="noopener" aria-label="WhatsApp">WA</a>

<div class="chat-widget" id="hs-chat">
    <div class="chat-panel" id="chat-panel">
        <div class="chat-log" id="chat-log">
            <div class="bubble bot">Hi — ask HelixSafe about lead testing, abatement, encapsulation, clearance, pricing, or booking a Providence-area visit.</div>
        </div>
        <form class="chat-form" id="chat-form">
            <input type="text" id="chat-input" placeholder="Ask about lead-safe work…" required maxlength="2000">
            <button class="btn btn-primary" type="submit">Send</button>
        </form>
    </div>
    <button class="chat-toggle" type="button" id="chat-toggle">AI Lead Concierge</button>
</div>

<script>
(() => {
    const panel = document.getElementById('chat-panel');
    const toggle = document.getElementById('chat-toggle');
    const form = document.getElementById('chat-form');
    const input = document.getElementById('chat-input');
    const log = document.getElementById('chat-log');
    const sessionId = 'hs-' + Math.random().toString(36).slice(2);
    toggle.addEventListener('click', () => panel.classList.toggle('open'));
    const add = (text, who) => {
        const el = document.createElement('div');
        el.className = 'bubble ' + who;
        el.textContent = text;
        log.appendChild(el);
        log.scrollTop = log.scrollHeight;
    };
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const message = input.value.trim();
        if (!message) return;
        add(message, 'user');
        input.value = '';
        try {
            const res = await fetch(@json(route('ai.chat')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ message, session_id: sessionId }),
            });
            const data = await res.json();
            add(data.reply || 'Something went wrong.', 'bot');
        } catch (err) {
            add('Network error — please try again or call (401) 555-0188.', 'bot');
        }
    });
})();
</script>
@stack('scripts')
</body>
</html>
