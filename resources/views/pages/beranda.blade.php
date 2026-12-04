@extends('layouts.app')

@section('title', 'PT PEMA - PT Pembangunan Aceh')
@section('meta_description', 'Website resmi PT Pembangunan Aceh (PEMA) - Badan Usaha Milik Daerah Aceh di bidang Migas, Agroindustri, dan Jasa & Perdagangan.')

@php
    $tglBerita = fn ($n) => $n->date ? ($n->date instanceof \Carbon\Carbon ? $n->date : \Carbon\Carbon::parse($n->date)) : $n->created_at;
    $ringkas = fn ($teks, $max = 150) => \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $teks)))), $max);

    $categoryConfig = [
        'migas'        => ['icon' => 'fi-rs-gas-pump',  'label' => 'Migas',              'warna' => '#0A6AC9', 'lembut' => '#eef4fc'],
        'agroindustri' => ['icon' => 'fi-rs-seedling',  'label' => 'Agroindustri',       'warna' => '#16a34a', 'lembut' => '#ecfdf5'],
        'jasa'         => ['icon' => 'fi-rs-handshake', 'label' => 'Jasa & Perdagangan', 'warna' => '#c99a3e', 'lembut' => '#fdf6e7'],
    ];
@endphp

@section('content')
<!-- ================= HERO / BANNER BERITA ================= -->
<section class="hm-hero">
    {{-- Banner layar penuh: berganti otomatis tiap 5 detik --}}
    <div x-data="carousel({{ $heroNews->count() }})" class="relative h-full w-full">

        @forelse($heroNews as $index => $news)
            @php $tgl = $tglBerita($news); @endphp
            <div x-show="active === {{ $index }}"
                 x-transition.opacity.duration.800ms
                 class="hm-slide" :class="active === {{ $index }} && 'is-active'"
                 @if($index > 0) x-cloak @endif>
                <div class="hm-slide__bg">
                    @if($news->image)
                        <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" class="hm-slide__img">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-pema-700 to-pema-900"></div>
                    @endif
                    <div class="hm-slide__shade"></div>
                </div>

                <div class="hm-slide__content">
                    <div class="hm-slide__inner">
                        <span class="hm-chip-glass">
                            <i class="fi fi-rs-newspaper"></i> Berita Terbaru
                            @if($tgl)<span class="hm-chip-glass__sep"></span>{{ $tgl->translatedFormat('d F Y') }}@endif
                        </span>
                        @if($index === 0)
                            <h1 class="font-heading hm-slide__title">{{ $news->title }}</h1>
                        @else
                            <h2 class="font-heading hm-slide__title">{{ $news->title }}</h2>
                        @endif
                        <p class="hm-slide__text">{{ $ringkas($news->content, 190) }}</p>
                        <div class="hm-slide__btns">
                            <a href="{{ route('berita.detail', $news) }}" class="hm-btn hm-btn--gold">Baca Berita <i class="fi fi-rs-arrow-right"></i></a>
                            <a href="{{ route('berita.index') }}" class="hm-btn hm-btn--glass">Semua Berita</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="hm-slide is-active">
                <div class="hm-slide__bg"><div class="w-full h-full bg-gradient-to-br from-pema-700 to-pema-900"></div></div>
                <div class="hm-slide__content">
                    <div class="hm-slide__inner">
                        <span class="hm-chip-glass"><i class="fi fi-rs-building"></i> PT Pembangunan Aceh (Perseroda)</span>
                        <h1 class="font-heading hm-slide__title">Selamat Datang di <span class="gradient-gold">PT PEMA</span></h1>
                        <p class="hm-slide__text">Website resmi PT Pembangunan Aceh — Badan Usaha Milik Daerah Aceh.</p>
                    </div>
                </div>
            </div>
        @endforelse

        @if($heroNews->count() > 1)
            {{-- Kontrol: bilah progres per slide + panah --}}
            <div class="hm-hero__ctrl">
                <div class="hm-hero__ctrl-inner">
                    <div class="hm-bars">
                        @foreach($heroNews as $index => $news)
                            <button type="button" class="hm-bar" :class="active === {{ $index }} && 'is-active'"
                                    @click="stop(); active = {{ $index }}; start()" aria-label="Ke slide {{ $index + 1 }}">
                                <span class="hm-bar__num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="hm-bar__track"><span class="hm-bar__fill"></span></span>
                            </button>
                        @endforeach
                    </div>
                    <div class="hm-arrows">
                        <button type="button" @click="stop(); prev(); start()" class="hm-arrow" aria-label="Slide sebelumnya"><i class="fi fi-rs-angle-left"></i></button>
                        <button type="button" @click="stop(); next(); start()" class="hm-arrow" aria-label="Slide selanjutnya"><i class="fi fi-rs-angle-right"></i></button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

