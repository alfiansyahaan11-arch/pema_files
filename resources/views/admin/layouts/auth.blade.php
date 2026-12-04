{{-- Layout halaman tamu panel admin (lupa password, reset password). Gaya sama dengan halaman login. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') - Panel Admin PT PEMA</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-straight/css/uicons-regular-straight.css'>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
        html, body { min-height: 100%; }
        .au i.fi { display: inline-flex; line-height: 1; }
        .au { position: relative; isolation: isolate; min-height: 100vh; min-height: 100dvh; display: flex; align-items: center; justify-content: center; padding: 2rem 1rem; overflow: hidden; background: linear-gradient(135deg, #053468 0%, #042c57 45%, #031f40 100%); }
        .au-bg__glow { position: absolute; z-index: -1; border-radius: 9999px; filter: blur(100px); pointer-events: none; }
        .au-bg__glow--a { width: 520px; height: 520px; top: -180px; left: -140px; background: rgba(10,106,201,.55); }
        .au-bg__glow--b { width: 460px; height: 460px; bottom: -200px; right: 10%; background: rgba(212,167,58,.18); }
        .au-bg__motif { position: absolute; z-index: -1; aspect-ratio: 1; background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .07; pointer-events: none; animation: auSpin 140s linear infinite; }
        .au-bg__motif--a { width: 62vmax; right: -14vmax; bottom: -22vmax; }
        .au-bg__motif--b { width: 34vmax; left: -10vmax; top: -12vmax; opacity: .05; animation-direction: reverse; }
        @keyframes auSpin { to { transform: rotate(360deg); } }

        .au-box { width: 100%; max-width: 24rem; animation: auIn .6s cubic-bezier(.2,.7,.2,1) both; }
        @keyframes auIn { from { opacity: 0; translate: 0 16px; } to { opacity: 1; translate: 0 0; } }
        .au-logo { display: flex; justify-content: center; margin-bottom: 1.5rem; }
        .au-logo img { height: 54px; filter: brightness(0) invert(1); }

        .au-card { position: relative; padding: 1.9rem 1.85rem 1.6rem; border-radius: 1.35rem; color: #fff;
                   background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.2);
                   -webkit-backdrop-filter: blur(22px) saturate(140%); backdrop-filter: blur(22px) saturate(140%);
                   box-shadow: 0 40px 80px -30px rgba(0,0,0,.55), inset 0 1px 0 rgba(255,255,255,.18); }
        .au-card::before { content: ''; position: absolute; top: -1px; left: 2rem; right: 2rem; height: 3px; border-radius: 0 0 4px 4px; background: linear-gradient(90deg, #0A6AC9, #e8bf4a); }
        .au-icon { width: 54px; height: 54px; margin: 0 auto 1rem; border-radius: 16px; background: linear-gradient(135deg, #d4a73a, #e8bf4a); color: #042c57; display: flex; align-items: center; justify-content: center; font-size: 21px; box-shadow: 0 14px 28px -14px rgba(232,191,74,.8); }
        .au-card h1 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.4rem; font-weight: 700; text-align: center; }
        .au-sub { margin-top: .45rem; font-size: .84rem; line-height: 1.6; text-align: center; color: rgba(255,255,255,.7); }
        .au-sub b, .au-sub strong { color: #fff; font-weight: 600; }

        .au-alert { display: flex; gap: .6rem; align-items: flex-start; margin-top: 1.25rem; padding: .75rem .9rem; border-radius: .9rem; font-size: .82rem; line-height: 1.5; }
        .au-alert i { margin-top: .15rem; }
        .au-alert--success { background: rgba(34,197,94,.15); border: 1px solid rgba(134,239,172,.4); color: #bbf7d0; }
        .au-alert--error { background: rgba(239,68,68,.15); border: 1px solid rgba(252,165,165,.45); color: #fecaca; }

        /* Komponen form untuk halaman turunan */
        .au-form { margin-top: 1.4rem; display: grid; gap: 1rem; }
        .au-label { display: block; margin-bottom: .4rem; font-size: .8rem; font-weight: 600; color: rgba(255,255,255,.85); }
        .au-field { position: relative; display: flex; align-items: center; }
        .au-field > i { position: absolute; left: .95rem; color: rgba(255,255,255,.55); font-size: 14px; pointer-events: none; transition: color .2s; }
        .au-field:focus-within > i { color: #e8bf4a; }
        .au-input { width: 100%; height: 46px; padding: 0 1rem 0 2.6rem; border: 1.5px solid rgba(255,255,255,.2); border-radius: 12px; background: rgba(255,255,255,.08); font-size: .88rem; color: #fff; outline: none; transition: border-color .2s, box-shadow .2s, background-color .2s; }
        .au-input::placeholder { color: rgba(255,255,255,.45); }
        .au-input:focus { background: rgba(255,255,255,.14); border-color: #e8bf4a; box-shadow: 0 0 0 4px rgba(232,191,74,.18); }
        .au-input.is-invalid { background: rgba(239,68,68,.12); border-color: rgba(252,165,165,.7); }
        .au-input:-webkit-autofill { -webkit-text-fill-color: #fff; -webkit-box-shadow: 0 0 0 1000px rgba(10,60,115,1) inset; caret-color: #fff; }
        .au-input--pw { padding-right: 3rem; }
        .au-eye { position: absolute; right: .35rem; width: 38px; height: 38px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: rgba(255,255,255,.6); font-size: 14px; transition: color .2s, background-color .2s; }
        .au-eye:hover { color: #fff; background: rgba(255,255,255,.12); }
        .au-hint { margin-top: .4rem; font-size: .74rem; font-weight: 600; }
        .au-hint.is-bad { color: #fca5a5; }
        .au-hint.is-ok { color: #86efac; }
        .au-btn { display: flex; align-items: center; justify-content: center; gap: .55rem; width: 100%; height: 48px; margin-top: .2rem; border-radius: 12px; background: linear-gradient(135deg, #d4a73a, #e8bf4a); color: #042c57; font-size: .9rem; font-weight: 700; box-shadow: 0 16px 30px -16px rgba(232,191,74,.75); transition: filter .2s, box-shadow .2s; }
        .au-btn:hover { filter: brightness(1.06); }
        .au-btn:disabled { cursor: progress; filter: saturate(.75); }
        .au-btn i { transition: transform .25s; }
        .au-btn:hover:not(:disabled) i { transform: translateX(3px); }
        .au-spin { width: 17px; height: 17px; border-radius: 9999px; border: 2px solid rgba(4,44,87,.25); border-top-color: #042c57; animation: auSpinFast .7s linear infinite; }
        @keyframes auSpinFast { to { transform: rotate(360deg); } }
        .au-link { display: inline-flex; align-items: center; justify-content: center; gap: .4rem; width: 100%; margin-top: .3rem; font-size: .82rem; font-weight: 600; color: rgba(255,255,255,.75); transition: color .2s; }
        .au-link:hover { color: #e8bf4a; }
        .au-link i { font-size: 12px; transition: transform .2s; }
        .au-link:hover i { transform: translateX(-3px); }
        .au-steps { display: grid; gap: .45rem; margin-top: 1.2rem; padding: .85rem .95rem; border-radius: 12px; background: rgba(255,255,255,.06); border: 1px dashed rgba(255,255,255,.18); font-size: .74rem; color: rgba(255,255,255,.7); }
        .au-steps span { display: flex; align-items: flex-start; gap: .5rem; }
        .au-steps b { flex-shrink: 0; width: 18px; height: 18px; border-radius: 9999px; background: rgba(232,191,74,.2); color: #f3d27a; display: inline-flex; align-items: center; justify-content: center; font-size: .62rem; }
        .au-copy { margin-top: 1.25rem; text-align: center; font-size: .75rem; color: rgba(255,255,255,.5); }

        /* Versi lebih ringkas */
        .au-box { max-width: 21rem; }
        .au-logo { margin-bottom: 1.1rem; }
        .au-logo img { height: 44px; }
        .au-card { padding: 1.4rem 1.4rem 1.2rem; border-radius: 1.15rem; }
        .au-icon { width: 44px; height: 44px; margin-bottom: .7rem; border-radius: 13px; font-size: 17px; }
        .au-card h1 { font-size: 1.2rem; }
        .au-sub { margin-top: .3rem; font-size: .78rem; line-height: 1.5; }
        .au-alert { margin-top: .9rem; padding: .6rem .75rem; font-size: .76rem; }
        .au-form { margin-top: 1.05rem; gap: .8rem; }
        .au-label { margin-bottom: .3rem; font-size: .76rem; }
        .au-input { height: 42px; font-size: .84rem; border-radius: 11px; }
        .au-btn { height: 42px; border-radius: 11px; font-size: .84rem; }
        .au-link { font-size: .78rem; margin-top: 0; }
        .au-copy { margin-top: .9rem; font-size: .7rem; }
    </style>
</head>
<body class="font-sans antialiased">
<div class="au">
    <div class="au-bg__glow au-bg__glow--a" aria-hidden="true"></div>
    <div class="au-bg__glow au-bg__glow--b" aria-hidden="true"></div>
    <div class="au-bg__motif au-bg__motif--a" aria-hidden="true"></div>
    <div class="au-bg__motif au-bg__motif--b" aria-hidden="true"></div>

    <div class="au-box">
        <div class="au-logo"><img src="{{ asset('logo-pema.webp') }}" alt="PT PEMA"></div>

        <div class="au-card">
            <div class="au-icon"><i class="fi @yield('icon', 'fi-rs-lock')"></i></div>
            <h1>@yield('heading')</h1>
            <p class="au-sub">@yield('subheading')</p>

            @if (session('status'))
                <div class="au-alert au-alert--success" role="status">
                    <i class="fi fi-rs-check-circle"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="au-alert au-alert--error" role="alert">
                    <i class="fi fi-rs-exclamation"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            @yield('content')
        </div>

        <p class="au-copy">&copy; {{ date('Y') }} PT Pembangunan Aceh (Perseroda) · Panel Admin</p>
    </div>
</div>
</body>
</html>
