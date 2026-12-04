@extends('layouts.app')

@section('title', 'Pengumuman - PT PEMA')
@section('meta_description', 'Pengumuman resmi PT Pembangunan Aceh (PEMA) — Informasi terbaru dan pengumuman resmi perusahaan.')

@push('styles')
<style>
/* ===== Halaman Pengumuman (gaya sama dengan halaman Laporan) ===== */
.pg-filter { position: relative; z-index: 5; margin-top: 2.5rem; background: #fff; border: 1px solid #eef0f3; border-radius: 1.25rem; box-shadow: 0 12px 30px -20px rgba(4,44,87,.3); padding: 1rem; display: flex; flex-wrap: wrap; align-items: center; gap: .75rem; }
.pg-search { position: relative; flex: 1; min-width: 220px; }
.pg-search i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; display: flex; }
.pg-search input { width: 100%; height: 46px; padding: 0 14px 0 40px; border: 1px solid #e2e8f0; border-radius: 12px; background: #f8fafc; font-size: .9rem; outline: none; transition: border-color .15s, box-shadow .15s, background-color .15s; }
.pg-search input:focus { background: #fff; border-color: #0A6AC9; box-shadow: 0 0 0 4px rgba(10,106,201,.12); }
.pg-years { display: flex; flex-wrap: wrap; gap: .4rem; }
.pg-year { padding: .55rem .95rem; border-radius: 9999px; border: 1px solid #e2e8f0; background: #fff; font-size: .82rem; font-weight: 600; color: #475569; transition: all .15s; }
.pg-year:hover { border-color: #93c5fd; color: #0A6AC9; }
.pg-year.is-active { background: #0A6AC9; border-color: #0A6AC9; color: #fff; box-shadow: 0 6px 14px -6px rgba(10,106,201,.6); }
.pg-result { font-size: .85rem; color: #64748b; }

.pg-grid { display: grid; gap: 1.5rem; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); }
.pg-card { position: relative; display: flex; flex-direction: column; background: #fff; border: 1px solid #eef0f3; border-radius: 1.25rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); transition: transform .25s, box-shadow .25s, border-color .25s; }
.pg-card:hover { transform: translateY(-4px); box-shadow: 0 24px 40px -24px rgba(4,44,87,.35); border-color: #dbe7f6; }

/* Sampul */
.pg-cover { position: relative; display: block; height: 170px; padding: 1.25rem 1.4rem; color: #fff; overflow: hidden; border-radius: calc(1.25rem - 1px) calc(1.25rem - 1px) 0 0; background: linear-gradient(135deg, #042c57 0%, #0A6AC9 100%); }
.pg-cover__img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform .6s cubic-bezier(.25,1,.5,1); }
.pg-card:hover .pg-cover__img { transform: scale(1.06); }
.pg-cover__shade { position: absolute; inset: 0; background: linear-gradient(135deg, rgba(4,44,87,.92) 0%, rgba(4,44,87,.55) 60%, rgba(10,106,201,.35) 100%); }
.pg-cover::before { content: ''; position: absolute; right: -40px; top: -40px; width: 170px; height: 170px; border-radius: 9999px; background: rgba(255,255,255,.08); z-index: 1; }
.pg-cover::after { content: ''; position: absolute; left: 0; bottom: 0; right: 0; height: 4px; background: linear-gradient(90deg, #d4a73a, #e8bf4a); z-index: 2; }
.pg-cover__day { position: absolute; z-index: 1; right: 1.1rem; bottom: .55rem; font-size: 3.6rem; font-weight: 800; line-height: 1; color: rgba(255,255,255,.16); letter-spacing: -.03em; }
.pg-cover__icon { position: relative; z-index: 1; width: 46px; height: 46px; border-radius: 13px; background: rgba(255,255,255,.15); backdrop-filter: blur(4px); display: flex; align-items: center; justify-content: center; font-size: 20px; }
.pg-cover__icon i { display: flex; }
.pg-cover__label { position: relative; z-index: 1; margin-top: .9rem; font-size: .7rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: #e8bf4a; }
.pg-cover__brand { position: relative; z-index: 1; font-size: .8rem; color: rgba(255,255,255,.8); margin-top: .15rem; }
.pg-card:nth-child(3n+2) .pg-cover { background: linear-gradient(135deg, #063a6e 0%, #0b7fb8 100%); }
.pg-card:nth-child(3n+3) .pg-cover { background: linear-gradient(135deg, #0b3b5e 0%, #1d6fa5 100%); }

.pg-body { padding: 1.25rem 1.4rem 1.4rem; display: flex; flex-direction: column; flex: 1; }
.pg-meta { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem; margin-bottom: .65rem; }
.pg-chip { display: inline-flex; align-items: center; gap: .3rem; padding: .2rem .6rem; border-radius: 9999px; font-size: .72rem; font-weight: 600; background: #f1f5f9; color: #475569; }
.pg-chip i { display: flex; font-size: 11px; }
.pg-chip--new { background: #fffbeb; color: #b45309; }
.pg-title { font-size: 1.05rem; font-weight: 700; color: #0f172a; line-height: 1.4; transition: color .15s; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.pg-card:hover .pg-title { color: #0A6AC9; }
.pg-desc { font-size: .875rem; color: #64748b; line-height: 1.65; margin-top: .45rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
.pg-actions { display: flex; gap: .6rem; margin-top: auto; padding-top: 1.1rem; }
.pg-btn { flex: 1; display: inline-flex; align-items: center; justify-content: center; gap: .45rem; padding: .7rem 1rem; border-radius: 12px; font-size: .85rem; font-weight: 600; background: #0A6AC9; color: #fff; box-shadow: 0 8px 18px -10px rgba(10,106,201,.7); transition: background-color .15s; }
.pg-btn i { display: flex; transition: transform .25s cubic-bezier(.25,1,.5,1); }
.pg-btn:hover { background: #0858a8; }
.pg-btn:hover i { transform: translateX(4px); }

.pg-empty { text-align: center; padding: 4rem 1rem; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 1.25rem; }
</style>
@endpush

@section('content')
<!-- Page Header -->
<section class="relative pt-20 pb-16 lg:pb-20 bg-pema-800 overflow-hidden">
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-0 -right-20 w-80 h-80 bg-gold-500/30 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-pema-400/20 rounded-full blur-3xl"></div>
    </div>
    <div class="absolute inset-0 opacity-[0.03]"
         style="background-image: linear-gradient(rgba(255,255,255,.1) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.1) 1px, transparent 1px); background-size: 60px 60px;">
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12">
        <div class="max-w-3xl">
            <div class="animate-fade-in-up">
                <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-white/10 backdrop-blur-sm rounded-full text-gold-400 text-sm font-medium">
                    Informasi
                </span>
            </div>
            <h1 class="animate-fade-in-up delay-100 text-3xl sm:text-4xl lg:text-5xl font-heading font-bold text-white mt-4 mb-4">
                <span class="gradient-gold">Pengumuman</span> resmi
            </h1>
            <p class="animate-fade-in-up delay-200 text-gray-300 text-lg max-w-2xl">
                Informasi dan pengumuman resmi terkait kegiatan, kebijakan, dan perkembangan terbaru PT Pembangunan Aceh (PEMA).
            </p>
        </div>
    </div>
</section>

<!-- Filter & Daftar Pengumuman -->
<section class="pb-16 lg:pb-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Pencarian & filter tahun --}}
        <form method="GET" action="{{ url()->current() }}" class="pg-filter">
            @if(request('year'))<input type="hidden" name="year" value="{{ request('year') }}">@endif
            <div class="pg-search">
                <i class="fi fi-rs-search"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul pengumuman..." aria-label="Cari pengumuman">
            </div>
            @if(isset($years) && $years->count() > 0)
                <div class="pg-years" role="group" aria-label="Filter tahun">
                    <a href="{{ url()->current() . (request('search') ? '?' . http_build_query(['search' => request('search')]) : '') }}"
                       class="pg-year {{ request('year') ? '' : 'is-active' }}">Semua</a>
                    @foreach($years as $y)
                        <a href="{{ url()->current() . '?' . http_build_query(array_filter(['year' => $y, 'search' => request('search')])) }}"
                           class="pg-year {{ (string) request('year') === (string) $y ? 'is-active' : '' }}">{{ $y }}</a>
                    @endforeach
                </div>
            @endif
        </form>

        <div class="flex flex-wrap items-center justify-between gap-2 mt-8 mb-5">
            <p class="pg-result">
                Menampilkan <b class="text-gray-900">{{ $newsList->total() }}</b> pengumuman
                @if(request('year')) tahun <b class="text-gray-900">{{ request('year') }}</b>@endif
                @if(request('search')) untuk "<b class="text-gray-900">{{ request('search') }}</b>"@endif
            </p>
            @if(request('search') || request('year'))
                <a href="{{ url()->current() }}" class="text-sm font-medium text-pema-500 hover:text-pema-600">
                    <i class="fi fi-rs-cross-small"></i> Hapus filter
                </a>
            @endif
        </div>

        @if($newsList->count() > 0)
            <div class="pg-grid">
                @foreach($newsList as $news)
                    @php
                        $tgl = $news->date ? ($news->date instanceof \Carbon\Carbon ? $news->date : \Carbon\Carbon::parse($news->date)) : $news->created_at;
                        $baru = $tgl && $tgl->greaterThanOrEqualTo(now()->subDays(14));
                        $ringkas = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $news->content)))), 160);
                    @endphp
                    <article class="pg-card">
                        {{-- Sampul (foto pengumuman bila ada, dengan lapisan biru) --}}
                        <a href="{{ route('pengumuman.detail', $news) }}" class="pg-cover">
                            @if($news->image)
                                <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" class="pg-cover__img" loading="lazy">
                                <div class="pg-cover__shade"></div>
                            @endif
                            <div class="pg-cover__icon"><i class="fi fi-rs-megaphone"></i></div>
                            <p class="pg-cover__label">Pengumuman {{ $tgl?->format('Y') }}</p>
                            <p class="pg-cover__brand">PT Pembangunan Aceh (Perseroda)</p>
                            @if($tgl)<span class="pg-cover__day">{{ $tgl->format('d') }}</span>@endif
                        </a>

                        {{-- Isi --}}
                        <div class="pg-body">
                            <div class="pg-meta">
                                @if($tgl)<span class="pg-chip"><i class="fi fi-rs-calendar"></i> {{ $tgl->translatedFormat('d M Y') }}</span>@endif
                                @if($news->author)<span class="pg-chip"><i class="fi fi-rs-user"></i> {{ Str::limit($news->author, 22) }}</span>@endif
                                @if($baru)<span class="pg-chip pg-chip--new"><i class="fi fi-rs-bell"></i> Terbaru</span>@endif
                            </div>
                            <h3 class="font-heading pg-title">
                                <a href="{{ route('pengumuman.detail', $news) }}">{{ $news->title }}</a>
                            </h3>
                            <p class="pg-desc">{{ $ringkas ?: 'Pengumuman resmi PT Pembangunan Aceh (PEMA).' }}</p>

                            <div class="pg-actions">
                                <a href="{{ route('pengumuman.detail', $news) }}" class="pg-btn">
                                    Baca Pengumuman <i class="fi fi-rs-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Tombol Navigasi Halaman -->
            @if($newsList->hasPages())
                <div class="flex flex-col items-center gap-4 mt-12">
                    <p class="text-sm text-gray-500">
                        Halaman <span class="font-semibold text-gray-900">{{ $newsList->currentPage() }}</span>
                        dari <span class="font-semibold text-gray-900">{{ $newsList->lastPage() }}</span>
                    </p>
                    <div class="flex justify-center items-center gap-4">
                        @if(!$newsList->onFirstPage())
                            <a href="{{ $newsList->previousPageUrl() }}" class="btn-nav-prev">
                                <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                Pengumuman Sebelumnya
                            </a>
                        @endif
                        @if($newsList->hasMorePages())
                            <a href="{{ $newsList->nextPageUrl() }}" class="btn-nav-next">
                                Lihat Pengumuman Selanjutnya
                                <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        @else
            <!-- Empty State -->
            <div class="pg-empty">
                <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-sm">
                    <i class="fi fi-rs-megaphone text-pema-300 text-3xl"></i>
                </div>
                @if(request('search') || request('year'))
                    <h3 class="font-heading font-semibold text-lg text-gray-900 mb-1">Pengumuman tidak ditemukan</h3>
                    <p class="text-gray-500 text-sm max-w-md mx-auto">Coba kata kunci atau tahun lain.</p>
                    <a href="{{ url()->current() }}" class="inline-block mt-4 text-sm font-semibold text-pema-500 hover:text-pema-600">Lihat semua pengumuman</a>
                @else
                    <h3 class="font-heading font-semibold text-lg text-gray-900 mb-1">Belum Ada Pengumuman</h3>
                    <p class="text-gray-500 text-sm max-w-md mx-auto">Saat ini belum ada pengumuman yang tersedia. Silakan kunjungi halaman ini kembali di lain waktu.</p>
                @endif
            </div>
        @endif
    </div>
</section>
@endsection