<!-- ================= TENTANG PEMA + POSTER ================= -->
<section class="hm-sec">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="hm-about">
            {{-- Kiri: profil singkat --}}
            <div class="hm-about__card hm-reveal">
                <img src="{{ asset('img/hero/slide-3-jasa.jpg') }}" alt="Pemandangan kota dan pelabuhan" class="hm-about__bg" loading="lazy">
                <div class="hm-about__shade"></div>
                <div class="hm-about__body">
                    <span class="hm-eyebrow hm-eyebrow--light"><i class="fi fi-rs-building"></i> Profil PT PEMA</span>
                    <h2 class="font-heading hm-about__title">PT Pembangunan Aceh</h2>
                    <div class="hm-line"></div>
                    <p class="hm-about__text">
                        PT. Pembangunan Aceh (PEMA) Merupakan Badan Usaha Milik Daerah Aceh (BUMD/BUMA) yang sahamnya 100% dimiliki Pemerintah Aceh, yang bertujuan untuk meningkatkan pembangunan, perekonomian serta Pendapatan Asli Aceh.
                    </p>
                    <p class="hm-about__text">
                        Website ini merupakan sarana media pelayanan data dan informasi untuk menjembatani keinginan PT PEMA agar lebih dikenal oleh masyarakat melalui media elektronik.
                    </p>
                    <div class="hm-pillars">
                        @foreach($categoryConfig as $cfg)
                            <span class="hm-pillar"><i class="fi {{ $cfg['icon'] }}"></i> {{ $cfg['label'] }}</span>
                        @endforeach
                    </div>
                    <div class="hm-about__btns">
                        <a href="{{ route('profil') }}#visi-misi" class="hm-btn hm-btn--gold">Visi dan Misi <i class="fi fi-rs-arrow-right"></i></a>
                        <a href="{{ route('profil') }}" class="hm-btn hm-btn--glass">Profil Lengkap</a>
                    </div>
                </div>
            </div>

            {{-- Kanan: poster / banner --}}
            <div class="hm-poster hm-reveal" x-data="{ current: 0, total: {{ $banners->count() ?: 1 }}, timer: null, mulai() { if (this.total > 1) this.timer = setInterval(() => { this.current = (this.current + 1) % this.total }, 4000) }, ke(i) { clearInterval(this.timer); this.current = i; this.mulai() } }"
                 x-init="mulai()">
                @if($banners->count() > 0)
                    <div class="hm-poster__frame">
                        @foreach($banners as $i => $banner)
                            <img src="{{ asset('storage/' . $banner->image) }}" alt="{{ $banner->title ?? 'Poster PT PEMA' }}"
                                 x-show="current === {{ $i }}"
                                 x-transition:enter="transition ease-out duration-700"
                                 x-transition:enter-start="opacity-0"
                                 x-transition:enter-end="opacity-100"
                                 x-transition:leave="transition ease-in duration-700"
                                 x-transition:leave-start="opacity-100"
                                 x-transition:leave-end="opacity-0"
                                 class="hm-poster__img" @if($i > 0) x-cloak @endif>
                        @endforeach

                        @if($banners->count() > 1)
                            <div class="hm-poster__dots">
                                @foreach($banners as $i => $banner)
                                    <button type="button" @click="ke({{ $i }})" class="hm-dot" :class="current === {{ $i }} && 'is-active'" aria-label="Poster {{ $i + 1 }}"></button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @else
                    <div class="hm-poster__frame hm-poster__empty"><i class="fi fi-rs-picture"></i><span>Belum ada banner</span></div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- ================= VIDEO PROFIL ================= -->
<section class="hm-sec hm-sec--soft">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="hm-head hm-head--center hm-reveal">
            <div>
                <span class="hm-eyebrow"><i class="fi fi-rs-play-alt"></i> Video Profil</span>
                <h2 class="font-heading hm-title">Mengenal PT PEMA <span>Lebih Dekat</span></h2>
                <div class="hm-line hm-line--center"></div>
            </div>
        </div>
        <div class="hm-video hm-reveal">
            <div class="hm-video__frame">
                <iframe src="https://www.youtube.com/embed/2rZShiJEEbU"
                        title="Video Profil PT PEMA" loading="lazy"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
            </div>
        </div>
    </div>
</section>

<!-- ================= BISNIS KAMI ================= -->
<section class="hm-sec">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="hm-head hm-reveal">
            <div>
                <span class="hm-eyebrow"><i class="fi fi-rs-briefcase"></i> Bidang Usaha</span>
                <h2 class="font-heading hm-title">Bisnis <span>Kami</span></h2>
            </div>
            <a href="{{ route('bisnis') }}" class="hm-link">Lihat Semua Bidang Usaha <i class="fi fi-rs-arrow-right"></i></a>
        </div>

        <div class="hm-grid">
            @forelse($businesses as $category => $items)
                @php
                    $cfg = $categoryConfig[$category] ?? ['icon' => 'fi-rs-briefcase', 'label' => ucfirst($category), 'warna' => '#0A6AC9', 'lembut' => '#eef4fc'];
                    $firstItem = $items->first();
                    $gambar = null;
                    if ($firstItem && $firstItem->images) { $gambar = trim(explode(',', $firstItem->images)[0]) ?: null; }
                    if (! $gambar && $firstItem && $firstItem->image) { $gambar = $firstItem->image; }
                @endphp
                <a href="{{ route('bisnis.category', $category) }}" class="hm-card hm-reveal" style="--c: {{ $cfg['warna'] }}; --cs: {{ $cfg['lembut'] }}; --i: {{ $loop->index }}">
                    <div class="hm-card__media hm-card__media--fixed">
                        @if($gambar)
                            <img src="{{ asset('storage/' . $gambar) }}" alt="{{ $cfg['label'] }}" class="hm-card__img hm-card__img--cover" loading="lazy">
                        @else
                            <div class="hm-card__noimg"><i class="fi {{ $cfg['icon'] }}"></i></div>
                        @endif
                        <span class="hm-glass"><i class="fi {{ $cfg['icon'] }}"></i> {{ $cfg['label'] }}</span>
                    </div>
                    <div class="hm-card__body">
                        <h3 class="font-heading hm-card__title">{{ $firstItem ? $firstItem->title : $cfg['label'] }}</h3>
                        <p class="hm-card__text">{{ $firstItem ? $ringkas($firstItem->description, 160) : '' }}</p>
                        <div class="hm-card__foot">
                            <span class="hm-card__read">Lihat Detail</span>
                            <span class="hm-card__arrow"><i class="fi fi-rs-arrow-up-right"></i></span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="hm-empty"><i class="fi fi-rs-briefcase"></i><p>Belum ada data bidang usaha.</p></div>
            @endforelse
        </div>
    </div>
</section>

<!-- ================= KUTIPAN DIREKTUR UTAMA ================= -->
<section class="hm-quote" id="kutipan-direktur">
    <div class="hm-quote__glow hm-quote__glow--a"></div>
    <div class="hm-quote__glow hm-quote__glow--b"></div>
    {{-- Motif logo PEMA di atas latar biru --}}
    <div class="hm-quote__motif" aria-hidden="true"></div>
    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="hm-quote__grid hm-reveal">
            <div class="hm-quote__photo">
                <div class="hm-quote__ring">
                    <img src="{{ asset('storage/team/ChatGPT Image Jul 21, 2026, 02_45_01 PM.png') }}" alt="Faisal Ilyas S.E, M.M" loading="lazy">
                </div>
            </div>
            <div class="hm-quote__body">
                <span class="hm-quote__mark"><i class="fi fi-rs-quote-right"></i></span>
                <blockquote class="font-heading hm-quote__text">
                    PT PEMA hadir sebagai Badan Usaha Milik Aceh (BUMA) dengan kepemilikan saham penuh oleh Pemerintah Aceh. Sejak resmi berdiri pada 05 April 2019, PT PEMA mengemban mandat strategis untuk mengoptimalkan potensi dan sumber daya daerah.
                </blockquote>
                <div class="hm-quote__who">
                    <span class="hm-quote__bar"></span>
                    <div>
                        <p class="hm-quote__name">Faisal Ilyas, S.E, M.M</p>
                        <p class="hm-quote__pos">Direktur Utama · PT Pembangunan Aceh (Perseroda)</p>
                    </div>
                </div>
                {{-- Tombol di baris sendiri, tepat di bawah nama Direktur Utama --}}
                <div class="hm-quote__action">
                    <a href="{{ route('profil') }}#sambutan" class="hm-btn hm-btn--gold">Sambutan Direktur <i class="fi fi-rs-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= BERITA TERBARU ================= -->
