@extends('admin.layouts.master')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@php
    $jam = (int) now()->format('H');
    $sapaan = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));
    $namaUser = auth()->user()->name ?? 'Admin';
@endphp

@section('content')
<div class="db">

    {{-- ===== Sambutan ===== --}}
    <section class="db-hero">
        <div class="db-hero__motif" aria-hidden="true"></div>
        <div class="db-hero__glow" aria-hidden="true"></div>
        <div class="db-hero__text">
            <p class="db-hero__date"><i class="fi fi-rs-calendar"></i> {{ now()->translatedFormat('l, d F Y') }}</p>
            <h1>{{ $sapaan }}, <span>{{ $namaUser }}</span></h1>
            <p class="db-hero__lead">Selamat datang di Panel Admin PT PEMA. Berikut ringkasan aktivitas website hari ini.</p>
        </div>
        <div class="db-hero__actions">
            <a href="{{ route('beranda') }}" target="_blank" rel="noopener" class="db-hero__btn">
                <i class="fi fi-rs-globe"></i> Lihat Website
            </a>
        </div>
    </section>

    {{-- ===== Aksi cepat (tampilan awal) ===== --}}
    <div class="bg-gray-200 rounded-xl shadow-sm border border-gray-200 p-5">
        <div class="qa-grid" style="display:grid; grid-template-columns:repeat(6,1fr); gap:12px;">

            {{-- Bisnis --}}
            <a href="{{ route('admin.bisnis.index') }}" class="qa-btn qa-rose">
                 <div class="qa-ico">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z" />
                    </svg>
                </div>
                <span class="qa-lbl">Bisnis</span>
            </a>

            {{-- Tambah Berita --}}
            <a href="{{ route('admin.berita.create') }}" class="qa-btn qa-blue">
                <div class="qa-ico">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                </div>
                <span class="qa-lbl">Tambah Berita</span>
            </a>

            {{-- Tambah Pengumuman --}}
            <a href="{{ route('admin.pengumuman.create') }}" class="qa-btn qa-amber">
                <div class="qa-ico">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 110-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 01-1.44-4.282m3.102.069a18.03 18.03 0 01-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 018.835 2.535M10.34 6.66a23.847 23.847 0 008.835-2.535m0 0A23.74 23.74 0 0018.795 3m.38 1.125a23.91 23.91 0 011.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 001.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 010 3.46" />
                    </svg>
                </div>
                <span class="qa-lbl">Pengumuman</span>
            </a>

            {{-- Tambah Agenda --}}
            <a href="{{ route('admin.agenda.create') }}" class="qa-btn qa-green">
                <div class="qa-ico">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                    </svg>
                </div>
                <span class="qa-lbl">Tambah Agenda</span>
            </a>

            {{-- Upload Galeri --}}
            <a href="{{ route('admin.galeri.create') }}" class="qa-btn qa-purple">
                <div class="qa-ico">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                    </svg>
                </div>
                <span class="qa-lbl">Upload Galeri</span>
            </a>

            {{-- Kelola Banner --}}
            <a href="{{ route('admin.banner.index') }}" class="qa-btn qa-slate">
                <div class="qa-ico">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" />
                    </svg>
                </div>
                <span class="qa-lbl">Kelola Banner</span>
            </a>

        </div>
    </div>

    {{-- ===== Google Analytics ===== --}}
    @if($analytics['available'])
        <section class="db-kpis">
            <div class="db-kpi db-kpi--main">
                <div class="db-kpi__top">
                    <span class="db-kpi__icon"><i class="fi fi-rs-chart-line-up"></i></span>
                    <span class="db-trend {{ $analytics['growth'] >= 0 ? 'is-up' : 'is-down' }}">
                        <i class="fi {{ $analytics['growth'] >= 0 ? 'fi-rs-arrow-trend-up' : 'fi-rs-arrow-trend-down' }}"></i>
                        {{ abs($analytics['growth']) }}%
                    </span>
                </div>
                <p class="db-kpi__value">{{ number_format($analytics['totalThisMonth']) }}</p>
                <p class="db-kpi__label">Page Views Bulan Ini <span>· vs bulan lalu</span></p>
            </div>
            <div class="db-kpi">
                <div class="db-kpi__top">
                    <span class="db-kpi__icon" style="--c:#7c3aed; --cs:#f5f3ff"><i class="fi fi-rs-calendar"></i></span>
                </div>
                <p class="db-kpi__value">{{ number_format($analytics['totalLastMonth']) }}</p>
                <p class="db-kpi__label">Page Views Bulan Lalu</p>
            </div>
            <div class="db-kpi">
                <div class="db-kpi__top">
                    <span class="db-kpi__icon" style="--c:#16a34a; --cs:#ecfdf5"><i class="fi fi-rs-users"></i></span>
                    <span class="db-live"><span></span> Hari ini</span>
                </div>
                <p class="db-kpi__value">{{ number_format($analytics['visitorsToday']) }}</p>
                <p class="db-kpi__label">Pengunjung Hari Ini</p>
            </div>
        </section>

        {{-- Grafik --}}
        <section class="db-panel">
            <div class="db-panel__head">
                <div class="db-title"><span class="db-title__icon"><i class="fi fi-rs-chart-histogram"></i></span><div><h3>Statistik Pengunjung</h3><p>Data dari Google Analytics</p></div></div>
                <div class="db-tabs">
                    <button type="button" data-chart-tab="all" class="chart-tab chart-tab-active">Semua</button>
                    <button type="button" data-chart-tab="new" class="chart-tab">Website Baru</button>
                    <button type="button" data-chart-tab="old" class="chart-tab">Website Lama</button>
                </div>
            </div>

            @php
                $totalVisitorsNew  = collect($analytics['chart']['visitors'] ?? [])->sum();
                $totalPageViewsNew = collect($analytics['chart']['pageViews'] ?? [])->sum();
            @endphp
            <div id="chartGrid" class="db-charts">
                <div id="chartCardNew" class="db-chart">
                    <div class="db-chart__head">
                        <div>
                            <h4>Website Baru</h4>
                            <p>Pengunjung 30 hari terakhir</p>
                        </div>
                        <span class="db-badge">30 hari</span>
                    </div>
                    <div class="db-chart__canvas"><canvas id="visitorsChart"></canvas></div>
                    <div class="db-chart__sum">
                        <div><span class="db-dot" style="background:#0A6AC9"></span><p>Total Visitors</p><strong>{{ number_format($totalVisitorsNew) }}</strong></div>
                        <div><span class="db-dot" style="background:#d4a73a"></span><p>Total Page Views</p><strong>{{ number_format($totalPageViewsNew) }}</strong></div>
                    </div>
                </div>

                <div id="chartCardOld" class="db-chart">
                    <div class="db-chart__head">
                        <div>
                            <h4>Website Lama</h4>
                            <p>Pengunjung per bulan: 2025 (Jan–Des) &amp; 2026 (Jan–Mei)</p>
                        </div>
                        <span class="db-badge db-badge--muted">Arsip</span>
                    </div>
                    @if($oldWebsite['available'])
                        <div class="db-chart__canvas"><canvas id="oldWebsiteChart"></canvas></div>
                        <div class="db-chart__sum">
                            <div><span class="db-dot" style="background:#042c57"></span><p>Total 2025</p><strong>{{ number_format($oldWebsite['total2025']) }}</strong></div>
                            <div><span class="db-dot" style="background:#e11d48"></span><p>Total Jan–Mei 2026</p><strong>{{ number_format($oldWebsite['total2026']) }}</strong></div>
                        </div>
                    @else
                        <div class="db-empty">
                            <i class="fi fi-rs-chart-line-up"></i>
                            <p>Data website lama belum tersedia.</p>
                            <span>Periksa ANALYTICS_OLD_PROPERTY_ID di .env dan akses service account.</span>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @else
        <section class="db-alert">
            <span class="db-alert__icon"><i class="fi fi-rs-exclamation"></i></span>
            <div>
                <p class="db-alert__title">Google Analytics belum dikonfigurasi</p>
                <p class="db-alert__text">Periksa kembali kredensial dan Property ID di file .env.</p>
            </div>
        </section>
    @endif

    {{-- ===== Halaman terpopuler & berita terbaru ===== --}}
    <section class="db-two">
        @if($analytics['available'])
            @php $maxViews = max(1, (int) collect($analytics['topPages'])->max('screenPageViews')); @endphp
            <div class="db-panel">
                <div class="db-panel__head">
                    <div class="db-title"><span class="db-title__icon"><i class="fi fi-rs-flame"></i></span><h3>Halaman Terpopuler</h3></div>
                    <a href="{{ route('admin.dashboard.halaman-terpopuler') }}" class="db-more">Lihat Semua <i class="fi fi-rs-arrow-small-right"></i></a>
                </div>
                @if($analytics['topPages']->count() > 0)
                    <ol class="db-top">
                        @foreach($analytics['topPages'] as $page)
                            @php $v = (int) ($page['screenPageViews'] ?? 0); @endphp
                            <li class="db-top__item">
                                <span class="db-top__rank {{ $loop->index < 3 ? 'is-top' : '' }}">{{ $loop->iteration }}</span>
                                <div class="db-top__main">
                                    <div class="db-top__row">
                                        <span class="db-top__title" title="{{ $page['fullPageUrl'] ?? $page['pageTitle'] ?? '' }}">{{ $page['pageTitle'] ?? $page['fullPageUrl'] ?? '-' }}</span>
                                        <span class="db-top__val">{{ number_format($v) }}</span>
                                    </div>
                                    <div class="db-top__bar"><span style="width: {{ round($v / $maxViews * 100) }}%"></span></div>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                @else
                    <div class="db-empty"><i class="fi fi-rs-flame"></i><p>Belum ada data.</p></div>
                @endif
            </div>
        @endif

        <div class="db-panel db-panel--news">
            <div class="db-panel__head">
                <div class="db-title"><span class="db-title__icon"><i class="fi fi-rs-newspaper"></i></span><h3>Berita Terbaru</h3></div>
                <a href="{{ route('admin.berita.index') }}" class="db-more">Lihat Semua <i class="fi fi-rs-arrow-small-right"></i></a>
            </div>
            @if($stats['berita_terbaru']->count() > 0)
                <div class="db-news">
                    @foreach($stats['berita_terbaru'] as $berita)
                        <a href="{{ route('admin.berita.edit', $berita) }}" class="db-news__item">
                            <span class="db-news__thumb">
                                @if($berita->image)
                                    <img src="{{ asset('storage/' . $berita->image) }}" alt="" loading="lazy">
                                @else
                                    <i class="fi fi-rs-newspaper"></i>
                                @endif
                            </span>
                            <span class="db-news__main">
                                <span class="db-news__title">{{ $berita->title }}</span>
                                <span class="db-news__meta">
                                    <span><i class="fi fi-rs-clock"></i> {{ $berita->created_at->diffForHumans() }}</span>
                                    <span class="db-pill {{ $berita->is_published ? 'is-on' : 'is-off' }}">{{ $berita->is_published ? 'Terbit' : 'Draf' }}</span>
                                </span>
                            </span>
                            <i class="fi fi-rs-angle-small-right db-news__go"></i>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="db-empty"><i class="fi fi-rs-newspaper"></i><p>Belum ada berita.</p></div>
            @endif
        </div>
    </section>
