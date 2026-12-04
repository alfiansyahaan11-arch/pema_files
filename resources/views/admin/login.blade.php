<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>Login - Panel Admin PT PEMA</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-straight/css/uicons-regular-straight.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
        .lg-page { min-height: 100vh; display: grid; background: #f6f8fb; }
        @media (min-width: 1024px) { .lg-page { grid-template-columns: 1.05fr 1fr; } }

        /* Panel kiri (brand) */
        .lg-brand { position: relative; overflow: hidden; display: none; flex-direction: column; justify-content: space-between; padding: 3rem 3.5rem; background: #042c57; color: #fff; }
        @media (min-width: 1024px) { .lg-brand { display: flex; } }
        .lg-brand__motif { position: absolute; right: -18%; bottom: -12%; width: 85%; aspect-ratio: 1; background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .08; pointer-events: none; animation: lgSpin 120s linear infinite; }
        .lg-brand__glow { position: absolute; width: 420px; height: 420px; border-radius: 9999px; filter: blur(90px); pointer-events: none; }
        .lg-brand__glow--a { top: -140px; left: -120px; background: rgba(10,106,201,.55); }
        .lg-brand__glow--b { bottom: -160px; right: -60px; background: rgba(212,167,58,.22); }
        @keyframes lgSpin { to { transform: rotate(360deg); } }
        .lg-brand > :not(.lg-brand__glow):not(.lg-brand__motif) { position: relative; }
        .lg-submit__in { display: inline-flex; align-items: center; gap: .6rem; }
        .lg-brand__logo { align-self: flex-start; height: 56px; width: auto; max-width: none; filter: brightness(0) invert(1); }
        .lg-brand__chip { display: inline-flex; align-items: center; gap: .45rem; padding: .4rem .85rem; border-radius: 9999px; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.16); color: #e8bf4a; font-size: .78rem; font-weight: 600; }
        .lg-brand__chip i { display: flex; font-size: 12px; }
        .lg-brand h2 { margin-top: 1.25rem; font-family: 'Plus Jakarta Sans', sans-serif; font-size: clamp(2rem, 3vw, 2.75rem); font-weight: 800; line-height: 1.15; }
        .lg-brand h2 span { background: linear-gradient(135deg, #d4a73a, #f3d27a); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .lg-brand__lead { margin-top: 1rem; max-width: 30rem; font-size: 1rem; line-height: 1.75; color: rgba(255,255,255,.7); }
        .lg-feats { display: grid; gap: .85rem; margin-top: 2.25rem; max-width: 28rem; }
        .lg-feat { display: flex; align-items: center; gap: .9rem; padding: .85rem 1rem; border-radius: 1rem; background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); }
        .lg-feat__icon { width: 40px; height: 40px; flex-shrink: 0; border-radius: 12px; background: rgba(232,191,74,.15); color: #e8bf4a; display: flex; align-items: center; justify-content: center; font-size: 16px; }
        .lg-feat__icon i { display: flex; }
        .lg-feat strong { display: block; font-size: .9rem; font-weight: 700; }
        .lg-feat div span { display: block; font-size: .78rem; color: rgba(255,255,255,.6); margin-top: .1rem; }
        .lg-brand__foot { font-size: .8rem; color: rgba(255,255,255,.5); }

        /* Panel kanan (form) */
        .lg-main { display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 2.5rem 1.25rem; }
        .lg-box { width: 100%; max-width: 26rem; }
        .lg-mlogo { display: flex; justify-content: center; margin-bottom: 2rem; }
        .lg-mlogo img { height: 56px; }
        @media (min-width: 1024px) { .lg-mlogo { display: none; } }
        .lg-card { background: #fff; border: 1px solid #eef0f3; border-radius: 1.5rem; padding: 2.25rem 2rem; box-shadow: 0 30px 60px -40px rgba(4,44,87,.45); }
        @media (min-width: 640px) { .lg-card { padding: 2.5rem 2.5rem; } }
        .lg-hello { display: inline-flex; align-items: center; gap: .4rem; font-size: .78rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: #c99a3e; }
        .lg-card h1 { margin-top: .4rem; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.75rem; font-weight: 800; color: #0f172a; }
        .lg-sub { margin-top: .35rem; font-size: .9rem; color: #64748b; }

        .lg-alert { display: flex; gap: .6rem; align-items: flex-start; margin-top: 1.5rem; padding: .8rem 1rem; border-radius: .9rem; font-size: .85rem; line-height: 1.5; }
        .lg-alert i { display: flex; margin-top: .15rem; }
        .lg-alert--ok { background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; }
        .lg-alert--err { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; }

        .lg-form { margin-top: 1.75rem; display: grid; gap: 1.15rem; }
        .lg-label { display: block; margin-bottom: .45rem; font-size: .84rem; font-weight: 600; color: #334155; }
        .lg-field { position: relative; display: flex; align-items: center; }
        .lg-field > i { position: absolute; left: 1rem; display: flex; color: #94a3b8; font-size: 15px; pointer-events: none; transition: color .2s; }
        .lg-input { width: 100%; height: 50px; padding: 0 1rem 0 2.75rem; border: 1.5px solid #e2e8f0; border-radius: 14px; background: #f8fafc; font-size: .92rem; color: #0f172a; outline: none; transition: border-color .2s, box-shadow .2s, background-color .2s; }
        .lg-input::placeholder { color: #a0aec0; }
        .lg-input:focus { border-color: #0A6AC9; background: #fff; box-shadow: 0 0 0 4px rgba(10,106,201,.12); }
        .lg-field:focus-within > i { color: #0A6AC9; }
        .lg-input.is-invalid { border-color: #fca5a5; background: #fffafa; }
        .lg-input--pw { padding-right: 3rem; }
        .lg-eye { position: absolute; right: .4rem; width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #94a3b8; transition: color .2s, background-color .2s; }
        .lg-eye:hover { color: #0A6AC9; background: #eef4fc; }
        .lg-eye svg { width: 20px; height: 20px; }
        .lg-err { display: flex; align-items: center; gap: .35rem; margin-top: .4rem; font-size: .78rem; color: #dc2626; }
        .lg-err i { display: flex; font-size: 12px; }
        .lg-caps { display: flex; align-items: center; gap: .35rem; margin-top: .4rem; font-size: .78rem; color: #b45309; }
        .lg-caps i { display: flex; font-size: 12px; }

        .lg-row { display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
        .lg-check { display: inline-flex; align-items: center; gap: .55rem; font-size: .85rem; color: #475569; cursor: pointer; user-select: none; }
        .lg-check input { width: 18px; height: 18px; border-radius: 6px; border: 1.5px solid #cbd5e1; color: #0A6AC9; cursor: pointer; }
        .lg-check input:focus { box-shadow: 0 0 0 3px rgba(10,106,201,.15); }
        .lg-link { font-size: .85rem; font-weight: 600; color: #0A6AC9; transition: color .2s; }
        .lg-link:hover { color: #042c57; text-decoration: underline; text-underline-offset: 3px; }

        .lg-submit { position: relative; display: flex; align-items: center; justify-content: center; gap: .6rem; width: 100%; height: 52px; margin-top: .35rem; border-radius: 14px; background: linear-gradient(135deg, #0A6AC9, #0857a6); color: #fff; font-size: .95rem; font-weight: 700; box-shadow: 0 16px 30px -16px rgba(10,106,201,.8); transition: box-shadow .25s, filter .25s; }
        .lg-submit:hover { filter: brightness(1.07); box-shadow: 0 20px 34px -14px rgba(10,106,201,.85); }
        .lg-submit:disabled { cursor: progress; filter: saturate(.8); }
        .lg-submit i { display: flex; font-size: 14px; transition: transform .25s; }
        .lg-submit:hover:not(:disabled) i { transform: translateX(4px); }
        .lg-spin { width: 18px; height: 18px; border-radius: 9999px; border: 2px solid rgba(255,255,255,.4); border-top-color: #fff; animation: lgSpinFast .7s linear infinite; }
        @keyframes lgSpinFast { to { transform: rotate(360deg); } }

        .lg-secure { display: flex; align-items: center; justify-content: center; gap: .45rem; margin-top: 1.5rem; padding-top: 1.25rem; border-top: 1px dashed #e8edf3; font-size: .78rem; color: #94a3b8; }
        .lg-secure i { display: flex; color: #16a34a; }
        .lg-back { display: inline-flex; align-items: center; gap: .4rem; margin-top: 1.5rem; font-size: .85rem; font-weight: 600; color: #64748b; transition: color .2s; }
        .lg-back i { display: flex; font-size: 12px; transition: transform .2s; }
        .lg-back:hover { color: #0A6AC9; }
        .lg-back:hover i { transform: translateX(-3px); }
        @media (min-width: 1024px) { .lg-copy { display: none; } }
        .lg-copy { margin-top: 1rem; font-size: .78rem; color: #94a3b8; text-align: center; }

        /* Satu layar penuh tanpa scroll */
        html, body { height: 100%; overflow: hidden; }
        .lg-page { height: 100vh; height: 100dvh; min-height: 0; overflow: hidden; }
        .lg-brand, .lg-main { min-height: 0; }
        .lg-main { padding: 1.25rem;
            background:
                radial-gradient(520px 380px at 100% 0%, rgba(10,106,201,.10), transparent 70%),
                radial-gradient(460px 340px at 0% 100%, rgba(212,167,58,.12), transparent 70%),
                radial-gradient(circle at 1px 1px, rgba(4,44,87,.07) 1px, transparent 0) 0 0 / 22px 22px,
                #f6f8fb; }
        .lg-card { position: relative; }
        .lg-card::before { content: ''; position: absolute; top: -1px; left: 2rem; right: 2rem; height: 3px; border-radius: 0 0 4px 4px; background: linear-gradient(90deg, #0A6AC9, #e8bf4a); }
        .lg-brand { padding: 2.5rem 3.5rem; }

        /* Layar pendek: rapatkan jarak supaya tetap muat satu layar */
        @media (max-height: 760px) {
            .lg-brand { padding: 2rem 3rem; }
            .lg-brand__logo { height: 46px; }
            .lg-brand h2 { margin-top: .9rem; font-size: clamp(1.7rem, 2.6vw, 2.25rem); }
            .lg-brand__lead { margin-top: .7rem; font-size: .92rem; line-height: 1.6; }
            .lg-feats { margin-top: 1.4rem; gap: .6rem; }
            .lg-feat { padding: .6rem .85rem; }
            .lg-feat__icon { width: 34px; height: 34px; font-size: 14px; }
            .lg-card { padding: 1.6rem 2rem; }
            .lg-card h1 { font-size: 1.5rem; }
            .lg-form { margin-top: 1.2rem; gap: .85rem; }
            .lg-input { height: 44px; }
            .lg-submit { height: 46px; }
            .lg-secure { margin-top: 1rem; padding-top: .9rem; }
            .lg-back { margin-top: .9rem; }
            .lg-mlogo { margin-bottom: 1rem; }
            .lg-mlogo img { height: 44px; }
            .lg-copy { margin-top: .5rem; }
        }
        @media (max-height: 620px) {
            .lg-feats, .lg-brand__lead { display: none; }
            .lg-sub, .lg-secure, .lg-copy { display: none; }
            .lg-card { padding: 1.25rem 1.6rem; }
            .lg-form { margin-top: .9rem; gap: .7rem; }
            .lg-label { margin-bottom: .3rem; }
        }

        /* ===== Latar biru penuh satu halaman ===== */
        .lg-page { position: relative; isolation: isolate; background: #042c57; }
        .lg-bg { position: absolute; inset: 0; z-index: -1; overflow: hidden; pointer-events: none;
                 background: linear-gradient(135deg, #053468 0%, #042c57 45%, #031f40 100%); }
        .lg-bg__glow { position: absolute; border-radius: 9999px; filter: blur(100px); }
        .lg-bg__glow--a { width: 520px; height: 520px; top: -180px; left: -140px; background: rgba(10,106,201,.55); }
        .lg-bg__glow--b { width: 460px; height: 460px; bottom: -200px; left: 35%; background: rgba(212,167,58,.18); }
        .lg-bg__glow--c { width: 520px; height: 520px; top: -120px; right: -160px; background: rgba(29,127,224,.35); }
        .lg-bg__motif { position: absolute; aspect-ratio: 1; background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .07; animation: lgSpin 140s linear infinite; }
        .lg-bg__motif--a { width: 62vmax; right: -14vmax; bottom: -22vmax; }
        .lg-bg__motif--b { width: 34vmax; left: -10vmax; top: -12vmax; opacity: .05; animation-direction: reverse; }
        .lg-brand { background: transparent; }
        .lg-main { background: transparent; }

        /* Papan login lebih kecil */
        .lg-box { max-width: 22.5rem; }
        .lg-card { padding: 1.75rem 1.75rem 1.5rem; border: 0; border-radius: 1.35rem; box-shadow: 0 40px 80px -30px rgba(0,0,0,.55), 0 0 0 1px rgba(255,255,255,.08); }
        @media (min-width: 640px) { .lg-card { padding: 1.9rem 2rem 1.6rem; } }
        .lg-hello { font-size: .7rem; }
        .lg-card h1 { font-size: 1.4rem; }
        .lg-sub { font-size: .82rem; }
        .lg-form { margin-top: 1.25rem; gap: .9rem; }
        .lg-label { font-size: .8rem; margin-bottom: .35rem; }
        .lg-input { height: 44px; font-size: .88rem; border-radius: 12px; }
        .lg-submit { height: 46px; border-radius: 12px; font-size: .9rem; }
        .lg-check, .lg-link { font-size: .8rem; }
        .lg-secure { margin-top: 1.1rem; padding-top: .9rem; font-size: .72rem; }

        /* Teks di luar kartu jadi terang */
        .lg-back { color: rgba(255,255,255,.75); margin-top: 1.1rem; }
        .lg-back:hover { color: #e8bf4a; }
        .lg-copy { color: rgba(255,255,255,.5); }
        .lg-mlogo img { filter: brightness(0) invert(1); }

        /* ===== Papan login bening (glass) ===== */
        .lg-card { background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.2);
                   -webkit-backdrop-filter: blur(22px) saturate(140%); backdrop-filter: blur(22px) saturate(140%);
                   box-shadow: 0 40px 80px -30px rgba(0,0,0,.55), inset 0 1px 0 rgba(255,255,255,.18); }
        .lg-card::before { opacity: .9; }
        .lg-hello { color: #e8bf4a; }
        .lg-card h1 { color: #fff; }
        .lg-sub { color: rgba(255,255,255,.68); }
        .lg-label { color: rgba(255,255,255,.85); }
        .lg-input { background: rgba(255,255,255,.08); border-color: rgba(255,255,255,.2); color: #fff; }
        .lg-input::placeholder { color: rgba(255,255,255,.45); }
        .lg-input:focus { background: rgba(255,255,255,.14); border-color: #e8bf4a; box-shadow: 0 0 0 4px rgba(232,191,74,.18); }
        .lg-input.is-invalid { background: rgba(239,68,68,.12); border-color: rgba(252,165,165,.7); }
        .lg-input:-webkit-autofill { -webkit-text-fill-color: #fff; -webkit-box-shadow: 0 0 0 1000px rgba(10,60,115,1) inset; caret-color: #fff; }
        .lg-field > i { color: rgba(255,255,255,.55); }
        .lg-field:focus-within > i { color: #e8bf4a; }
        .lg-eye { color: rgba(255,255,255,.6); }
        .lg-eye:hover { color: #fff; background: rgba(255,255,255,.12); }
        .lg-err { color: #fca5a5; }
        .lg-caps { color: #fcd34d; }
        .lg-check { color: rgba(255,255,255,.8); }
        .lg-check input[type="checkbox"] { background-color: rgba(255,255,255,.1); border-color: rgba(255,255,255,.4); color: #d4a73a; }
        .lg-check input[type="checkbox"]:checked { background-color: #d4a73a; border-color: #d4a73a; }
        .lg-link { color: #e8bf4a; }
        .lg-link:hover { color: #fff; }
        .lg-submit { background: linear-gradient(135deg, #d4a73a, #e8bf4a); color: #042c57; box-shadow: 0 16px 30px -16px rgba(232,191,74,.75); }
        .lg-submit:hover { box-shadow: 0 20px 34px -14px rgba(232,191,74,.85); }
        .lg-spin { border-color: rgba(4,44,87,.25); border-top-color: #042c57; }
        .lg-secure { border-top-color: rgba(255,255,255,.14); color: rgba(255,255,255,.55); }
        .lg-secure i { color: #4ade80; }
        .lg-alert--ok { background: rgba(34,197,94,.15); border-color: rgba(134,239,172,.4); color: #bbf7d0; }

        .lg-in { animation: lgIn .6s cubic-bezier(.2,.7,.2,1) both; }
        @keyframes lgIn { from { opacity: 0; translate: 0 16px; } to { opacity: 1; translate: 0 0; } }
    </style>
</head>
<body class="font-sans antialiased">
<div class="lg-page">
    {{-- Latar biru penuh + motif PEMA --}}
    <div class="lg-bg" aria-hidden="true">
        <div class="lg-bg__glow lg-bg__glow--a"></div>
        <div class="lg-bg__glow lg-bg__glow--b"></div>
        <div class="lg-bg__glow lg-bg__glow--c"></div>
        <div class="lg-bg__motif lg-bg__motif--a"></div>
        <div class="lg-bg__motif lg-bg__motif--b"></div>
    </div>

    {{-- Panel brand --}}
    <aside class="lg-brand">

        <img src="{{ asset('logo-pema.webp') }}" alt="PT PEMA" class="lg-brand__logo">

        <div>
            <span class="lg-brand__chip"><i class="fi fi-rs-shield-check"></i> Panel Admin</span>
            <h2>Kelola website<br><span>PT PEMA</span> dengan mudah.</h2>
            <p class="lg-brand__lead">Satu tempat untuk mengelola berita, pengumuman, laporan, galeri, dan seluruh konten website PT Pembangunan Aceh.</p>

            <div class="lg-feats">
                <div class="lg-feat">
                    <span class="lg-feat__icon"><i class="fi fi-rs-edit"></i></span>
                    <div><strong>Kelola Konten</strong><span>Berita, pengumuman, agenda, dan galeri</span></div>
                </div>
                <div class="lg-feat">
                    <span class="lg-feat__icon"><i class="fi fi-rs-document"></i></span>
                    <div><strong>Dokumen &amp; Laporan</strong><span>Publikasi laporan perusahaan secara terpusat</span></div>
                </div>
                <div class="lg-feat">
                    <span class="lg-feat__icon"><i class="fi fi-rs-lock"></i></span>
                    <div><strong>Akses Aman</strong><span>Hak akses berdasarkan peran pengguna</span></div>
                </div>
            </div>
        </div>

        <p class="lg-brand__foot">&copy; {{ date('Y') }} PT Pembangunan Aceh (Perseroda)</p>
    </aside>

    {{-- Form login --}}
    <main class="lg-main">
        <div class="lg-box lg-in">
            <div class="lg-mlogo"><img src="{{ asset('logo-pema.webp') }}" alt="PT PEMA"></div>

            <div class="lg-card">
                <span class="lg-hello">Selamat datang</span>
                <h1>Masuk ke Panel Admin</h1>
                <p class="lg-sub">Silakan masukkan email dan password akun admin Anda.</p>

                @if (session('status'))
                    <div class="lg-alert lg-alert--ok" role="status"><i class="fi fi-rs-check-circle"></i> <span>{{ session('status') }}</span></div>
                @endif

                <form method="POST" action="{{ route('admin.login') }}" class="lg-form"
                      x-data="{ show: false, caps: false, loading: false }"
                      @submit="loading = true">
                    @csrf

                    <div>
                        <label for="email" class="lg-label">Email</label>
                        <div class="lg-field">
                            <i class="fi fi-rs-envelope"></i>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                   class="lg-input @error('email') is-invalid @enderror" placeholder="nama@pema.co.id">
                        </div>
                        @error('email')
                            <p class="lg-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="lg-label">Password</label>
                        <div class="lg-field">
                            <i class="fi fi-rs-lock"></i>
                            <input id="password" :type="show ? 'text' : 'password'" type="password" name="password" required autocomplete="current-password"
                                   class="lg-input lg-input--pw @error('password') is-invalid @enderror" placeholder="Masukkan password"
                                   @keyup="caps = $event.getModifierState && $event.getModifierState('CapsLock')"
                                   @blur="caps = false">
                            <button type="button" class="lg-eye" @click="show = !show" :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'">
                                <svg x-show="!show" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="show" x-cloak fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            </button>
                        </div>
                        <p class="lg-caps" x-show="caps" x-cloak><i class="fi fi-rs-info"></i> Caps Lock sedang aktif</p>
                        @error('password')
                            <p class="lg-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lg-row">
                        <label class="lg-check">
                            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                            Ingat saya
                        </label>
                        <a href="{{ route('admin.password.request') }}" class="lg-link">Lupa password?</a>
                    </div>

                    <button type="submit" class="lg-submit" :disabled="loading">
                        <span x-show="!loading" class="lg-submit__in">Masuk <i class="fi fi-rs-arrow-right"></i></span>
                        <span x-show="loading" x-cloak class="lg-submit__in"><span class="lg-spin"></span> Memproses...</span>
                    </button>
                </form>

                <p class="lg-secure"><i class="fi fi-rs-shield-check"></i> Koneksi aman · Khusus pengguna berwenang</p>
            </div>

            <div class="text-center">
                <p class="lg-copy">&copy; {{ date('Y') }} PT PEMA. Panel Admin.</p>
            </div>
        </div>
    </main>
</div>
</body>
</html>