<section class="hm-sec hm-sec--soft">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="hm-head hm-reveal">
            <div>
                <span class="hm-eyebrow"><i class="fi fi-rs-newspaper"></i> Informasi</span>
                <h2 class="font-heading hm-title">Berita <span>Terbaru</span></h2>
            </div>
            <a href="{{ route('berita.index') }}" class="hm-link">Lihat Semua Berita <i class="fi fi-rs-arrow-right"></i></a>
        </div>

        <div class="hm-grid hm-grid--start">
            @forelse($latestNews as $news)
                @php $tgl = $tglBerita($news); @endphp
                <a href="{{ route('berita.detail', $news) }}" class="hm-card hm-reveal" style="--i: {{ $loop->index }}">
                    <div class="hm-card__media">
                        @if($news->image)
                            <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" class="hm-card__img" loading="lazy">
                        @else
                            <div class="hm-card__noimg"><i class="fi fi-rs-newspaper"></i></div>
                        @endif
                        <span class="hm-glass"><i class="fi fi-rs-newspaper"></i> Berita</span>
                    </div>
                    <div class="hm-card__body">
                        <div class="hm-card__meta">
                            @if($tgl)<span><i class="fi fi-rs-calendar"></i> {{ $tgl->translatedFormat('d M Y') }}</span>@endif
                            @if($news->author)<span class="hm-card__dot"></span><span class="truncate">{{ $news->author }}</span>@endif
                        </div>
                        <h3 class="font-heading hm-card__title">{{ $news->title }}</h3>
                        <p class="hm-card__text">{{ $ringkas($news->content) }}</p>
                        <div class="hm-card__foot">
                            <span class="hm-card__read">Baca Selengkapnya</span>
                            <span class="hm-card__arrow"><i class="fi fi-rs-arrow-up-right"></i></span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="hm-empty"><i class="fi fi-rs-newspaper"></i><p>Belum ada berita terbaru.</p></div>
            @endforelse
        </div>
    </div>
</section>

