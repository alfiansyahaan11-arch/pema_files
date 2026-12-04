@php
    $produkLink = \App\Models\Setting::getValue('produk_link', 'https://ipro.pema.co.id');
    $PPIDLink = \App\Models\Setting::getValue('ppid_link', 'https://eppid.pema.co.id/');

    // Struktur menu: satu sumber untuk tampilan desktop & mobile
    $menu = [
        ['label' => 'Beranda', 'url' => route('beranda'), 'aktif' => request()->routeIs('beranda')],
        ['label' => 'Profil', 'key' => 'profil', 'aktif' => request()->routeIs('profil', 'direksi.*'), 'items' => [
            ['Visi dan Misi',       route('profil') . '#visi-misi',   'fi-rs-bullseye-arrow', 'Arah & tujuan perusahaan'],
            ['Sambutan Dirut',      route('profil') . '#sambutan',    'fi-rs-comment-alt',    'Pesan Direktur Utama'],
            ['Sejarah PT PEMA',     route('profil') . '#sejarah',     'fi-rs-time-past',      'Perjalanan perusahaan'],
            ['Stakeholder',         route('profil') . '#stakeholder', 'fi-rs-users-alt',      'Pemegang saham'],
            ['Direksi & Komisaris', route('profil') . '#direksi',     'fi-rs-users',          'Jajaran manajemen'],
        ]],
        ['label' => 'Bisnis', 'key' => 'bisnis', 'aktif' => request()->routeIs('bisnis', 'bisnis.*'), 'items' => [
            ['Migas & EBTKE',      route('bisnis.category', 'migas'),        'fi-rs-gas-pump',  'Minyak, gas & energi baru'],
            ['Agroindustri',       route('bisnis.category', 'agroindustri'), 'fi-rs-seedling',  'Pertanian & perkebunan'],
            ['Jasa & Perdagangan', route('bisnis.category', 'jasa'),         'fi-rs-handshake', 'Layanan & niaga'],
        ]],
        ['label' => 'Produk', 'url' => $produkLink, 'luar' => true],
        ['label' => 'Media', 'key' => 'media', 'aktif' => request()->routeIs('berita.*', 'pengumuman.*', 'galeri', 'laporan', 'laporan.*', 'agenda'), 'items' => [
            ['Berita',      route('berita.index'),     'fi-rs-newspaper', 'Kabar terbaru PT PEMA'],
            ['Pengumuman',  route('pengumuman.index'), 'fi-rs-megaphone', 'Informasi resmi'],
            ['Galeri PEMA', route('galeri'),           'fi-rs-picture',   'Dokumentasi kegiatan'],
            ['Laporan',     route('laporan'),          'fi-rs-document',  'Laporan perusahaan'],
            ['Agenda',      route('agenda'),           'fi-rs-calendar',  'Jadwal kegiatan'],
        ]],
        ['label' => 'Karir', 'url' => route('karir'), 'aktif' => request()->routeIs('karir', 'karir.*')],
        ['label' => 'Kerjasama', 'key' => 'kerjasama', 'aktif' => request()->routeIs('kerjasama', 'vendor'), 'items' => [
            ['Mitra',  route('kerjasama'), 'fi-rs-handshake', 'Mitra kerja sama PEMA'],
            ['Vendor', route('vendor'),    'fi-rs-shop',      'Produk & registrasi vendor'],
        ]],
        ['label' => 'PPID', 'url' => $PPIDLink, 'luar' => true],
    ];
@endphp