</div>
@endsection

@push('styles')
<style>
    .db { display: flex; flex-direction: column; gap: 1.25rem; }

    /* ===== Tampilan HP ===== */
    @media (max-width: 1023px) {
        .qa-grid { grid-template-columns: repeat(3, minmax(0, 1fr)) !important; gap: 10px !important; }
    }
    @media (max-width: 767px) {
        .db { gap: 1rem; }
        .db > .bg-gray-200 { padding: .75rem !important; border-radius: 1.1rem !important; }
        .qa-btn { padding: 14px 6px; }
        .qa-ico { width: 40px; height: 40px; }
        .qa-lbl { font-size: 11px; }
        .db-hero { padding: 1.35rem; border-radius: 1.25rem; }
        .db-hero__actions { width: 100%; }
        .db-hero__btn { flex: 1; justify-content: center; }
        .db-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .75rem; }
        .db-kpi--main { grid-column: 1 / -1; }
        .db-kpi { padding: 1rem; border-radius: 1.1rem; }
        .db-kpi__value { margin-top: .75rem; font-size: 1.5rem; }
        .db-kpi__label { font-size: .74rem; }
        .db-panel { padding: 1rem; border-radius: 1.15rem; }
        .db-panel__head { margin-bottom: .9rem; }
        .db-tabs { width: 100%; }
        .chart-tab { flex: 1; padding: .5rem .4rem; }
        .db-chart { padding: .85rem; }
        .db-chart__canvas { height: 220px; }
        .db-chart__sum strong { font-size: 1rem; }
    }
    @media (min-width: 1024px) { .db { gap: 1.5rem; } }
    .db i.fi { display: inline-flex; line-height: 1; }

    /* Sambutan */
    .db-hero { position: relative; overflow: hidden; isolation: isolate; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1.25rem; padding: 1.75rem; border-radius: 1.5rem; background: linear-gradient(135deg, #053468 0%, #042c57 55%, #031f40 100%); color: #fff; box-shadow: 0 24px 48px -28px rgba(4,44,87,.7); }
    @media (min-width: 1024px) { .db-hero { padding: 2rem 2.25rem; } }
    .db-hero__motif { position: absolute; z-index: -1; right: -60px; top: 50%; width: 340px; aspect-ratio: 1; transform: translateY(-50%); background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .1; }
    .db-hero__glow { position: absolute; z-index: -1; left: -80px; top: -120px; width: 320px; height: 320px; border-radius: 9999px; background: rgba(10,106,201,.5); filter: blur(80px); }
    .db-hero__date { display: inline-flex; align-items: center; gap: .45rem; padding: .3rem .75rem; border-radius: 9999px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.14); font-size: .75rem; font-weight: 600; color: #e8bf4a; }
    .db-hero h1 { margin-top: .85rem; font-family: 'Plus Jakarta Sans', sans-serif; font-size: clamp(1.4rem, 2.4vw, 1.9rem); font-weight: 800; line-height: 1.25; }
    .db-hero h1 span { color: #e8bf4a; }
    .db-hero__lead { margin-top: .4rem; font-size: .9rem; color: rgba(255,255,255,.7); max-width: 44rem; }
    .db-hero__actions { display: flex; flex-wrap: wrap; gap: .6rem; }
    .db-hero__btn { display: inline-flex; align-items: center; gap: .5rem; height: 44px; padding: 0 1.15rem; border-radius: 12px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.2); color: #fff; font-size: .85rem; font-weight: 600; transition: background-color .2s, border-color .2s; }
    .db-hero__btn:hover { background: rgba(255,255,255,.18); border-color: rgba(255,255,255,.35); }
    .db-hero__btn--gold { background: linear-gradient(135deg, #d4a73a, #e8bf4a); border-color: transparent; color: #042c57; }
    .db-hero__btn--gold:hover { background: linear-gradient(135deg, #dcb047, #f0c958); }

    /* Panel */
    .db-panel { background: #fff; border: 1px solid #eef0f3; border-radius: 1.35rem; padding: 1.25rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    @media (min-width: 1024px) { .db-panel { padding: 1.4rem 1.5rem; } }
    .db-panel__head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem; margin-bottom: 1.1rem; }
    .db-title { display: flex; align-items: center; gap: .7rem; }
    .db-title__icon { width: 36px; height: 36px; border-radius: 11px; background: #eef4fc; color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-size: 15px; flex-shrink: 0; }
    .db-title h3 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: .95rem; font-weight: 600; letter-spacing: -.005em; color: #0f172a; }
    .db-title p { font-size: .75rem; color: #94a3b8; margin-top: .1rem; }
    .db-more { display: inline-flex; align-items: center; gap: .25rem; font-size: .78rem; font-weight: 500; color: #0A6AC9; }
    .db-more i { transition: transform .2s; }
    .db-more:hover i { transform: translateX(3px); }

/* ── Base card ─────────────────────────────────── */
.qa-btn {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 16px 8px;
    border-radius: 12px;
    border: 1px solid #e5e7eb;
    background: #ffffff;
    text-decoration: none;
    transition:
        transform 0.2s cubic-bezier(.34,1.56,.64,1),
        border-color 0.2s ease,
        background 0.2s ease,
        box-shadow 0.2s ease;
}
.qa-btn:hover {
    transform: translateY(-4px) scale(1.03);
    border-color: transparent;
}
.qa-btn:active { transform: scale(0.97); }

/* ── Icon circle ───────────────────────────────── */
.qa-ico {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.2s ease, box-shadow 0.2s ease;
    flex-shrink: 0;
}
.qa-ico svg {
    transition: transform 0.22s cubic-bezier(.34,1.56,.64,1), color 0.2s ease;
}
.qa-btn:hover .qa-ico svg { transform: scale(1.2); }

/* ── Label ─────────────────────────────────────── */
.qa-lbl {
    font-size: 12px;
    font-weight: 500;
    color: #6b7280;
    text-align: center;
    line-height: 1.3;
    transition: color 0.2s ease;
}

/* ══ BLUE ══ */
.qa-blue .qa-ico            { background: #eff6ff; color: #2563eb; }
.qa-blue:hover              { background: #e8f0fe; box-shadow: 0 8px 24px rgba(37,99,235,.18); border-color: #bfdbfe; }
.qa-blue:hover .qa-ico      { background: #2563eb; color: #fff; box-shadow: 0 4px 14px rgba(37,99,235,.4); }
.qa-blue:hover .qa-lbl      { color: #1d4ed8; }

/* ══ AMBER ══ */
.qa-amber .qa-ico           { background: #fffbeb; color: #d97706; }
.qa-amber:hover             { background: #fefce8; box-shadow: 0 8px 24px rgba(217,119,6,.16); border-color: #fde68a; }
.qa-amber:hover .qa-ico     { background: #d97706; color: #fff; box-shadow: 0 4px 14px rgba(217,119,6,.4); }
.qa-amber:hover .qa-lbl     { color: #b45309; }

/* ══ SLATE ══ */
.qa-slate .qa-ico           { background: #f1f5f9; color: #64748b; }
.qa-slate:hover             { background: #f1f5f9; box-shadow: 0 8px 24px rgba(100,116,139,.16); border-color: #cbd5e1; }
.qa-slate:hover .qa-ico     { background: #475569; color: #fff; box-shadow: 0 4px 14px rgba(71,85,105,.38); }
.qa-slate:hover .qa-lbl     { color: #334155; }

/* ══ GREEN ══ */
.qa-green .qa-ico           { background: #f0fdf4; color: #16a34a; }
.qa-green:hover             { background: #f0fdf4; box-shadow: 0 8px 24px rgba(22,163,74,.15); border-color: #bbf7d0; }
.qa-green:hover .qa-ico     { background: #16a34a; color: #fff; box-shadow: 0 4px 14px rgba(22,163,74,.4); }
.qa-green:hover .qa-lbl     { color: #15803d; }

/* ══ PURPLE ══ */
.qa-purple .qa-ico          { background: #faf5ff; color: #7c3aed; }
.qa-purple:hover            { background: #faf5ff; box-shadow: 0 8px 24px rgba(124,58,237,.15); border-color: #e9d5ff; }
.qa-purple:hover .qa-ico    { background: #7c3aed; color: #fff; box-shadow: 0 4px 14px rgba(124,58,237,.38); }
.qa-purple:hover .qa-lbl    { color: #6d28d9; }

/* ══ ROSE ══ */
.qa-rose .qa-ico            { background: #fff1f2; color: #e11d48; }
.qa-rose:hover              { background: #fff1f2; box-shadow: 0 8px 24px rgba(225,29,72,.14); border-color: #fecdd3; }
.qa-rose:hover .qa-ico      { background: #e11d48; color: #fff; box-shadow: 0 4px 14px rgba(225,29,72,.38); }
.qa-rose:hover .qa-lbl      { color: #be123c; }


    /* KPI analytics */
    .db-kpis { display: grid; gap: .75rem; }
    @media (min-width: 768px) { .db-kpis { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1rem; } }
    .db-kpi { padding: 1.25rem; border-radius: 1.25rem; background: #fff; border: 1px solid #eef0f3; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .db-kpi__top { display: flex; align-items: center; justify-content: space-between; }
    .db-kpi__icon { --c: #0A6AC9; --cs: #eef4fc; width: 40px; height: 40px; border-radius: 12px; background: var(--cs); color: var(--c); display: flex; align-items: center; justify-content: center; font-size: 16px; }
    .db-kpi__value { margin-top: 1rem; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.85rem; font-weight: 800; color: #0f172a; line-height: 1; }
    .db-kpi__label { margin-top: .4rem; font-size: .8rem; color: #64748b; }
    .db-kpi__label span { color: #94a3b8; }
    .db-kpi--main { background: linear-gradient(135deg, #0A6AC9, #0857a6); border-color: transparent; box-shadow: 0 20px 40px -24px rgba(10,106,201,.8); }
    .db-kpi--main .db-kpi__icon { background: rgba(255,255,255,.16); color: #fff; }
    .db-kpi--main .db-kpi__value { color: #fff; }
    .db-kpi--main .db-kpi__label, .db-kpi--main .db-kpi__label span { color: rgba(255,255,255,.75); }
    .db-trend { display: inline-flex; align-items: center; gap: .3rem; padding: .3rem .65rem; border-radius: 9999px; font-size: .75rem; font-weight: 700; }
    .db-trend.is-up { background: rgba(134,239,172,.2); color: #bbf7d0; }
    .db-trend.is-down { background: rgba(252,165,165,.2); color: #fecaca; }
    .db-live { display: inline-flex; align-items: center; gap: .4rem; font-size: .72rem; font-weight: 600; color: #16a34a; }
    .db-live span { width: 7px; height: 7px; border-radius: 9999px; background: #22c55e; animation: dbPulse 1.6s ease-out infinite; }
    @keyframes dbPulse { 0% { box-shadow: 0 0 0 0 rgba(34,197,94,.55); } 100% { box-shadow: 0 0 0 8px rgba(34,197,94,0); } }

    /* Grafik */
    .db-tabs { display: inline-flex; padding: .25rem; border-radius: 12px; background: #f1f5f9; gap: .2rem; }
    .chart-tab { padding: .45rem .9rem; border-radius: 9px; color: #64748b; font-size: .78rem; font-weight: 600; transition: background-color .2s, color .2s, box-shadow .2s; }
    .chart-tab:hover { color: #0f172a; }
    .chart-tab-active, .chart-tab-active:hover { background: #fff; color: #0A6AC9; box-shadow: 0 2px 8px -2px rgba(15,23,42,.15); }
    .db-charts { display: grid; gap: 1rem; }
    @media (min-width: 1024px) { .db-charts.is-all { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    .db-charts .hidden { display: none; }
    .db-chart { padding: 1.1rem; border-radius: 1.1rem; border: 1px solid #eef0f3; background: #fbfcfe; min-width: 0; }
    .db-chart__head { display: flex; align-items: flex-start; justify-content: space-between; gap: .75rem; }
    .db-chart__head h4 { font-size: .9rem; font-weight: 700; color: #0f172a; }
    .db-chart__head p { margin-top: .15rem; font-size: .74rem; color: #94a3b8; }
    .db-badge { flex-shrink: 0; padding: .25rem .6rem; border-radius: 9999px; background: #eef4fc; color: #0A6AC9; font-size: .7rem; font-weight: 700; }
    .db-badge--muted { background: #f1f5f9; color: #64748b; }
    .db-chart__canvas { position: relative; height: 260px; margin-top: 1rem; }
    .db-chart__sum { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .75rem; margin-top: 1rem; padding-top: 1rem; border-top: 1px dashed #e8edf3; }
    .db-chart__sum > div { display: grid; grid-template-columns: auto 1fr; column-gap: .45rem; align-items: center; }
    .db-chart__sum p { font-size: .74rem; color: #64748b; }
    .db-chart__sum strong { grid-column: 2; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.1rem; font-weight: 800; color: #0f172a; }
    .db-dot { width: 9px; height: 9px; border-radius: 9999px; }

    .db-empty { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .35rem; padding: 2.5rem 1rem; text-align: center; color: #94a3b8; }
    .db-empty i { font-size: 26px; color: #cbd5e1; margin-bottom: .25rem; }
    .db-empty p { font-size: .88rem; color: #64748b; }
    .db-empty span { font-size: .75rem; }

    .db-alert { display: flex; align-items: center; gap: .9rem; padding: 1.1rem 1.25rem; border-radius: 1.25rem; background: #fffbeb; border: 1px solid #fde68a; }
    .db-alert__icon { width: 40px; height: 40px; flex-shrink: 0; border-radius: 12px; background: #fef3c7; color: #d97706; display: flex; align-items: center; justify-content: center; }
    .db-alert__title { font-size: .9rem; font-weight: 700; color: #92400e; }
    .db-alert__text { font-size: .8rem; color: #b45309; }

    /* Dua kolom */
    .db-two { display: grid; gap: 1.25rem; grid-template-columns: minmax(0, 1fr); }
    .db-two > *, .db-charts > *, .db-kpis > * { min-width: 0; }
    @media (min-width: 1024px) { .db-two { grid-template-columns: repeat(auto-fit, minmax(0, 1fr)); gap: 1.5rem; } }

    .db-two > .db-panel--news { order: -1; }
    .db-top { display: flex; flex-direction: column; gap: .85rem; }
    .db-top__item { display: flex; align-items: center; gap: .85rem; }
    .db-top__rank { width: 30px; height: 30px; flex-shrink: 0; border-radius: 9px; background: #f1f5f9; color: #64748b; display: flex; align-items: center; justify-content: center; font-size: .74rem; font-weight: 600; }
    .db-top__rank.is-top { background: linear-gradient(135deg, #d4a73a, #e8bf4a); color: #042c57; }
    .db-top__main { flex: 1; min-width: 0; }
    .db-top__row { display: flex; align-items: center; justify-content: space-between; gap: .75rem; }
    .db-top__title { font-size: .83rem; font-weight: 500; color: #475569; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .db-top__val { flex-shrink: 0; font-size: .78rem; font-weight: 600; color: #334155; font-variant-numeric: tabular-nums; }
    .db-top__bar { margin-top: .45rem; height: 5px; border-radius: 9999px; background: #f1f5f9; overflow: hidden; }
    .db-top__bar span { display: block; height: 100%; border-radius: inherit; background: linear-gradient(90deg, #0A6AC9, #5aa6ee); }

    .db-news { display: flex; flex-direction: column; }
    .db-news__item { display: flex; align-items: center; gap: .85rem; padding: .7rem .6rem; margin: 0 -.6rem; border-radius: 14px; transition: background-color .2s; }
    .db-news__item + .db-news__item { border-top: 1px dashed #eef0f3; }
    .db-news__item:hover { background: #f8fafc; }
    .db-news__thumb { width: 52px; height: 52px; flex-shrink: 0; border-radius: 12px; overflow: hidden; background: #eef4fc; color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-size: 18px; }
    .db-news__thumb img { width: 100%; height: 100%; object-fit: cover; }
    .db-news__main { flex: 1; min-width: 0; display: flex; flex-direction: column; }
    .db-news__title { font-size: .85rem; font-weight: 500; color: #1e293b; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; transition: color .2s; }
    .db-news__item:hover .db-news__title { color: #0A6AC9; }
    .db-news__meta { display: flex; align-items: center; gap: .6rem; margin-top: .25rem; font-size: .72rem; color: #94a3b8; }
    .db-news__meta > span:first-child { display: inline-flex; align-items: center; gap: .3rem; }
    .db-pill { padding: .1rem .5rem; border-radius: 9999px; font-size: .66rem; font-weight: 600; }
    .db-pill.is-on { background: #ecfdf5; color: #15803d; }
    .db-pill.is-off { background: #f1f5f9; color: #64748b; }
    .db-news__go { color: #cbd5e1; transition: color .2s, transform .2s; }
    .db-news__item:hover .db-news__go { color: #0A6AC9; transform: translateX(2px); }
</style>
@endpush

@if($analytics['available'])
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    Chart.defaults.font.family = "'Instrument Sans', sans-serif";
    Chart.defaults.color = '#94a3b8';

    // Gradasi isi area di bawah garis
    function gradasi(ctx, warna) {
        const g = ctx.createLinearGradient(0, 0, 0, 260);
        g.addColorStop(0, warna + '40');
        g.addColorStop(1, warna + '00');
        return g;
    }

    const opsiUmum = {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: { position: 'top', align: 'end', labels: { usePointStyle: true, pointStyle: 'circle', boxWidth: 8, boxHeight: 8, padding: 16, font: { size: 12, weight: '600' } } },
            tooltip: { backgroundColor: '#0f172a', padding: 12, cornerRadius: 10, titleFont: { weight: '700' }, boxPadding: 6, usePointStyle: true },
        },
        elements: { line: { tension: .4, borderWidth: 2.5 }, point: { radius: 0, hoverRadius: 5, hoverBorderWidth: 2, hoverBackgroundColor: '#fff' } },
        scales: {
            y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#eef2f7' }, border: { display: false } },
            x: { grid: { display: false }, border: { display: false }, ticks: { maxRotation: 0, autoSkip: true, maxTicksLimit: 8 } },
        },
    };

    // ── Website baru (30 hari terakhir) ─────────────────────────
    const ctxNew = document.getElementById('visitorsChart').getContext('2d');
    const chartNew = new Chart(ctxNew, {
        type: 'line',
        data: {
            labels: @json($analytics['chart']['labels']),
            datasets: [
                { label: 'Visitors', data: @json($analytics['chart']['visitors']), borderColor: '#0A6AC9', backgroundColor: gradasi(ctxNew, '#0A6AC9'), fill: true },
                { label: 'Page Views', data: @json($analytics['chart']['pageViews']), borderColor: '#d4a73a', backgroundColor: gradasi(ctxNew, '#d4a73a'), fill: true },
            ]
        },
        options: opsiUmum,
    });

    let chartOld = null;

    @if($oldWebsite['available'])
    // ── Website lama (2025 Jan-Des vs 2026 Jan-Mei) ─────────────
    const ctxOld = document.getElementById('oldWebsiteChart').getContext('2d');
    chartOld = new Chart(ctxOld, {
        type: 'line',
        data: {
            labels: @json($oldWebsite['labels']),
            datasets: [
                { label: '2025', data: @json($oldWebsite['series2025']), borderColor: '#042c57', backgroundColor: gradasi(ctxOld, '#042c57'), fill: true },
                { label: '2026 (Jan-Mei)', data: @json($oldWebsite['series2026']), borderColor: '#e11d48', backgroundColor: gradasi(ctxOld, '#e11d48'), fill: true, spanGaps: false },
            ]
        },
        options: opsiUmum,
    });
    @endif

    // ── Menu grafik (tab): Semua / Website Baru / Website Lama ──
    const chartTabs = document.querySelectorAll('[data-chart-tab]');
    const chartGrid = document.getElementById('chartGrid');
    const cardNew   = document.getElementById('chartCardNew');
    const cardOld   = document.getElementById('chartCardOld');

    function showCharts(mode) {
        cardNew.classList.toggle('hidden', mode === 'old');
        cardOld.classList.toggle('hidden', mode === 'new');
        chartGrid.classList.toggle('is-all', mode === 'all');
        chartTabs.forEach(btn => btn.classList.toggle('chart-tab-active', btn.dataset.chartTab === mode));
        requestAnimationFrame(() => { chartNew.resize(); if (chartOld) chartOld.resize(); });
    }

    chartTabs.forEach(btn => btn.addEventListener('click', () => showCharts(btn.dataset.chartTab)));
    showCharts('all');
</script>
@endpush
@endif