<!-- ================= STATISTIK ================= -->
<section class="hm-stats">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="hm-head hm-reveal">
            <div>
                <span class="hm-eyebrow hm-eyebrow--light"><i class="fi fi-rs-chart-line-up"></i> Statistik</span>
                <h2 class="font-heading hm-title hm-title--light">Capaian PT PEMA <span>dalam Angka</span></h2>
            </div>
            <p class="hm-stats__lead">Rangkuman kinerja dan kontribusi PT Pembangunan Aceh (Perseroda) bagi perekonomian Aceh.</p>
        </div>

        @if($statistik->isNotEmpty())
            @php
                // Ikon otomatis berdasarkan kata kunci label
                $ikonStat = function ($label) {
                    $l = \Illuminate\Support\Str::lower($label);
                    foreach ([
                        'mitra' => 'handshake', 'partner' => 'handshake',
                        'proyek' => 'rocket-lunch', 'project' => 'rocket-lunch',
                        'anak perusahaan' => 'building', 'unit' => 'building', 'perusahaan' => 'building',
                        'karyawan' => 'users-alt', 'pegawai' => 'users-alt', 'tenaga' => 'users-alt',
                        'pendapatan' => 'sack-dollar', 'laba' => 'coins', 'aset' => 'coins', 'investasi' => 'coins', 'rp' => 'coins',
                        'migas' => 'industry-alt', 'energi' => 'industry-alt',
                        'agro' => 'leaf', 'wilayah' => 'map-marker', 'kabupaten' => 'map-marker',
                    ] as $k => $ikon) {
                        if (str_contains($l, $k)) return $ikon;
                    }
                    return 'chart-line-up';
                };
            @endphp
            <div class="hm-stats__grid">
                @foreach($statistik as $item)
                    <div class="hm-stat hm-reveal" style="--i: {{ $loop->index }}">
                        <div class="hm-stat__top">
                            <span class="hm-stat__icon"><i class="fi fi-rs-{{ $ikonStat($item->label) }}"></i></span>
                            <span class="hm-stat__no">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <p class="font-heading hm-stat__num"
                           x-data="{ display: 0 }"
                           x-init="
                                const target = {{ $item->value }};
                                const decimals = {{ $item->decimals }};
                                const el = $el;
                                const runCountUp = () => {
                                    let start = null;
                                    const duration = 1400;
                                    const step = (ts) => {
                                        if (!start) start = ts;
                                        const progress = Math.min((ts - start) / duration, 1);
                                        const eased = 1 - Math.pow(1 - progress, 3);
                                        display = (target * eased).toFixed(decimals);
                                        if (progress < 1) requestAnimationFrame(step);
                                    };
                                    requestAnimationFrame(step);
                                };
                                if ('IntersectionObserver' in window) {
                                    const observer = new IntersectionObserver((entries) => {
                                        entries.forEach(entry => {
                                            if (entry.isIntersecting) { runCountUp(); observer.disconnect(); }
                                        });
                                    }, { threshold: 0.3 });
                                    observer.observe(el);
                                } else {
                                    runCountUp();
                                }
                           ">
                            @if($item->prefix)<span class="hm-stat__fix">{{ $item->prefix }}</span>@endif<span x-text="display">0</span>@if($item->suffix)<span class="hm-stat__fix">{{ $item->suffix }}</span>@endif
                        </p>
                        <p class="hm-stat__label">{{ $item->label }}</p>
                        <div class="hm-stat__line"><span></span></div>
                        @if($item->deskripsi)
                            <p class="hm-stat__desc">{{ $item->deskripsi }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="hm-empty hm-empty--dark"><i class="fi fi-rs-stats"></i><p>Belum ada data statistik.</p></div>
        @endif
    </div>
</section>

<!-- ================= MITRA KERJA SAMA ================= -->
<section class="hm-sec hm-sec--soft">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="hm-head hm-reveal">
            <div>
                <span class="hm-eyebrow"><i class="fi fi-rs-handshake"></i> Partner</span>
                <h2 class="font-heading hm-title">Mitra <span>Kerja Sama</span></h2>
            </div>
            <a href="{{ route('kerjasama') }}" class="hm-link">Lihat Semua Mitra <i class="fi fi-rs-arrow-right"></i></a>
        </div>

        @if($partners->whereNotNull('logo')->count() > 0)
            {{-- Opsi di data-splide menimpa konfigurasi default di resources/js/app.js (tanpa perlu build ulang) --}}
            <div id="partner-splide" class="splide"
                 data-splide='{"perMove":1,"speed":1100,"easing":"cubic-bezier(0.25, 1, 0.5, 1)","interval":3200,"pauseOnHover":true,"pauseOnFocus":true,"waitForTransition":false,"dragMinThreshold":{"mouse":4,"touch":10},"flickPower":300}'>
                <div class="splide__track">
                    <ul class="splide__list">
                        @foreach($partners->whereNotNull('logo') as $partner)
                            <li class="splide__slide">
                                <a href="{{ $partner->website ?: '#' }}" target="{{ $partner->website ? '_blank' : '_self' }}" rel="noopener noreferrer" class="pt-logo block bg-white rounded-xl aspect-square flex items-center justify-center p-2 sm:p-3 mx-auto" style="max-width: 140px; max-height: 140px;">
                                    <img src="{{ asset('storage/' . $partner->logo) }}" alt="{{ $partner->name }}" class="w-full h-full object-contain p-1" loading="lazy" draggable="false">
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @else
            <div class="hm-empty"><i class="fi fi-rs-handshake"></i><p>Belum ada data mitra.</p></div>
        @endif
    </div>
</section>

@push('styles')
<style>
    /* ---------- Umum ---------- */
    .hm-sec { padding: 4.5rem 0; background: #fff; }
    @media (min-width: 1024px) { .hm-sec { padding: 6rem 0; } }
    .hm-sec--soft { background: #f6f8fb; }
    .hm-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1.25rem; margin-bottom: 2.5rem; }
    .hm-head--center { justify-content: center; text-align: center; }
    .hm-eyebrow { display: inline-flex; align-items: center; gap: .45rem; padding: .35rem .8rem; border-radius: 9999px; background: #fdf6e7; color: #b7862e; font-size: .75rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
    .hm-eyebrow i { display: flex; font-size: 12px; }
    .hm-eyebrow--light { background: rgba(255,255,255,.12); color: #e8bf4a; border: 1px solid rgba(255,255,255,.15); }
    .hm-title { font-size: clamp(1.7rem, 3.2vw, 2.4rem); font-weight: 700; line-height: 1.2; color: #0f172a; margin-top: .85rem; }
    .hm-title span { color: #0A6AC9; }
    .hm-title--light { color: #fff; }
    .hm-title--light span { color: #e8bf4a; }
    .hm-line { width: 56px; height: 4px; border-radius: 9999px; margin-top: 1rem; background: linear-gradient(90deg, #d4a73a, #e8bf4a); }
    .hm-line--center { margin-left: auto; margin-right: auto; }
    /* Efek hover tidak mengubah ukuran/posisi tombol (hanya panah yang bergeser) agar tombol tidak "lari" dari kursor */
    .hm-link { display: inline-flex; align-items: center; gap: .5rem; padding: .65rem 1.1rem; border-radius: 12px; background: #fff; border: 1px solid #e2e8f0; color: #0A6AC9; font-size: .85rem; font-weight: 600; transition: background-color .2s, color .2s, border-color .2s, box-shadow .2s; }
    .hm-link i { display: flex; font-size: 12px; transition: transform .25s cubic-bezier(.25,1,.5,1); }
    .hm-link:hover { background: #0A6AC9; border-color: #0A6AC9; color: #fff; box-shadow: 0 12px 24px -14px rgba(10,106,201,.8); }
    .hm-link:hover i { transform: translateX(4px); }
    .hm-btn { display: inline-flex; align-items: center; gap: .55rem; padding: .85rem 1.4rem; border-radius: 14px; font-size: .9rem; font-weight: 700; transition: background-color .2s, box-shadow .2s; }
    .hm-btn i { display: flex; font-size: 13px; transition: transform .25s cubic-bezier(.25,1,.5,1); }
    .hm-btn:hover i { transform: translateX(4px); }
    .hm-btn--gold { background: #e8bf4a; color: #042c57; box-shadow: 0 14px 28px -14px rgba(232,191,74,.9); }
    .hm-btn--gold:hover { background: #f0cd63; }
    .hm-btn--glass { background: rgba(255,255,255,.12); color: #fff; border: 1px solid rgba(255,255,255,.28); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); }
    .hm-btn--glass:hover { background: rgba(255,255,255,.22); }
    .hm-empty { grid-column: 1 / -1; text-align: center; padding: 3rem 1rem; color: #94a3b8; background: #fff; border: 1px dashed #cbd5e1; border-radius: 1.25rem; }
    .hm-empty i { display: inline-flex; font-size: 2.5rem; color: #cbd5e1; margin-bottom: .75rem; }
    .hm-empty--dark { background: rgba(255,255,255,.04); border-color: rgba(255,255,255,.15); }

    /* Animasi muncul saat digulir (aktif hanya bila JS jalan) */
    /* Satu daftar transisi untuk animasi muncul + efek hover:
       jeda bergiliran hanya untuk opacity/translate (muncul), hover (transform dll.) langsung & halus */
    .hm-anim .hm-reveal {
        opacity: 0; translate: 0 24px;
        transition-property: opacity, translate, transform, box-shadow, border-color, background-color;
        transition-duration: .8s, .8s, .45s, .45s, .3s, .3s;
        transition-timing-function: cubic-bezier(.25,1,.5,1);
        transition-delay: calc(var(--i, 0) * 90ms), calc(var(--i, 0) * 90ms), 0s, 0s, 0s, 0s;
    }
    .hm-anim .hm-reveal.is-in { opacity: 1; translate: 0 0; }
    @media (prefers-reduced-motion: reduce) { .hm-anim .hm-reveal { opacity: 1; translate: none; transition: none; } }

    /* ---------- Hero ---------- */
    .hm-hero { position: relative; height: 100vh; min-height: 680px; overflow: hidden; background: #042c57; }
    .hm-slide { position: absolute; inset: 0; }
    .hm-slide__bg { position: absolute; inset: 0; overflow: hidden; }
    .hm-slide__img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: center; transform: scale(1.08); }
    .hm-slide.is-active .hm-slide__img { animation: hm-kenburns 7s ease-out forwards; }
    @keyframes hm-kenburns { from { transform: scale(1.08); } to { transform: scale(1); } }
    .hm-slide__shade { position: absolute; inset: 0; background: linear-gradient(90deg, rgba(4,44,87,.92) 0%, rgba(4,44,87,.7) 42%, rgba(4,44,87,.25) 100%), linear-gradient(0deg, rgba(4,44,87,.85) 0%, transparent 40%); }
    .hm-slide__content { position: relative; z-index: 2; height: 100%; display: flex; align-items: center; }
    /* padding atas cukup besar agar label tanggal tidak tertutup menu (navbar) */
    .hm-slide__inner { width: 100%; max-width: 80rem; margin: 0 auto; padding: 9rem 1rem 7.5rem; }
    @media (min-width: 640px) { .hm-slide__inner { padding-left: 1.5rem; padding-right: 1.5rem; } }
    @media (min-width: 1024px) { .hm-slide__inner { padding-left: 2rem; padding-right: 2rem; } }
    .hm-slide__inner > * { max-width: 46rem; }
    .hm-slide.is-active .hm-slide__inner > * { animation: hm-naik .9s cubic-bezier(.25,1,.5,1) both; }
    .hm-slide.is-active .hm-slide__inner > *:nth-child(2) { animation-delay: .1s; }
    .hm-slide.is-active .hm-slide__inner > *:nth-child(3) { animation-delay: .2s; }
    .hm-slide.is-active .hm-slide__inner > *:nth-child(4) { animation-delay: .3s; }
    @keyframes hm-naik { from { opacity: 0; transform: translateY(22px); } to { opacity: 1; transform: none; } }
    .hm-chip-glass { display: inline-flex; align-items: center; gap: .5rem; padding: .45rem .9rem; border-radius: 9999px; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.22); color: #fff; font-size: .8rem; font-weight: 600; -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); }
    .hm-chip-glass i { display: flex; color: #e8bf4a; font-size: 13px; }
    .hm-chip-glass__sep { width: 4px; height: 4px; border-radius: 9999px; background: rgba(255,255,255,.5); }
    .hm-slide__title { font-size: clamp(1.9rem, 4.4vw, 3.4rem); font-weight: 700; line-height: 1.15; color: #fff; margin-top: 1.25rem; text-shadow: 0 2px 24px rgba(0,0,0,.25); display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .hm-slide__text { font-size: clamp(.95rem, 1.4vw, 1.1rem); line-height: 1.75; color: rgba(255,255,255,.82); margin-top: 1.25rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .hm-slide__btns { display: flex; flex-wrap: wrap; gap: .75rem; margin-top: 2rem; }

    .hm-hero__ctrl { position: absolute; left: 0; right: 0; bottom: 0; z-index: 5; padding-bottom: 2rem; }
    .hm-hero__ctrl-inner { max-width: 80rem; margin: 0 auto; padding: 0 1rem; display: flex; align-items: center; justify-content: space-between; gap: 1.5rem; }
    @media (min-width: 640px) { .hm-hero__ctrl-inner { padding: 0 1.5rem; } }
    @media (min-width: 1024px) { .hm-hero__ctrl-inner { padding: 0 2rem; } }
    .hm-bars { display: flex; gap: 1rem; flex: 1; max-width: 32rem; }
    .hm-bar { flex: 1; display: flex; flex-direction: column; align-items: flex-start; gap: .45rem; text-align: left; color: rgba(255,255,255,.55); transition: color .3s; }
    .hm-bar.is-active, .hm-bar:hover { color: #fff; }
    .hm-bar__num { font-size: .75rem; font-weight: 700; letter-spacing: .06em; }
    .hm-bar__track { position: relative; width: 100%; height: 3px; border-radius: 9999px; background: rgba(255,255,255,.25); overflow: hidden; }
    .hm-bar__fill { position: absolute; inset: 0; width: 0; background: #e8bf4a; border-radius: inherit; }
    .hm-bar.is-active .hm-bar__fill { animation: hm-isi 5s linear forwards; }
    @keyframes hm-isi { from { width: 0; } to { width: 100%; } }
    .hm-arrows { display: flex; gap: .5rem; }
    .hm-arrow { width: 46px; height: 46px; border-radius: 9999px; display: flex; align-items: center; justify-content: center; color: #fff; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.25); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); transition: background-color .2s, color .2s, border-color .2s; }
    .hm-arrow i { display: flex; }
    .hm-arrow:hover { background: #e8bf4a; border-color: #e8bf4a; color: #042c57; }
    @media (max-width: 640px) { .hm-arrows { display: none; } .hm-bar__num { display: none; } }

    /* ---------- Tentang + poster ---------- */
    .hm-about { display: grid; gap: 1.5rem; }
    @media (min-width: 1024px) { .hm-about { grid-template-columns: 3fr 2fr; align-items: stretch; } }
    .hm-about__card { position: relative; overflow: hidden; border-radius: 1.75rem; min-height: 420px; display: flex; box-shadow: 0 30px 60px -36px rgba(4,44,87,.6); }
    .hm-about__bg { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform 1.2s cubic-bezier(.25,1,.5,1); }
    .hm-about__card:hover .hm-about__bg { transform: scale(1.05); }
    .hm-about__shade { position: absolute; inset: 0; background: linear-gradient(120deg, rgba(4,44,87,.95) 0%, rgba(4,44,87,.82) 55%, rgba(10,106,201,.55) 100%); }
    .hm-about__body { position: relative; z-index: 1; padding: 2rem 1.75rem; display: flex; flex-direction: column; justify-content: center; }
    @media (min-width: 1024px) { .hm-about__body { padding: 2.75rem 3rem; } }
    .hm-about__title { font-size: clamp(1.6rem, 3vw, 2.2rem); font-weight: 700; color: #fff; margin-top: .9rem; line-height: 1.2; }
    .hm-about__text { color: rgba(255,255,255,.82); font-size: .93rem; line-height: 1.8; margin-top: 1rem; max-width: 40rem; }
    .hm-pillars { display: flex; flex-wrap: wrap; gap: .5rem; margin-top: 1.5rem; }
    .hm-pillar { display: inline-flex; align-items: center; gap: .4rem; padding: .4rem .8rem; border-radius: 10px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.18); color: #fff; font-size: .78rem; font-weight: 600; }
    .hm-pillar i { display: flex; color: #e8bf4a; font-size: 12px; }
    .hm-about__btns { display: flex; flex-wrap: wrap; gap: .75rem; margin-top: 1.75rem; }

    .hm-poster { display: flex; }
    .hm-poster__frame { position: relative; width: 100%; aspect-ratio: 1 / 1; border-radius: 1.75rem; overflow: hidden; background: #fff; border: 1px solid #eef0f3; box-shadow: 0 30px 60px -36px rgba(4,44,87,.45); }
    @media (min-width: 1024px) { .hm-poster__frame { aspect-ratio: auto; min-height: 100%; } }
    .hm-poster__img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: contain; background: #f8fafc; }
    .hm-poster__dots { position: absolute; z-index: 2; left: 50%; bottom: .9rem; transform: translateX(-50%); display: flex; gap: .4rem; padding: .4rem .6rem; border-radius: 9999px; background: rgba(15,23,42,.35); -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px); }
    .hm-dot { width: 8px; height: 8px; border-radius: 9999px; background: rgba(255,255,255,.6); transition: width .4s cubic-bezier(.25,1,.5,1), background-color .3s; }
    .hm-dot.is-active { width: 24px; background: #e8bf4a; }
    .hm-poster__empty { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .5rem; color: #94a3b8; font-size: .875rem; min-height: 300px; }
    .hm-poster__empty i { display: flex; font-size: 2.25rem; color: #cbd5e1; }

    /* ---------- Video ---------- */
    .hm-video { position: relative; }
    .hm-video::before { content: ''; position: absolute; inset: 8% -3% -6% -3%; border-radius: 2rem; background: linear-gradient(135deg, rgba(10,106,201,.18), rgba(232,191,74,.2)); filter: blur(30px); z-index: 0; }
    .hm-video__frame { position: relative; z-index: 1; padding: .6rem; border-radius: 1.75rem; background: #fff; border: 1px solid #eef0f3; box-shadow: 0 30px 60px -30px rgba(4,44,87,.45); }
    .hm-video__frame iframe { display: block; width: 100%; aspect-ratio: 16 / 9; border: 0; border-radius: 1.25rem; }

    /* ---------- Kartu (bisnis & berita) ---------- */
    .hm-grid { display: grid; gap: 1.75rem; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); }
    .hm-grid--start { align-items: start; }
    .hm-card { --c: #0A6AC9; --cs: #eef4fc; position: relative; display: flex; flex-direction: column; padding: .6rem; background: #fff; border: 1px solid #eef0f3; border-radius: 1.5rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); transition: transform .45s cubic-bezier(.25,1,.5,1), box-shadow .45s cubic-bezier(.25,1,.5,1), border-color .3s; will-change: transform; }
    .hm-card:hover { transform: translateY(-8px); border-color: color-mix(in srgb, var(--c) 25%, #eef0f3); box-shadow: 0 34px 60px -34px color-mix(in srgb, var(--c) 60%, transparent); }
    .hm-card__media { position: relative; overflow: hidden; border-radius: 1.05rem; background: #f1f5f9; isolation: isolate; }
    .hm-card__media--fixed { aspect-ratio: 16 / 10; }
    .hm-card__media::after { content: ''; position: absolute; inset: 0; z-index: 1; background: linear-gradient(180deg, rgba(4,44,87,.35) 0%, transparent 35%); pointer-events: none; }
    .hm-card__img { display: block; width: 100%; height: auto; transition: transform .6s cubic-bezier(.25,1,.5,1); }
    .hm-card__img--cover { position: absolute; inset: 0; height: 100%; object-fit: cover; }
    .hm-card:hover .hm-card__img { transform: scale(1.07); }
    .hm-card__noimg { aspect-ratio: 16 / 10; display: flex; align-items: center; justify-content: center; background: var(--cs); color: var(--c); font-size: 2.25rem; opacity: .9; }
    .hm-card__media--fixed .hm-card__noimg { position: absolute; inset: 0; aspect-ratio: auto; }
    .hm-card__noimg i { display: flex; }
    .hm-glass { position: absolute; z-index: 2; top: .7rem; left: .7rem; display: inline-flex; align-items: center; gap: .35rem; padding: .32rem .7rem; border-radius: 9999px; font-size: .7rem; font-weight: 600; color: #fff; background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.3); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); }
    .hm-glass i { display: flex; font-size: 11px; }
    .hm-card__body { position: relative; flex: 1; display: flex; flex-direction: column; padding: 1.15rem .85rem .7rem; }
    .hm-card__body::before { content: ''; position: absolute; top: 0; left: .85rem; width: 32px; height: 3px; border-radius: 9999px; background: linear-gradient(90deg, #d4a73a, #e8bf4a); transition: width .45s cubic-bezier(.25,1,.5,1); }
    .hm-card:hover .hm-card__body::before { width: 72px; }
    .hm-card__meta { display: flex; align-items: center; gap: .5rem; min-width: 0; font-size: .76rem; color: #94a3b8; margin-top: .35rem; }
    .hm-card__meta span { display: inline-flex; align-items: center; gap: .35rem; }
    .hm-card__meta i { display: flex; font-size: 12px; color: #0A6AC9; }
    .hm-card__dot { width: 4px; height: 4px; border-radius: 9999px; background: #cbd5e1; flex-shrink: 0; }
    .hm-card__title { font-size: 1.08rem; font-weight: 700; line-height: 1.4; color: #0f172a; margin-top: .6rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; transition: color .25s; }
    .hm-card:hover .hm-card__title { color: var(--c); }
    .hm-card__text { font-size: .86rem; line-height: 1.65; color: #64748b; margin-top: .5rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .hm-card__foot { display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-top: auto; padding-top: 1rem; border-top: 1px dashed #e8edf3; }
    .hm-card__text + .hm-card__foot { margin-top: 1.1rem; }
    .hm-card__read { font-size: .84rem; font-weight: 600; color: #0f172a; transition: color .25s; }
    .hm-card:hover .hm-card__read { color: var(--c); }
    .hm-card__arrow { width: 38px; height: 38px; border-radius: 9999px; display: flex; align-items: center; justify-content: center; background: var(--cs); color: var(--c); transition: background-color .3s, color .3s, transform .45s cubic-bezier(.25,1,.5,1); }
    .hm-card__arrow i { display: flex; font-size: 13px; }
    .hm-card:hover .hm-card__arrow { background: var(--c); color: #fff; transform: rotate(45deg); }

    /* ---------- Kutipan ---------- */
    .hm-quote { position: relative; overflow: hidden; padding: 5rem 0; background: linear-gradient(135deg, #042c57 0%, #063a70 55%, #0A6AC9 130%); }
    @media (min-width: 1024px) { .hm-quote { padding: 6rem 0; } }
    .hm-quote__glow { position: absolute; border-radius: 9999px; filter: blur(70px); opacity: .35; }
    .hm-quote__glow--a { width: 320px; height: 320px; left: -80px; top: -80px; background: #1d7fe0; }
    .hm-quote__glow--b { width: 420px; height: 420px; right: -120px; bottom: -160px; background: #0A6AC9; }
    .hm-quote__motif { position: absolute; right: 0; bottom: 0; width: clamp(240px, 34vw, 500px); aspect-ratio: 560 / 540; background: url('{{ asset('img/pattern/motif-pema.png') }}') no-repeat right bottom / contain; opacity: .85; pointer-events: none; }
    @media (max-width: 1023px) { .hm-quote__motif { opacity: .35; } }
    .hm-quote__grid { display: grid; gap: 2.5rem; align-items: center; text-align: center; }
    @media (min-width: 1024px) { .hm-quote__grid { grid-template-columns: 300px minmax(0, 1fr); gap: 4rem; text-align: left; } }
    .hm-quote__photo { display: flex; justify-content: center; }
    .hm-quote__ring { position: relative; width: 220px; height: 220px; border-radius: 9999px; padding: 6px; background: conic-gradient(from 140deg, #e8bf4a, rgba(232,191,74,.1), #e8bf4a); box-shadow: 0 30px 60px -30px rgba(0,0,0,.6); }
    @media (min-width: 1024px) { .hm-quote__ring { width: 270px; height: 270px; } }
    .hm-quote__ring img { width: 100%; height: 100%; border-radius: 9999px; object-fit: cover; object-position: top; background: #f8fafc; border: 4px solid #042c57; }
    .hm-quote__mark { display: inline-flex; width: 52px; height: 52px; border-radius: 16px; align-items: center; justify-content: center; background: rgba(232,191,74,.15); color: #e8bf4a; font-size: 22px; }
    .hm-quote__mark i { display: flex; }
    .hm-quote__text { font-size: clamp(1.15rem, 2.2vw, 1.6rem); font-weight: 500; line-height: 1.6; color: #fff; margin-top: 1.25rem; }
    .hm-quote__who { display: inline-flex; align-items: center; gap: .9rem; margin-top: 1.75rem; text-align: left; }
    .hm-quote__bar { width: 4px; height: 44px; border-radius: 4px; background: linear-gradient(180deg, #e8bf4a, rgba(232,191,74,.2)); }
    .hm-quote__name { font-size: 1.05rem; font-weight: 700; color: #fff; }
    .hm-quote__pos { font-size: .85rem; color: #e8bf4a; margin-top: .15rem; }
    .hm-quote__action { margin-top: 1.5rem; }

    /* ---------- Statistik ---------- */
    .hm-stats { position: relative; isolation: isolate; overflow: hidden; padding: 5rem 0; background: linear-gradient(135deg, #053468 0%, #042c57 50%, #031f40 100%); }
    @media (min-width: 1024px) { .hm-stats { padding: 6rem 0; } }
    /* Latar: motif PEMA berputar pelan + cahaya lembut (tanpa pola titik) */
    .hm-stats::before { content: ''; position: absolute; z-index: -1; width: 46rem; aspect-ratio: 1; right: -14rem; top: 50%; translate: 0 -50%; background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .06; animation: hmStatSpin 160s linear infinite; pointer-events: none; }
    .hm-stats::after { content: ''; position: absolute; z-index: -1; width: 34rem; height: 34rem; left: -12rem; top: -12rem; border-radius: 9999px; background: rgba(10,106,201,.45); filter: blur(110px); pointer-events: none; }
    @keyframes hmStatSpin { to { rotate: 360deg; } }
    .hm-stats__lead { max-width: 26rem; font-size: .9rem; line-height: 1.7; color: rgba(255,255,255,.7); }
    .hm-stats__grid { display: grid; gap: 1.25rem; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); }

    .hm-stat { position: relative; overflow: hidden; padding: 1.5rem 1.5rem 1.6rem; border-radius: 1.4rem;
               background: linear-gradient(160deg, rgba(255,255,255,.12), rgba(255,255,255,.04));
               border: 1px solid rgba(255,255,255,.14);
               -webkit-backdrop-filter: blur(14px); backdrop-filter: blur(14px);
               box-shadow: 0 30px 60px -36px rgba(0,0,0,.6), inset 0 1px 0 rgba(255,255,255,.1);
               transition: transform .45s cubic-bezier(.25,1,.5,1), border-color .3s, box-shadow .3s; will-change: transform; }
    /* kilau emas di pojok, membesar saat hover */
    .hm-stat::after { content: ''; position: absolute; right: -60px; top: -60px; width: 160px; height: 160px; border-radius: 9999px; background: radial-gradient(circle, rgba(232,191,74,.22), transparent 70%); transition: transform .5s cubic-bezier(.25,1,.5,1); pointer-events: none; }
    .hm-stat:hover { transform: translateY(-6px); border-color: rgba(232,191,74,.4); box-shadow: 0 36px 70px -36px rgba(0,0,0,.7), inset 0 1px 0 rgba(255,255,255,.14); }
    .hm-stat:hover::after { transform: scale(1.5); }

    .hm-stat__top { position: relative; display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.4rem; }
    .hm-stat__icon { width: 46px; height: 46px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 19px; color: #e8bf4a; background: rgba(232,191,74,.12); border: 1px solid rgba(232,191,74,.28); transition: background-color .3s, color .3s, transform .4s cubic-bezier(.25,1,.5,1); }
    .hm-stat__icon i { display: flex; }
    .hm-stat:hover .hm-stat__icon { background: linear-gradient(135deg, #d4a73a, #e8bf4a); color: #042c57; transform: rotate(-6deg) scale(1.05); }
    .hm-stat__no { font-size: .78rem; font-weight: 600; letter-spacing: .1em; color: rgba(255,255,255,.3); }

    .hm-stat__num { position: relative; display: flex; align-items: baseline; gap: .1rem; font-size: clamp(2.5rem, 4.4vw, 3.4rem); font-weight: 700; line-height: 1; letter-spacing: -.03em; color: #fff; font-variant-numeric: tabular-nums; }
    .hm-stat__fix { position: relative; top: -.32em; font-size: .6em; font-weight: 600; color: #e8bf4a; }
    .hm-stat__label { position: relative; margin-top: .6rem; font-size: .95rem; font-weight: 600; line-height: 1.4; color: #fff; }
    .hm-stat__line { position: relative; height: 2px; margin: 1rem 0 .9rem; border-radius: 9999px; background: rgba(255,255,255,.1); overflow: hidden; }
    .hm-stat__line span { position: absolute; inset: 0 auto 0 0; width: 0; border-radius: inherit; background: linear-gradient(90deg, #d4a73a, #e8bf4a); transition: width 1.2s cubic-bezier(.25,1,.5,1) .3s; }
    .hm-stat.is-in .hm-stat__line span, .hm-stat:not(.hm-reveal) .hm-stat__line span { width: 42%; }
    .hm-stat:hover .hm-stat__line span { width: 100%; transition-delay: 0s; }
    .hm-stat__desc { position: relative; font-size: .84rem; line-height: 1.65; color: rgba(255,255,255,.62); }
    @media (prefers-reduced-motion: reduce) { .hm-stats::before { animation: none; } .hm-stat__line span { width: 42%; transition: none; } }

    /* Versi kartu lebih ringkas */
    .hm-stats__grid { gap: 1rem; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); }
    .hm-stat { padding: 1.1rem 1.15rem 1.15rem; border-radius: 1.1rem; }
    .hm-stat::after { width: 120px; height: 120px; right: -45px; top: -45px; }
    .hm-stat__top { margin-bottom: .9rem; }
    .hm-stat__icon { width: 38px; height: 38px; border-radius: 11px; font-size: 15px; }
    .hm-stat__no { font-size: .7rem; }
    .hm-stat__num { font-size: clamp(2rem, 3.4vw, 2.6rem); }
    .hm-stat__label { margin-top: .45rem; font-size: .86rem; }
    .hm-stat__line { margin: .75rem 0 .65rem; }
    .hm-stat__desc { font-size: .78rem; line-height: 1.55; }

    /* Lebih ringkas lagi: section lebih pendek, kartu lebih kecil */
    .hm-stats { padding: 3rem 0; }
    @media (min-width: 1024px) { .hm-stats { padding: 3.5rem 0; } }
    .hm-stats .hm-head { margin-bottom: 1.6rem; }
    .hm-stats::before { width: 30rem; right: -9rem; }
    .hm-stats::after { width: 24rem; height: 24rem; left: -9rem; top: -9rem; }
    .hm-stats__grid { gap: .8rem; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); }
    .hm-stat { padding: .9rem 1rem .95rem; border-radius: .95rem; }
    .hm-stat::after { width: 90px; height: 90px; right: -35px; top: -35px; }
    .hm-stat__top { margin-bottom: .65rem; }
    .hm-stat__icon { width: 32px; height: 32px; border-radius: 9px; font-size: 13px; }
    .hm-stat__no { font-size: .66rem; }
    .hm-stat__num { font-size: clamp(1.7rem, 2.8vw, 2.1rem); }
    .hm-stat__label { margin-top: .35rem; font-size: .8rem; }
    .hm-stat__line { margin: .6rem 0 .5rem; }
    .hm-stat__desc { font-size: .74rem; line-height: 1.5; }

    /* ---------- Slider mitra (tetap seperti sebelumnya) ---------- */
    #partner-splide .splide__track { padding: 14px 0 18px; }
    #partner-splide .pt-logo {
        border: 1px solid #eef0f3;
        box-shadow: 0 1px 3px rgba(16, 24, 40, .05);
        transition: transform .5s cubic-bezier(.25, 1, .5, 1), box-shadow .5s cubic-bezier(.25, 1, .5, 1), border-color .4s;
    }
    #partner-splide .pt-logo img { transition: transform .6s cubic-bezier(.25, 1, .5, 1); }
    #partner-splide .pt-logo:hover { transform: translateY(-6px); border-color: #dbe7f6; box-shadow: 0 18px 32px -18px rgba(4, 44, 87, .35); }
    #partner-splide .pt-logo:hover img { transform: scale(1.05); }
    #partner-splide .splide__arrow {
        width: 2.75rem; height: 2.75rem; opacity: 1;
        background: #fff; border: 1px solid #eef0f3;
        box-shadow: 0 8px 20px -10px rgba(15, 23, 42, .3);
        transition: background-color .35s, box-shadow .35s, transform .35s cubic-bezier(.25, 1, .5, 1);
    }
    #partner-splide .splide__arrow svg { width: .95rem; height: .95rem; fill: #0A6AC9; transition: fill .35s; }
    #partner-splide .splide__arrow:hover:not(:disabled) { background: #0A6AC9; box-shadow: 0 12px 24px -10px rgba(10, 106, 201, .55); }
    #partner-splide .splide__arrow:hover:not(:disabled) svg { fill: #fff; }
    #partner-splide .splide__arrow--prev:hover:not(:disabled) { transform: translateY(-50%) translateX(-2px); }
    #partner-splide .splide__arrow--next:hover:not(:disabled) { transform: translateY(-50%) translateX(2px); }
    #partner-splide .splide__pagination { bottom: -1.75rem; gap: .35rem; }
    #partner-splide .splide__pagination__page {
        width: 8px; height: 8px; margin: 0; opacity: 1; border-radius: 9999px; background: #cbd5e1;
        transition: width .5s cubic-bezier(.25, 1, .5, 1), background-color .4s;
    }
    #partner-splide .splide__pagination__page.is-active { width: 26px; transform: none; background: #0A6AC9; }

    @media (prefers-reduced-motion: reduce) {
        #partner-splide .pt-logo, #partner-splide .pt-logo img { transition: none; }
        .hm-slide.is-active .hm-slide__img, .hm-slide.is-active .hm-slide__inner > * { animation: none; }
    }
</style>
@endpush

@push('scripts')
<script>
    // Animasi muncul saat digulir: elemen .hm-reveal tampil halus ketika masuk layar
    (function () {
        if (!('IntersectionObserver' in window)) return;
        document.documentElement.classList.add('hm-anim');
        const io = new IntersectionObserver((entries) => {
            entries.forEach((e) => { if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); } });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        document.querySelectorAll('.hm-reveal').forEach((el) => io.observe(el));
    })();
</script>
@endpush
@endsection