<nav x-data="{ mobileOpen: false, openDropdown: null, scrolled: false }"
     x-init="scrolled = window.scrollY > 10"
     @scroll.window="scrolled = window.scrollY > 10"
     @keydown.escape.window="openDropdown = null; mobileOpen = false"
     class="nv" :class="scrolled && 'is-scrolled'"
     @click.outside="openDropdown = null">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">

            <!-- Logo -->
            <a href="{{ route('beranda') }}" class="flex items-center flex-shrink-0">
                <img src="{{ asset('logo-pema.webp') }}" alt="PT PEMA" class="h-16 w-auto">
            </a>

            <!-- Desktop Navigation -->
            <div class="hidden lg:flex items-center gap-3">
                <div class="nv-bar">
                    @foreach($menu as $m)
                        @if(isset($m['items']))
                            <div class="relative" @mouseenter="openDropdown = '{{ $m['key'] }}'" @mouseleave="openDropdown = null">
                                <button type="button" class="nv-link {{ $m['aktif'] ? 'is-active' : '' }}"
                                        :class="openDropdown === '{{ $m['key'] }}' && 'is-open'"
                                        @click="openDropdown = openDropdown === '{{ $m['key'] }}' ? null : '{{ $m['key'] }}'"
                                        :aria-expanded="openDropdown === '{{ $m['key'] }}'">
                                    {{ $m['label'] }}
                                    <i class="fi fi-rs-angle-small-down nv-caret"></i>
                                </button>
                                <div x-show="openDropdown === '{{ $m['key'] }}'" x-cloak class="nv-drop"
                                     x-transition:enter="transition ease-out duration-200"
                                     x-transition:enter-start="opacity-0 translate-y-2"
                                     x-transition:enter-end="opacity-100 translate-y-0"
                                     x-transition:leave="transition ease-in duration-150"
                                     x-transition:leave-start="opacity-100 translate-y-0"
                                     x-transition:leave-end="opacity-0 translate-y-1">
                                    <div class="nv-drop__panel">
                                        @foreach($m['items'] as [$label, $url, $icon, $desc])
                                            <a href="{{ $url }}" class="nv-item">
                                                <span class="nv-item__icon"><i class="fi {{ $icon }}"></i></span>
                                                <span class="min-w-0">
                                                    <span class="nv-item__label">{{ $label }}</span>
                                                    <span class="nv-item__desc">{{ $desc }}</span>
                                                </span>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @else
                            <a href="{{ $m['url'] }}" @if(! empty($m['luar'])) target="_blank" rel="noopener" @endif
                               class="nv-link {{ ! empty($m['aktif']) ? 'is-active' : '' }}">
                                {{ $m['label'] }}
                                @if(! empty($m['luar']))<i class="fi fi-rs-arrow-up-right-from-square nv-ext"></i>@endif
                            </a>
                        @endif
                    @endforeach
                </div>

                <!-- Kontak sebagai tombol utama -->
                <a href="{{ route('kontak') }}" class="nv-cta {{ request()->routeIs('kontak') ? 'is-active' : '' }}">
                    <i class="fi fi-rs-envelope"></i> Kontak
                </a>
            </div>

            <!-- Mobile menu button -->
            <button @click="mobileOpen = !mobileOpen" type="button" class="nv-burger lg:hidden" :class="mobileOpen && 'is-open'" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation -->
    <div x-show="mobileOpen" x-cloak class="nv-mobile lg:hidden"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-3"
         x-transition:enter-end="opacity-100 translate-y-0">
        <div class="max-w-7xl mx-auto px-4 py-4 space-y-1 max-h-[80vh] overflow-y-auto">
            @foreach($menu as $m)
                @if(isset($m['items']))
                    <div x-data="{ open: {{ $m['aktif'] ? 'true' : 'false' }} }">
                        <button type="button" @click="open = !open" class="nv-m-link {{ $m['aktif'] ? 'is-active' : '' }}">
                            {{ $m['label'] }}
                            <i class="fi fi-rs-angle-small-down nv-caret" :class="open && 'rotate-180'"></i>
                        </button>
                        <div x-show="open" x-cloak x-transition.opacity class="nv-m-sub">
                            @foreach($m['items'] as [$label, $url, $icon])
                                <a href="{{ $url }}" @click="mobileOpen = false" class="nv-m-item"><i class="fi {{ $icon }}"></i> {{ $label }}</a>
                            @endforeach
                        </div>
                    </div>
                @else
                    <a href="{{ $m['url'] }}" @if(! empty($m['luar'])) target="_blank" rel="noopener" @endif class="nv-m-link {{ ! empty($m['aktif']) ? 'is-active' : '' }}">
                        {{ $m['label'] }}
                        @if(! empty($m['luar']))<i class="fi fi-rs-arrow-up-right-from-square nv-ext"></i>@endif
                    </a>
                @endif
            @endforeach
            <a href="{{ route('kontak') }}" class="nv-cta nv-cta--block"><i class="fi fi-rs-envelope"></i> Kontak Kami</a>
        </div>
    </div>
</nav>

