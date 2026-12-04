<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Panel Admin PT PEMA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-straight/css/uicons-regular-straight.css'>
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-solid-straight/css/uicons-solid-straight.css'>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.1.12/dist/trix.css">
    <style>
        trix-editor.trix-content { min-height: 180px; max-height: 400px; overflow-y: auto; border-radius: 0.75rem; border-color: oklch(0.928 0.006 264.531); }
        trix-editor.trix-content:focus { border-color: #0A6AC9; box-shadow: 0 0 0 3px rgba(10,106,201,0.1); }
        trix-toolbar .trix-button-row { gap: 2px; }
        trix-toolbar .trix-button { border-radius: 6px !important; height: 2em !important; }
        .trix-button--icon { width: 2em !important; }
        /* ===== Transisi halaman yang halus ===== */
        @view-transition { navigation: auto; }
        ::view-transition-old(root), ::view-transition-new(root) { animation-duration: .28s; animation-timing-function: cubic-bezier(.2,.7,.2,1); }
        .adm-side { view-transition-name: adm-side; }
        header.sticky { view-transition-name: adm-topbar; }
        @keyframes admMasuk { from { opacity: 0; translate: 0 14px; } to { opacity: 1; translate: 0 0; } }
        /* fill-mode "backwards": setelah selesai, translate kembali "none" sehingga modal/posisi fixed tidak terganggu */
        .adm-page { animation: admMasuk .5s cubic-bezier(.2,.7,.2,1) backwards; transition: opacity .18s ease; }
        .adm-page > * > * { animation: admMasuk .55s cubic-bezier(.2,.7,.2,1) backwards; }
        .adm-page > * > *:nth-child(1) { animation-delay: .04s; }
        .adm-page > * > *:nth-child(2) { animation-delay: .09s; }
        .adm-page > * > *:nth-child(3) { animation-delay: .14s; }
        .adm-page > * > *:nth-child(4) { animation-delay: .19s; }
        .adm-page > * > *:nth-child(5) { animation-delay: .24s; }
        .adm-page > * > *:nth-child(n+6) { animation-delay: .28s; }
        .adm-page.is-leaving { opacity: 0; }
        /* Baris list muncul berurutan */
        .adm-page :is(.ax-row, .lx-row, .bx-row, .gx-row, .tm-row, .mx-row, .px-row, .nx-row, .pf-row, .sx-row, .db-news__item, .db-top__item) { animation: admMasuk .45s cubic-bezier(.2,.7,.2,1) backwards; }
        .adm-page :is(.ax-row, .lx-row, .bx-row, .gx-row, .tm-row, .mx-row, .px-row, .nx-row, .pf-row, .sx-row, .db-news__item, .db-top__item):nth-child(2) { animation-delay: .22s; }
        .adm-page :is(.ax-row, .lx-row, .bx-row, .gx-row, .tm-row, .mx-row, .px-row, .nx-row, .pf-row, .sx-row, .db-news__item, .db-top__item):nth-child(3) { animation-delay: .26s; }
        .adm-page :is(.ax-row, .lx-row, .bx-row, .gx-row, .tm-row, .mx-row, .px-row, .nx-row, .pf-row, .sx-row, .db-news__item, .db-top__item):nth-child(4) { animation-delay: .30s; }
        .adm-page :is(.ax-row, .lx-row, .bx-row, .gx-row, .tm-row, .mx-row, .px-row, .nx-row, .pf-row, .sx-row, .db-news__item, .db-top__item):nth-child(5) { animation-delay: .34s; }
        .adm-page :is(.ax-row, .lx-row, .bx-row, .gx-row, .tm-row, .mx-row, .px-row, .nx-row, .pf-row, .sx-row, .db-news__item, .db-top__item):nth-child(n+6) { animation-delay: .38s; }
        .adm-page :is(.ax-row, .lx-row, .bx-row, .gx-row, .tm-row, .mx-row, .px-row, .nx-row, .pf-row, .sx-row, .db-news__item, .db-top__item):nth-child(1) { animation-delay: .18s; }
        /* Semua tombol & kartu bertransisi lembut */
        .adm-page a, .adm-page button { transition-timing-function: cubic-bezier(.2,.7,.2,1); }
        .adm-item { transition: background-color .25s ease, color .25s ease, transform .25s ease; }
        .adm-item:active { transform: scale(.98); }
        @media (prefers-reduced-motion: reduce) {
            .adm-page, .adm-page * { animation: none !important; transition: none !important; }
            @view-transition { navigation: none; }
        }
        /* ===== Menu akun (kanan atas) ===== */
        .adm-usr { display: flex; align-items: center; gap: .6rem; padding: .3rem .55rem .3rem .3rem; border-radius: 14px; border: 1px solid transparent; transition: background-color .2s, border-color .2s, box-shadow .2s; }
        .adm-usr:hover, .adm-usr.is-open { background: #f8fafc; border-color: #e8edf3; }
        .adm-usr.is-open { box-shadow: 0 0 0 4px rgba(10,106,201,.08); }
        .adm-usr__txt { flex-direction: column; align-items: flex-start; line-height: 1.2; text-align: left; }
        .adm-usr__name { font-size: .84rem; font-weight: 600; color: #0f172a; max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .adm-usr__mail { font-size: .72rem; color: #94a3b8; max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .adm-usr__chev { display: flex; font-size: 16px; color: #94a3b8; transition: transform .25s; }
        .adm-usr.is-open .adm-usr__chev { transform: rotate(180deg); color: #0A6AC9; }

        .adm-dd { position: absolute; right: 0; top: calc(100% + .6rem); z-index: 50; width: 300px; overflow: hidden; background: #fff; border: 1px solid #eef0f3; border-radius: 1.2rem; box-shadow: 0 30px 60px -24px rgba(4,44,87,.35), 0 8px 18px -10px rgba(15,23,42,.12); transform-origin: top right; }
        .adm-dd i.fi { display: inline-flex; line-height: 1; }
        .adm-dd__head { position: relative; overflow: hidden; isolation: isolate; display: flex; align-items: center; gap: .85rem; padding: 1.1rem 1.15rem; background: linear-gradient(135deg, #053468 0%, #042c57 60%, #031f40 100%); color: #fff; }
        .adm-dd__head::before { content: ''; position: absolute; z-index: -1; right: -40px; top: -40px; width: 150px; aspect-ratio: 1; background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .14; }
        .adm-dd__head > :first-child { box-shadow: 0 0 0 3px rgba(255,255,255,.25); border-radius: 9999px; }
        .adm-dd__name { font-size: .92rem; font-weight: 700; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .adm-dd__mail { font-size: .74rem; color: rgba(255,255,255,.65); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .adm-dd__role { display: inline-flex; align-items: center; gap: .3rem; margin-top: .4rem; padding: .15rem .55rem; border-radius: 9999px; background: rgba(232,191,74,.18); color: #f3d27a; font-size: .66rem; font-weight: 700; }
        .adm-dd__role i { font-size: 10px; }
        .adm-dd__list { padding: .45rem; }
        .adm-dd__item { display: flex; align-items: center; gap: .75rem; padding: .6rem .65rem; border-radius: 12px; transition: background-color .2s; }
        .adm-dd__item:hover { background: #f8fafc; }
        .adm-dd__icon { --c: #0A6AC9; --cs: #eef4fc; width: 36px; height: 36px; flex-shrink: 0; border-radius: 11px; background: var(--cs); color: var(--c); display: flex; align-items: center; justify-content: center; font-size: 15px; transition: background-color .2s, color .2s; }
        .adm-dd__item:hover .adm-dd__icon { background: var(--c); color: #fff; }
        .adm-dd__txt { flex: 1; min-width: 0; display: flex; flex-direction: column; }
        .adm-dd__txt strong { font-size: .84rem; font-weight: 600; color: #0f172a; }
        .adm-dd__txt small { font-size: .7rem; color: #94a3b8; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .adm-dd__go { font-size: 14px; color: #cbd5e1; transition: transform .2s, color .2s; }
        .adm-dd__item:hover .adm-dd__go { color: #0A6AC9; transform: translateX(2px); }
        .adm-dd__foot { padding: .45rem; border-top: 1px solid #f1f5f9; }
        .adm-dd__logout { width: 100%; display: flex; align-items: center; justify-content: center; gap: .45rem; height: 40px; border-radius: 11px; background: #fef2f2; color: #dc2626; font-size: .84rem; font-weight: 600; transition: background-color .2s, color .2s; }
        .adm-dd__logout:hover { background: #dc2626; color: #fff; }
        @media (max-width: 480px) { .adm-dd { width: calc(100vw - 2rem); right: -.5rem; } }

        /* Versi lebih kecil & bening (kaca) */
        .adm-dd { width: 252px; border-radius: 1rem; background: rgba(255,255,255,.9); border-color: rgba(255,255,255,.6);
                  -webkit-backdrop-filter: blur(24px) saturate(170%); backdrop-filter: blur(24px) saturate(170%);
                  box-shadow: 0 24px 48px -22px rgba(4,44,87,.4), inset 0 1px 0 rgba(255,255,255,.7); }
        .adm-dd__head { gap: .65rem; padding: .8rem .9rem; background: linear-gradient(135deg, rgba(5,52,104,.93), rgba(3,31,64,.93)); }
        .adm-dd__head::before { width: 110px; right: -30px; top: -30px; }
        .adm-dd__head > :first-child { transform: scale(.82); transform-origin: left center; margin-right: -.4rem; }
        .adm-dd__name { font-size: .82rem; }
        .adm-dd__mail { font-size: .68rem; }
        .adm-dd__role { margin-top: .25rem; padding: .1rem .45rem; font-size: .6rem; }
        .adm-dd__list { padding: .3rem; }
        .adm-dd__item { gap: .6rem; padding: .45rem .5rem; border-radius: 10px; }
        .adm-dd__item:hover { background: rgba(255,255,255,.75); }
        .adm-dd__icon { width: 30px; height: 30px; border-radius: 9px; font-size: 13px; }
        .adm-dd__txt strong { font-size: .78rem; }
        .adm-dd__txt small { font-size: .64rem; }
        .adm-dd__go { font-size: 12px; }
        .adm-dd__foot { padding: .3rem; border-top-color: rgba(226,232,240,.6); }
        .adm-dd__logout { height: 34px; border-radius: 9px; font-size: .78rem; background: rgba(254,226,226,.6); }
    </style>
    <style>
        /* Titik status online pada avatar pengguna */
        .avatar-dot-online { animation: avatar-online-pulse 2s infinite; }
        @keyframes avatar-online-pulse { 0% { box-shadow: 0 0 0 0 rgba(34,197,94,.55); } 70% { box-shadow: 0 0 0 6px rgba(34,197,94,0); } 100% { box-shadow: 0 0 0 0 rgba(34,197,94,0); } }

        /* ===== Sidebar admin ===== */
        .adm-side { overflow: hidden; }
        .adm-nav { overflow-y: auto; overscroll-behavior: contain; scrollbar-width: thin; scrollbar-color: transparent transparent; }
        .adm-nav:hover { scrollbar-color: #d6dde7 transparent; }
        .adm-nav::-webkit-scrollbar { width: 6px; }
        .adm-nav::-webkit-scrollbar-button { display: none; height: 0; }
        .adm-nav::-webkit-scrollbar-thumb { background: transparent; border-radius: 9999px; }
        .adm-nav:hover::-webkit-scrollbar-thumb { background: #d6dde7; }
        .adm-overlay { background: rgba(4,20,40,.45); -webkit-backdrop-filter: blur(3px); backdrop-filter: blur(3px); }

        /* ===== Tema sidebar biru PEMA ===== */
        .adm-side { background: linear-gradient(180deg, #053468 0%, #042c57 55%, #031f40 100%) !important; border-right: 0 !important; box-shadow: 8px 0 30px -18px rgba(4,20,40,.5) !important; isolation: isolate; }
        .adm-side::before { content: ''; position: absolute; z-index: -1; right: -90px; bottom: 40px; width: 280px; aspect-ratio: 1; background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .06; pointer-events: none; }
        .adm-side::after { content: ''; position: absolute; z-index: -1; left: -80px; top: -80px; width: 240px; height: 240px; border-radius: 9999px; background: rgba(10,106,201,.45); filter: blur(70px); pointer-events: none; }
        .adm-side__head { border-bottom: 1px solid rgba(255,255,255,.08) !important; }
        .adm-side__head img { filter: brightness(0) invert(1); }
        .adm-side__close { color: rgba(255,255,255,.7) !important; background: rgba(255,255,255,.08) !important; }
        .adm-side__close:hover { background: rgba(255,255,255,.16) !important; color: #fff !important; }

        .adm-nav { padding: .85rem .75rem 1rem !important; scrollbar-width: none;
                   -webkit-mask-image: linear-gradient(180deg, transparent 0, #000 14px, #000 calc(100% - 18px), transparent 100%);
                   mask-image: linear-gradient(180deg, transparent 0, #000 14px, #000 calc(100% - 18px), transparent 100%); }
        .adm-nav::-webkit-scrollbar { display: none; }
        .adm-nav > * + * { margin-top: 2px !important; }

        .adm-label { padding: 1.15rem .85rem .45rem; font-size: 10.5px; font-weight: 600; letter-spacing: .12em; text-transform: uppercase; color: rgba(255,255,255,.38); }

        .adm-item { position: relative; display: flex; align-items: center; gap: .75rem; padding: .62rem .75rem; border-radius: 12px; font-size: .86rem; font-weight: 500; color: rgba(255,255,255,.72); transition: background-color .2s, color .2s; }
        .adm-item__icon { width: 32px; height: 32px; flex-shrink: 0; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 15px; color: rgba(255,255,255,.6); transition: background-color .2s, color .2s; }
        .adm-item__icon i { display: flex; }
        .adm-item__label { flex: 1; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .adm-item:hover { background: rgba(255,255,255,.07); color: #fff; }
        .adm-item:hover .adm-item__icon { color: #fff; }
        .adm-item.is-active { background: linear-gradient(90deg, rgba(255,255,255,.16), rgba(255,255,255,.06)); color: #fff; font-weight: 600; box-shadow: inset 0 0 0 1px rgba(255,255,255,.08); }
        .adm-item.is-active::before { content: ''; position: absolute; left: -.75rem; top: 50%; width: 4px; height: 22px; margin-top: -11px; border-radius: 0 4px 4px 0; background: #e8bf4a; box-shadow: 0 0 12px rgba(232,191,74,.6); }
        .adm-item.is-active .adm-item__icon { background: linear-gradient(135deg, #d4a73a, #e8bf4a); color: #042c57; box-shadow: 0 6px 14px -6px rgba(232,191,74,.7); }
        .adm-item__badge { min-width: 20px; height: 20px; padding: 0 6px; border-radius: 9999px; background: #ef4444; color: #fff; font-size: 11px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; }
        .adm-item__ext { font-size: 11px; color: rgba(255,255,255,.35); display: flex; }

        .adm-foot { flex-shrink: 0; padding: .75rem; border-top: 1px solid rgba(255,255,255,.08); }
        .adm-user { display: flex; align-items: center; gap: .7rem; padding: .6rem .7rem; border-radius: 14px; background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.1); transition: background-color .2s, border-color .2s; }
        .adm-user:hover { background: rgba(255,255,255,.12); border-color: rgba(255,255,255,.18); }
        .adm-user__info { flex: 1; min-width: 0; display: flex; flex-direction: column; }
        .adm-user__name { font-size: .82rem; font-weight: 600; color: #fff; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .adm-user__mail { font-size: .7rem; color: rgba(255,255,255,.55); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .adm-user__go { display: flex; font-size: 14px; color: rgba(255,255,255,.45); transition: transform .4s, color .2s; }
        .adm-user:hover .adm-user__go { color: #e8bf4a; transform: rotate(90deg); }

        /* Desktop: sidebar langsung tampil tanpa menunggu JavaScript (tidak berkedip) */
        @media (min-width: 1024px) { aside.adm-side[x-cloak] { display: flex !important; } }
        .adm-content { transition: padding-left .3s ease; }

        @media (max-width: 1023px) {
            .adm-side { width: min(84vw, 300px) !important; border-radius: 0 1.5rem 1.5rem 0; border-right: 0 !important; box-shadow: 0 30px 60px -20px rgba(4,20,40,.45) !important; }
            .adm-side__head { height: 4.25rem !important; padding: 0 1.1rem 0 1.25rem !important; }
            .adm-side__close { width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border-radius: 12px; }
            .adm-nav { padding: .75rem .85rem 1rem !important; scrollbar-width: none; }
            .adm-nav::-webkit-scrollbar { display: none; }
            .adm-nav > a { padding-top: .7rem !important; padding-bottom: .7rem !important; }
            .adm-topbar__title { display: block !important; font-weight: 600 !important; color: #0f172a !important; }
        }
    </style>
    @stack('styles')
</head>
<body x-data="{ sidebarOpen: true, mobileSidebar: false }"
      x-init="sidebarOpen = window.innerWidth >= 1024;
              window.addEventListener('resize', () => { if (window.innerWidth >= 1024) mobileSidebar = false; });"
      x-effect="document.documentElement.style.overflow = mobileSidebar ? 'hidden' : ''"
      @keydown.escape.window="mobileSidebar = false"
      class="font-sans antialiased bg-gray-50 min-h-screen">

    <!-- Sidebar Overlay (mobile) -->
    <div x-show="mobileSidebar" x-cloak
         @@click="mobileSidebar = false"
         class="adm-overlay fixed inset-0 z-40 lg:hidden"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"></div>

    <!-- Sidebar -->
    <aside x-show="sidebarOpen || mobileSidebar"
           x-transition:enter="transition ease-out duration-300"
           x-transition:enter-start="-translate-x-full"
           x-transition:enter-end="translate-x-0"
           x-transition:leave="transition ease-in duration-200"
           x-transition:leave-start="translate-x-0"
           x-transition:leave-end="-translate-x-full"
           class="adm-side fixed top-0 left-0 z-50 h-full w-64 bg-white border-r border-gray-100 shadow-sm flex flex-col"
           x-cloak>

        <!-- Logo & Close -->
        <div class="adm-side__head h-16 flex items-center justify-between px-5 border-b border-gray-100 flex-shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <img src="{{ asset('logo-pema.webp') }}" alt="PT PEMA" class="h-9 w-auto">
            </a>
            <button @@click="mobileSidebar = false" class="adm-side__close lg:hidden p-2 rounded-lg text-gray-400 hover:text-pema-500 hover:bg-pema-50 transition-all" aria-label="Tutup menu">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

                <!-- Navigation -->
        <nav class="adm-nav p-3 space-y-1 flex-1 min-h-0">
            <x-admin.sidebar-item icon="fi fi-rs-home" href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.dashboard')" label="Dashboard" />

            <!-- Layanan PPID -->
            <div class="adm-label">Layanan PPID</div>
            <x-admin.sidebar-item icon="fi fi-rs-chart-pie" href="{{ route('ppid.dashboard') }}" :active="request()->routeIs('ppid.dashboard')" label="Dashboard PPID" target="_blank" />
            {{-- Menu layanan PPID hanya muncul di area Dashboard PPID (route ppid.*), tidak di dashboard website --}}
            @if (request()->routeIs('ppid.*'))
            <x-admin.sidebar-item icon="fi fi-rs-users" href="{{ route('ppid.akun.index') }}" :active="request()->routeIs('ppid.akun.*', 'ppid.pengguna.show')" label="Daftar Pemohon" />
            <x-admin.sidebar-item icon="fi fi-rs-id-badge" href="{{ route('ppid.pengguna.index') }}" :active="request()->routeIs('ppid.pengguna.index', 'ppid.pemohon.*')" label="Pemohon Informasi" :badge="rescue(fn () => \App\Models\PpidPermohonan::whereCurrentStatus('disubmit')->count(), 0, false)" />
            <x-admin.sidebar-item icon="fi fi-rs-scale" href="{{ route('ppid.keberatan.index') }}" :active="request()->routeIs('ppid.keberatan.*')" label="Keberatan" :badge="rescue(fn () => \App\Models\PpidKeberatan::whereCurrentStatus('disubmit')->count(), 0, false)" />
            @endif


            @unless(request()->routeIs('ppid.*'))
            <!-- Manajemen Sistem -->
            @role('admin|super_admin')
            <div class="adm-label">Manajemen Sistem</div>
            <x-admin.sidebar-item icon="fi fi-rs-users" href="{{ route('admin.users.index') }}" :active="request()->routeIs('admin.users.*')" label="Pengguna" />
            @endrole

            <!-- Profil & Organisasi -->
            <div class="adm-label">Profil & Organisasi</div>
            <x-admin.sidebar-item icon="fi fi-rs-building" href="{{ route('admin.profil.index') }}" :active="request()->routeIs('admin.profil.*')" label="Profil Perusahaan" />
            <x-admin.sidebar-item icon="fi fi-rs-users" href="{{ route('admin.team.index') }}" :active="request()->routeIs('admin.team.*')" label="Direksi & Komisaris" />
            <x-admin.sidebar-item icon="fi fi-rs-handshake" href="{{ route('admin.mitra.index') }}" :active="request()->routeIs('admin.mitra.*')" label="Mitra Kerja" />
            <x-admin.sidebar-item icon="fi fi-rs-shopping-bag" href="{{ route('admin.produk.index') }}" :active="request()->routeIs('admin.produk.*')" label="Produk Vendor" />

            <!-- Konten -->
            <div class="adm-label">Konten</div>
            <x-admin.sidebar-item icon="fi fi-rs-newspaper" href="{{ route('admin.berita.index') }}" :active="request()->routeIs('admin.berita.*')" label="Berita" />
            <x-admin.sidebar-item icon="fi fi-rs-megaphone" href="{{ route('admin.pengumuman.index') }}" :active="request()->routeIs('admin.pengumuman.*')" label="Pengumuman" />

            <!-- Media & Portofolio -->
            <div class="adm-label">Media & Portofolio</div>
            <x-admin.sidebar-item icon="fi fi-rs-images" href="{{ route('admin.galeri.index') }}" :active="request()->routeIs('admin.galeri.*')" label="Galeri Foto" />
            <x-admin.sidebar-item icon="fi fi-rs-sliders-v" href="{{ route('admin.banner.index') }}" :active="request()->routeIs('admin.banner.*')" label="Banner Halaman Depan" />
            <x-admin.sidebar-item icon="fi fi-rs-briefcase" href="{{ route('admin.bisnis.index') }}" :active="request()->routeIs('admin.bisnis.*')" label="Bidang Bisnis" />

            <!-- Informasi -->
            <div class="adm-label">Informasi</div>
            <x-admin.sidebar-item icon="fi fi-rs-document" href="{{ route('admin.laporan.index') }}" :active="request()->routeIs('admin.laporan.*')" label="Laporan" />
            <x-admin.sidebar-item icon="fi fi-rs-calendar" href="{{ route('admin.agenda.index') }}" :active="request()->routeIs('admin.agenda.*')" label="Agenda" />

            <!-- Komunikasi -->
            <div class="adm-label">Komunikasi</div>
            <x-admin.sidebar-item icon="fi fi-rs-stats" href="{{ route('admin.statistik.index') }}" :active="request()->routeIs('admin.statistik.*')" label="Statistik Beranda" />

            <!-- Settings -->
            @role('admin|super_admin')
            <div class="adm-label">Sistem</div>
            <x-admin.sidebar-item icon="fi fi-rs-settings" href="{{ route('admin.settings.index') }}" :active="request()->routeIs('admin.settings.*')" label="Pengaturan" />
            @endrole
            @endunless
        </nav>

        <!-- Bottom Profile Card -->
        <div class="adm-foot">
            <a href="{{ route('admin.profile.edit') }}" class="adm-user">
                <x-admin.avatar :user="Auth::user()" size="38" :online="true" />
                <span class="adm-user__info">
                    <span class="adm-user__name">{{ Auth::user()->name ?? 'Admin' }}</span>
                    <span class="adm-user__mail">{{ Auth::user()->email }}</span>
                </span>
                <i class="fi fi-rs-settings adm-user__go"></i>
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="adm-content lg:pl-64" :style="sidebarOpen ? '' : 'padding-left: 0'">
        <!-- Top Bar -->
        <header class="sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-gray-100">
            <div class="flex items-center justify-between h-16 px-4 lg:px-6">
                <div class="flex items-center gap-3">
                    <button @@click="sidebarOpen = !sidebarOpen" class="hidden lg:flex p-2 rounded-lg text-gray-500 hover:text-pema-500 hover:bg-pema-50 transition-all">
                        <i class="fi fi-rs-bars-staggered"></i>
                    </button>
                    <button @@click="mobileSidebar = true" class="lg:hidden p-2 rounded-lg text-gray-500 hover:text-pema-500 hover:bg-pema-50 transition-all">
                        <i class="fi fi-rs-bars-staggered"></i>
                    </button>
                    <h2 class="adm-topbar__title text-sm font-medium text-gray-700 hidden sm:block">@yield('page_title', 'Dashboard')</h2>
                </div>

                <div x-data="{ open: false }" class="relative" @keydown.escape.window="open = false" @click.outside="open = false">
                    <button type="button" @click="open = !open" class="adm-usr" :class="open && 'is-open'" :aria-expanded="open.toString()">
                        {{-- Foto profil (atau huruf depan) + tanda online akun yang sedang login --}}
                        <x-admin.avatar :user="Auth::user()" size="34" :online="true" />
                        <span class="adm-usr__txt hidden sm:flex">
                            <span class="adm-usr__name">{{ Auth::user()->name ?? 'Admin' }}</span>
                            <span class="adm-usr__mail">{{ Auth::user()->email }}</span>
                        </span>
                        <i class="fi fi-rs-angle-small-down adm-usr__chev"></i>
                    </button>

                    <div x-show="open" x-cloak class="adm-dd"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                         x-transition:leave-end="opacity-0 -translate-y-2 scale-95">
                        <div class="adm-dd__head">
                            <x-admin.avatar :user="Auth::user()" size="46" />
                            <div class="min-w-0">
                                <p class="adm-dd__name">{{ Auth::user()->name ?? 'Admin' }}</p>
                                <p class="adm-dd__mail">{{ Auth::user()->email }}</p>
                                <span class="adm-dd__role"><i class="fi fi-rs-shield-check"></i> {{ rescue(fn () => ucwords(str_replace('_', ' ', Auth::user()->getRoleNames()->first() ?? 'Admin')), 'Admin', false) }}</span>
                            </div>
                        </div>
                        <div class="adm-dd__list">
                            <a href="{{ route('admin.profile.edit') }}" class="adm-dd__item">
                                <span class="adm-dd__icon"><i class="fi fi-rs-user-pen"></i></span>
                                <span class="adm-dd__txt"><strong>Edit Profil &amp; Foto</strong><small>Ubah nama, email, foto & password</small></span>
                                <i class="fi fi-rs-angle-small-right adm-dd__go"></i>
                            </a>
                            <a href="{{ route('beranda') }}" target="_blank" rel="noopener" class="adm-dd__item">
                                <span class="adm-dd__icon" style="--c:#16a34a; --cs:#ecfdf5"><i class="fi fi-rs-globe"></i></span>
                                <span class="adm-dd__txt"><strong>Lihat Website</strong><small>Buka website PT PEMA di tab baru</small></span>
                                <i class="fi fi-rs-arrow-up-right adm-dd__go"></i>
                            </a>
                        </div>
                        <form method="POST" action="{{ route('admin.logout') }}" class="adm-dd__foot">
                            @csrf
                            <button type="submit" class="adm-dd__logout"><i class="fi fi-rs-sign-out-alt"></i> Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="p-4 lg:p-6">
            <!-- Toast Notification -->
            <div x-data="{ show: false, type: 'success', title: '', message: '' }"
                 x-init="
                     @if(session('success'))
                         type = 'success'; title = 'Berhasil'; message = '{{ session('success') }}'; show = true; setTimeout(() => show = false, 5000);
                     @elseif(session('error'))
                         type = 'error'; title = 'Gagal'; message = '{{ session('error') }}'; show = true; setTimeout(() => show = false, 5000);
                     @endif
                  "
                 x-show="show"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-x-8"
                 x-transition:enter-end="opacity-100 translate-x-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-x-0"
                 x-transition:leave-end="opacity-0 translate-x-8"
                 @click="show = false"
                 class="fixed top-20 right-4 lg:right-6 z-[60] cursor-pointer max-w-lg"
                 x-cloak>
                <div :class="type === 'success' ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200'"
                     class="rounded-2xl p-4 border shadow-lg flex items-start gap-3">
                    <i :class="type === 'success' ? 'fi fi-rs-check-circle text-green-500' : 'fi fi-rs-exclamation text-red-500'"
                       class="text-lg flex-shrink-0 mt-0.5"></i>
                    <div>
                        <h4 :class="type === 'success' ? 'text-green-900' : 'text-red-900'"
                            class="font-semibold text-sm" x-text="title"></h4>
                        <p :class="type === 'success' ? 'text-green-700' : 'text-red-700'"
                           class="text-sm mt-0.5" x-text="message"></p>
                    </div>
                </div>
            </div>
            <div class="adm-page" id="admPage">
                @yield('content')
            </div>
        </main>

       
    <script type="text/javascript" src="https://unpkg.com/trix@2.1.12/dist/trix.umd.min.js"></script>
    <script>
        // Auto-scroll sidebar to active item
        document.addEventListener('DOMContentLoaded', function() {
            // Gulir HANYA daftar menu sidebar ke menu aktif (bukan seluruh halaman)
            const nav = document.querySelector('aside nav.adm-nav');
            const activeItem = nav && nav.querySelector('.adm-item.is-active');
            if (activeItem) {
                const target = (activeItem.offsetTop - nav.offsetTop) - nav.clientHeight / 2 + activeItem.offsetHeight / 2;
                nav.scrollTop = Math.max(0, target);
            }
        });
    </script>
    <script>
        // Transisi halus saat berpindah menu: konten memudar sebelum halaman baru dimuat,
        // dan halaman tujuan di-prefetch saat kursor diarahkan ke menu.
        (function () {
            const page = document.getElementById('admPage');
            const vtNative = 'onpagereveal' in window; // browser dengan View Transition antarhalaman
            const prefetched = new Set();
            const bolehDipakai = (a, e) => a && a.href && !a.target && !a.hasAttribute('download')
                && a.origin === location.origin
                && !(e && (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0))
                && (a.getAttribute('href') || '').charAt(0) !== '#';

            document.addEventListener('mouseover', function (e) {
                const a = e.target.closest('aside a, .adm-page a');
                if (!bolehDipakai(a) || prefetched.has(a.href) || a.href === location.href) return;
                prefetched.add(a.href);
                const l = document.createElement('link');
                l.rel = 'prefetch';
                l.href = a.href;
                document.head.appendChild(l);
            }, { passive: true });

            document.addEventListener('click', function (e) {
                const a = e.target.closest('a');
                if (e.defaultPrevented || !page || vtNative || !bolehDipakai(a, e) || a.href === location.href) return;
                e.preventDefault();
                page.classList.add('is-leaving');
                setTimeout(function () { location.href = a.href; }, 160);
            });

            // Kembali lewat tombol Back: pastikan konten tidak tertinggal transparan
            window.addEventListener('pageshow', function () { if (page) page.classList.remove('is-leaving'); });
        })();
    </script>
    @stack('scripts')
</body>
</html>
