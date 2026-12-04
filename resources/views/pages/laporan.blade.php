@extends('layouts.app')

@section('title', 'Laporan - PT PEMA')
@section('meta_description', 'Laporan tahunan dan dokumen resmi PT Pembangunan Aceh (PEMA) — Transparansi dan akuntabilitas perusahaan.')

@push('styles')
<style>
.pdf-viewer-modal {
    backdrop-filter: blur(8px);
}
.pdf-viewer-modal .pdf-container {
    position: absolute;
    top: 60px;
    left: 0;
    right: 0;
    bottom: 0;
    padding: 8px;
    background: #f9fafb;
    overflow: hidden;
}
.pdf-viewer-modal iframe {
    width: 100%;
    height: 100%;
    border: none;
    border-radius: 0.5rem;
    background: #e5e7eb;
}
/* ===== Halaman Laporan (tampilan baru) ===== */
.lp-filter { position: relative; z-index: 5; margin-top: 2.5rem; background: #fff; border: 1px solid #eef0f3; border-radius: 1.25rem; box-shadow: 0 12px 30px -20px rgba(4,44,87,.3); padding: 1rem; display: flex; flex-wrap: wrap; align-items: center; gap: .75rem; }
.lp-search { position: relative; flex: 1; min-width: 220px; }
.lp-search i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; display: flex; }
.lp-search input { width: 100%; height: 46px; padding: 0 14px 0 40px; border: 1px solid #e2e8f0; border-radius: 12px; background: #f8fafc; font-size: .9rem; outline: none; transition: border-color .15s, box-shadow .15s, background-color .15s; }
.lp-search input:focus { background: #fff; border-color: #0A6AC9; box-shadow: 0 0 0 4px rgba(10,106,201,.12); }
.lp-years { display: flex; flex-wrap: wrap; gap: .4rem; }
.lp-year { padding: .55rem .95rem; border-radius: 9999px; border: 1px solid #e2e8f0; background: #fff; font-size: .82rem; font-weight: 600; color: #475569; transition: all .15s; }
.lp-year:hover { border-color: #93c5fd; color: #0A6AC9; }
.lp-year.is-active { background: #0A6AC9; border-color: #0A6AC9; color: #fff; box-shadow: 0 6px 14px -6px rgba(10,106,201,.6); }
.lp-result { font-size: .85rem; color: #64748b; }

.lp-grid { display: grid; gap: 1.5rem; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); }
.lp-card { position: relative; display: flex; flex-direction: column; background: #fff; border: 1px solid #eef0f3; border-radius: 1.25rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); transition: transform .25s, box-shadow .25s, border-color .25s; }
.lp-card:hover { transform: translateY(-4px); box-shadow: 0 24px 40px -24px rgba(4,44,87,.35); border-color: #dbe7f6; }

/* Sampul dokumen */
.lp-cover { position: relative; height: 170px; padding: 1.25rem 1.4rem; color: #fff; overflow: hidden; border-radius: calc(1.25rem - 1px) calc(1.25rem - 1px) 0 0; background: linear-gradient(135deg, #042c57 0%, #0A6AC9 100%); }
.lp-cover::before { content: ''; position: absolute; right: -40px; top: -40px; width: 170px; height: 170px; border-radius: 9999px; background: rgba(255,255,255,.08); }
.lp-cover::after { content: ''; position: absolute; left: 0; bottom: 0; right: 0; height: 4px; background: linear-gradient(90deg, #d4a73a, #e8bf4a); }
.lp-cover__year { position: absolute; right: 1.1rem; bottom: .6rem; font-size: 3.6rem; font-weight: 800; line-height: 1; color: rgba(255,255,255,.14); letter-spacing: -.03em; }
.lp-cover__icon { position: relative; width: 46px; height: 46px; border-radius: 13px; background: rgba(255,255,255,.15); backdrop-filter: blur(4px); display: flex; align-items: center; justify-content: center; font-size: 20px; }
.lp-cover__icon i { display: flex; }
.lp-cover__label { position: relative; margin-top: .9rem; font-size: .7rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: #e8bf4a; }
.lp-cover__brand { position: relative; font-size: .8rem; color: rgba(255,255,255,.75); margin-top: .15rem; }
.lp-card:nth-child(3n+2) .lp-cover { background: linear-gradient(135deg, #063a6e 0%, #0b7fb8 100%); }
.lp-card:nth-child(3n+3) .lp-cover { background: linear-gradient(135deg, #0b3b5e 0%, #1d6fa5 100%); }

.lp-body { padding: 1.25rem 1.4rem 1.4rem; display: flex; flex-direction: column; flex: 1; }
.lp-meta { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem; margin-bottom: .65rem; }
.lp-chip { display: inline-flex; align-items: center; gap: .3rem; padding: .2rem .6rem; border-radius: 9999px; font-size: .72rem; font-weight: 600; background: #f1f5f9; color: #475569; }
.lp-chip i { display: flex; font-size: 11px; }
.lp-chip--ok { background: #eef4fc; color: #0A6AC9; }
.lp-chip--soon { background: #fffbeb; color: #b45309; }
.lp-title { font-size: 1.05rem; font-weight: 700; color: #0f172a; line-height: 1.4; transition: color .15s; }
.lp-card:hover .lp-title { color: #0A6AC9; }
.lp-desc { font-size: .875rem; color: #64748b; line-height: 1.65; margin-top: .45rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
.lp-actions { display: flex; gap: .6rem; margin-top: auto; padding-top: 1.1rem; }
.lp-btn { flex: 1; display: inline-flex; align-items: center; justify-content: center; gap: .45rem; padding: .7rem 1rem; border-radius: 12px; font-size: .85rem; font-weight: 600; transition: background-color .15s, color .15s, box-shadow .15s; }
.lp-btn i { display: flex; }
.lp-btn--primary { background: #0A6AC9; color: #fff; box-shadow: 0 8px 18px -10px rgba(10,106,201,.7); }
.lp-btn--primary:hover { background: #0858a8; }
.lp-btn--soft { background: #f0f6fd; color: #0A6AC9; }
.lp-btn--soft:hover { background: #e0edfb; }
.lp-btn--disabled { background: #f8fafc; color: #94a3b8; border: 1px dashed #e2e8f0; cursor: not-allowed; }

.lp-empty { text-align: center; padding: 4rem 1rem; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 1.25rem; }
</style>
@endpush

@section('content')
<!-- Page Header -->
<section class="relative pt-20 pb-16 lg:pb-20 bg-pema-800 overflow-hidden">
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-0 -right-20 w-96 h-96 bg-gold-500/30 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 -left-20 w-80 h-80 bg-pema-400/20 rounded-full blur-3xl"></div>
    </div>
    <div class="absolute inset-0 opacity-[0.03]"
         style="background-image: linear-gradient(rgba(255,255,255,.1) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.1) 1px, transparent 1px); background-size: 60px 60px;">
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12">
        <div class="max-w-3xl">
            <div class="animate-fade-in-up">
                <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-white/10 backdrop-blur-sm rounded-full text-gold-400 text-sm font-medium">
                    Dokumen
                </span>
            </div>
            <h1 class="animate-fade-in-up delay-100 text-3xl sm:text-4xl lg:text-5xl font-heading font-bold text-white mt-4 mb-4">
                <span class="gradient-gold">Laporan</span> perusahaan
            </h1>
            <p class="animate-fade-in-up delay-200 text-gray-300 text-lg max-w-2xl">
                Laporan tahunan dan dokumen resmi PT Pembangunan Aceh (PEMA) sebagai wujud transparansi dan akuntabilitas perusahaan.
            </p>
        </div>
    </div>
</section>

<!-- Filter & Daftar Laporan -->
<section class="pb-16 lg:pb-24 bg-white" x-data="{ previewUrl: '', downloadUrl: '', previewTitle: '', showPreview: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Pencarian & filter tahun --}}
        <form method="GET" action="{{ url()->current() }}" class="lp-filter">
            @if(request('year'))<input type="hidden" name="year" value="{{ request('year') }}">@endif
            <div class="lp-search">
                <i class="fi fi-rs-search"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul laporan..." aria-label="Cari laporan">
            </div>
            @if($years && $years->count() > 0)
                <div class="lp-years" role="group" aria-label="Filter tahun">
                    <a href="{{ url()->current() . (request('search') ? '?' . http_build_query(['search' => request('search')]) : '') }}"
                       class="lp-year {{ request('year') ? '' : 'is-active' }}">Semua</a>
                    @foreach($years as $y)
                        <a href="{{ url()->current() . '?' . http_build_query(array_filter(['year' => $y, 'search' => request('search')])) }}"
                           class="lp-year {{ (string) request('year') === (string) $y ? 'is-active' : '' }}">{{ $y }}</a>
                    @endforeach
                </div>
            @endif
        </form>

        <div class="flex flex-wrap items-center justify-between gap-2 mt-8 mb-5">
            <p class="lp-result">
                Menampilkan <b class="text-gray-900">{{ $reports->total() }}</b> laporan
                @if(request('year')) tahun <b class="text-gray-900">{{ request('year') }}</b>@endif
                @if(request('search')) untuk "<b class="text-gray-900">{{ request('search') }}</b>"@endif
            </p>
            @if(request('search') || request('year'))
                <a href="{{ url()->current() }}" class="text-sm font-medium text-pema-500 hover:text-pema-600">
                    <i class="fi fi-rs-cross-small"></i> Hapus filter
                </a>
            @endif
        </div>

        @if($reports->count() > 0)
            <div class="lp-grid">
                @foreach($reports as $report)
                    @php
                        $adaFile = $report->file && \Illuminate\Support\Facades\Storage::disk('public')->exists($report->file);
                        $ukuran = $adaFile ? \Illuminate\Support\Facades\Storage::disk('public')->size($report->file) : 0;
                        $ukuranTeks = $ukuran >= 1048576 ? number_format($ukuran / 1048576, 1, ',', '.') . ' MB' : ($ukuran ? number_format($ukuran / 1024, 0, ',', '.') . ' KB' : null);
                        $ext = $adaFile ? strtoupper(pathinfo($report->file, PATHINFO_EXTENSION)) : 'PDF';
                    @endphp
                    <article class="lp-card">
                        {{-- Sampul --}}
                        <div class="lp-cover">
                            <div class="lp-cover__icon"><i class="fi fi-rs-file-pdf"></i></div>
                            <p class="lp-cover__label">Laporan {{ $report->year }}</p>
                            <p class="lp-cover__brand">PT Pembangunan Aceh (Perseroda)</p>
                            <span class="lp-cover__year">{{ $report->year }}</span>
                        </div>

                        {{-- Isi --}}
                        <div class="lp-body">
                            <div class="lp-meta">
                                <span class="lp-chip"><i class="fi fi-rs-calendar"></i> {{ $report->year }}</span>
                                @if($adaFile)
                                    <span class="lp-chip lp-chip--ok"><i class="fi fi-rs-document"></i> {{ $ext }}{{ $ukuranTeks ? ' · ' . $ukuranTeks : '' }}</span>
                                @else
                                    <span class="lp-chip lp-chip--soon"><i class="fi fi-rs-clock"></i> Segera tersedia</span>
                                @endif
                            </div>
                            <h3 class="font-heading lp-title">{{ $report->title }}</h3>
                            <p class="lp-desc">{{ $report->description ?: 'Dokumen resmi PT Pembangunan Aceh (PEMA).' }}</p>

                            <div class="lp-actions">
                                @if($adaFile)
                                    <button type="button" class="lp-btn lp-btn--soft"
                                            @click="previewUrl = @js(route('laporan.view', $report)); downloadUrl = @js(route('laporan.download', $report)); previewTitle = @js($report->title); showPreview = true">
                                        <i class="fi fi-rs-eye"></i> Lihat
                                    </button>
                                    <a href="{{ route('laporan.download', $report) }}" class="lp-btn lp-btn--primary">
                                        <i class="fi fi-rs-download"></i> Unduh
                                    </a>
                                @else
                                    <span class="lp-btn lp-btn--disabled" title="File laporan belum diunggah">
                                        <i class="fi fi-rs-lock"></i> Dokumen belum tersedia
                                    </span>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
           <!-- Tombol Navigasi Halaman -->
            @if($reports->hasPages())
    <div class="flex flex-col items-center gap-4 mt-12">
        <p class="text-sm text-gray-500">
            Halaman <span class="font-semibold text-gray-900">{{ $reports->currentPage() }}</span>
            dari <span class="font-semibold text-gray-900">{{ $reports->lastPage() }}</span>
        </p>

        <div class="flex justify-center items-center gap-4">
            @if(!$reports->onFirstPage())
                <a href="{{ $reports->previousPageUrl() }}" class="btn-nav-prev">
                    <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Laporan Sebelumnya
                </a>
            @endif

            @if($reports->hasMorePages())
                <a href="{{ $reports->nextPageUrl() }}" class="btn-nav-next">
                    Lihat Laporan Selanjutnya
                    <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            @endif
        </div>
    </div>
    @endif

        @else
            <!-- Empty State -->
            <div class="lp-empty">
                <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-sm">
                    <i class="fi fi-rs-file-chart-pie text-pema-300 text-3xl"></i>
                </div>
                @if(request('search') || request('year'))
                    <h3 class="font-heading font-semibold text-lg text-gray-900 mb-1">Laporan tidak ditemukan</h3>
                    <p class="text-gray-500 text-sm max-w-md mx-auto">Coba kata kunci atau tahun lain.</p>
                    <a href="{{ url()->current() }}" class="inline-block mt-4 text-sm font-semibold text-pema-500 hover:text-pema-600">Lihat semua laporan</a>
                @else
                    <h3 class="font-heading font-semibold text-lg text-gray-900 mb-1">Belum Ada Laporan</h3>
                    <p class="text-gray-500 text-sm max-w-md mx-auto">Belum ada laporan yang tersedia. Silakan kunjungi halaman ini kembali di lain waktu.</p>
                @endif
            </div>
        @endif
    </div>

    <!-- PDF Preview Modal -->
    <div x-show="showPreview" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 pdf-viewer-modal"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @keydown.escape.window="showPreview = false">
        
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-black/80" @click="showPreview = false"></div>
        
        <!-- Modal Content -->
        <div class="relative w-full h-full max-w-6xl bg-white rounded-2xl shadow-2xl overflow-hidden flex flex-col"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100">
            
            <!-- Header -->
            <div class="flex items-center justify-between px-6 py-4 bg-white border-b border-gray-100 flex-shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center">
                        <i class="fi fi-rs-file-pdf text-gray-500"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-semibold text-gray-900 text-sm" x-text="previewTitle"></h3>
                        <p class="text-xs text-gray-400">Dokumen PT PEMA</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <a :href="downloadUrl"
                       class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors inline-flex items-center gap-2">
                        <i class="fi fi-rs-download text-sm"></i>
                        Unduh
                    </a>
                    <button @click="showPreview = false"
                            class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-xl transition-colors">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
            
            <!-- PDF Viewer -->
            <div class="pdf-container">
                <iframe :src="previewUrl" x-show="showPreview"></iframe>
            </div>
        </div>
    </div>
</section>
@endsection