<style>
    /* ---------- Navbar ---------- */
    .nv { position: fixed; top: 0; left: 0; right: 0; z-index: 50; background: rgba(255,255,255,.97); -webkit-backdrop-filter: blur(14px) saturate(1.4); backdrop-filter: blur(14px) saturate(1.4); border-bottom: 1px solid rgba(226,232,240,.7); transition: background-color .3s, box-shadow .3s, border-color .3s; }
    .nv.is-scrolled { background: rgba(255,255,255,.98); border-color: transparent; box-shadow: 0 10px 30px -18px rgba(4,44,87,.35); }

    /* Kelompok menu dalam satu "pil" */
    .nv-bar { display: flex; align-items: center; gap: 2px; padding: 4px; border-radius: 14px; background: #f4f7fb; border: 1px solid #e8eef6; }
    .nv-link { position: relative; display: inline-flex; align-items: center; gap: .3rem; height: 38px; padding: 0 .8rem; border-radius: 10px; font-size: .86rem; font-weight: 600; color: #475569; white-space: nowrap; transition: color .2s, background-color .2s, box-shadow .2s; }
    .nv-link:hover, .nv-link.is-open { color: #0A6AC9; background: #fff; box-shadow: 0 1px 3px rgba(16,24,40,.08); }
    .nv-link.is-active { color: #0A6AC9; background: #fff; box-shadow: 0 1px 3px rgba(16,24,40,.1); }
    .nv-link.is-active::after { content: ''; position: absolute; left: 50%; bottom: 4px; width: 16px; height: 3px; margin-left: -8px; border-radius: 9999px; background: linear-gradient(90deg, #d4a73a, #e8bf4a); }
    .nv-caret { display: flex; font-size: 13px; transition: transform .25s cubic-bezier(.25,1,.5,1); }
    .nv-link.is-open .nv-caret { transform: rotate(180deg); }
    .nv-ext { display: flex; font-size: 9px; opacity: .55; }

    /* Dropdown */
    .nv-drop { position: absolute; top: 100%; left: 50%; margin-left: -140px; width: 280px; padding-top: 12px; }
    .nv-drop__panel { position: relative; padding: .45rem; background: #fff; border: 1px solid #eef0f3; border-radius: 1rem; box-shadow: 0 24px 48px -20px rgba(4,44,87,.3), 0 2px 6px rgba(16,24,40,.04); }
    .nv-drop__panel::before { content: ''; position: absolute; top: -6px; left: 50%; width: 12px; height: 12px; margin-left: -6px; background: #fff; border-left: 1px solid #eef0f3; border-top: 1px solid #eef0f3; transform: rotate(45deg); }
    .nv-item { position: relative; display: flex; align-items: center; gap: .75rem; padding: .6rem .65rem; border-radius: .75rem; transition: background-color .2s; }
    .nv-item:hover { background: #f4f8fd; }
    .nv-item__icon { width: 36px; height: 36px; flex-shrink: 0; border-radius: 10px; display: flex; align-items: center; justify-content: center; background: #eef4fc; color: #0A6AC9; font-size: 15px; transition: background-color .2s, color .2s; }
    .nv-item__icon i { display: flex; }
    .nv-item:hover .nv-item__icon { background: #0A6AC9; color: #fff; }
    .nv-item__label { display: block; font-size: .86rem; font-weight: 600; color: #0f172a; }
    .nv-item:hover .nv-item__label { color: #0A6AC9; }
    .nv-item__desc { display: block; font-size: .72rem; color: #94a3b8; margin-top: .05rem; }

    /* Tombol Kontak */
    .nv-cta { display: inline-flex; align-items: center; justify-content: center; gap: .45rem; height: 46px; padding: 0 1.15rem; border-radius: 14px; background: linear-gradient(135deg, #0A6AC9, #0857a6); color: #fff; font-size: .86rem; font-weight: 700; box-shadow: 0 10px 22px -12px rgba(10,106,201,.8); transition: box-shadow .2s, filter .2s; }
    .nv-cta i { display: flex; font-size: 14px; }
    .nv-cta:hover, .nv-cta.is-active { filter: brightness(1.08); box-shadow: 0 14px 28px -12px rgba(10,106,201,.9); }
    .nv-cta--block { display: flex; width: 100%; margin-top: .75rem; }

    /* Tombol menu HP (hamburger -> silang) */
    .nv-burger { position: relative; width: 44px; height: 44px; border-radius: 12px; background: #f4f7fb; border: 1px solid #e8eef6; }
    .nv-burger span { position: absolute; left: 12px; right: 12px; height: 2px; border-radius: 2px; background: #0f172a; transition: transform .3s cubic-bezier(.25,1,.5,1), opacity .2s, top .3s; }
    .nv-burger span:nth-child(1) { top: 15px; }
    .nv-burger span:nth-child(2) { top: 21px; }
    .nv-burger span:nth-child(3) { top: 27px; }
    .nv-burger.is-open span:nth-child(1) { top: 21px; transform: rotate(45deg); }
    .nv-burger.is-open span:nth-child(2) { opacity: 0; }
    .nv-burger.is-open span:nth-child(3) { top: 21px; transform: rotate(-45deg); }

    /* Menu HP */
    .nv-mobile { background: #fff; border-top: 1px solid #f1f5f9; box-shadow: 0 20px 30px -20px rgba(4,44,87,.3); }
    .nv-m-link { display: flex; align-items: center; justify-content: space-between; width: 100%; padding: .8rem 1rem; border-radius: 12px; font-size: .9rem; font-weight: 600; color: #334155; transition: background-color .2s, color .2s; }
    .nv-m-link:hover, .nv-m-link.is-active { background: #f4f8fd; color: #0A6AC9; }
    .nv-m-link .nv-caret { font-size: 15px; }
    .nv-m-sub { margin: .15rem 0 .35rem 1rem; padding-left: .75rem; border-left: 2px solid #eef4fc; }
    .nv-m-item { display: flex; align-items: center; gap: .6rem; padding: .6rem .75rem; border-radius: 10px; font-size: .86rem; color: #64748b; transition: background-color .2s, color .2s; }
    .nv-m-item i { display: flex; font-size: 14px; color: #0A6AC9; }
    .nv-m-item:hover { background: #f4f8fd; color: #0A6AC9; }

    /* Layar laptop kecil: menu dirapatkan agar muat */
    @media (min-width: 1024px) and (max-width: 1180px) {
        .nv-link { padding: 0 .55rem; font-size: .82rem; }
        .nv-cta { padding: 0 .9rem; }
    }
</style>
