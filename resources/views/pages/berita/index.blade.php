@extends('layouts.app')

@section('title', 'Berita - PT PEMA')
@section('meta_description', 'Berita dan informasi terbaru dari PT Pembangunan Aceh (PEMA) — perkembangan terkini seputar kegiatan perusahaan dan pembangunan Aceh.')

@section('content')
@php
    $tglBerita = fn ($n) => $n->date ? ($n->date instanceof \Carbon\Carbon ? $n->date : \Carbon\Carbon::parse($n->date)) : $n->created_at;
    $ringkas = fn ($n, $max = 150) => \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($n->content)))), $max);
    $sortAktif = request('sort_by', 'created_at') . '-' . request('sort_dir', 'desc');
    $adaFilter = request('search') || request('year') || request('sort_by');
    // Berita utama (besar) hanya di halaman pertama tanpa filter
    $utama = (! $adaFilter && $newsList->onFirstPage() && $newsList->count() > 1) ? $newsList->first() : null;
    $daftar = $utama ? $newsList->slice(1) : $newsList;
@endphp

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
                    Informasi
                </span>
            </div>
            <h1 class="animate-fade-in-up delay-100 text-3xl sm:text-4xl lg:text-5xl font-heading font-bold text-white mt-4 mb-4">
                <span class="gradient-gold">Berita</span> Terbaru
            </h1>
            <p class="animate-fade-in-up delay-200 text-gray-300 text-lg max-w-2xl">
                Ikuti perkembangan dan kegiatan terbaru PT Pembangunan Aceh (PEMA) dalam mendorong pembangunan dan perekonomian Aceh.
            </p>
        </div>
    </div>
</section>

<section class="bn-wrap">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Pencarian & filter --}}
        <form method="GET" action="{{ url()->current() }}" class="bn-toolbar">
            <div class="bn-search">
                <i class="fi fi-rs-search"></i>
                <input type="text" name="search" placeholder="Cari judul berita..." value="{{ request('search') }}">
            </div>
            @if($years && $years->count() > 0)
                <div class="bn-select">
                    <i class="fi fi-rs-calendar"></i>
                    <select name="year" onchange="this.form.submit()">
                        <option value="">Semua Tahun</option>
                        @foreach($years as $y)
                            <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="bn-select">
                <i class="fi fi-rs-sort-amount-down"></i>
                <select onchange="var p=this.value.split('-');this.form.sort_by.value=p[0];this.form.sort_dir.value=p[1];this.form.submit()">
                    <option value="created_at-desc" {{ $sortAktif === 'created_at-desc' ? 'selected' : '' }}>Terbaru</option>
                    <option value="created_at-asc" {{ $sortAktif === 'created_at-asc' ? 'selected' : '' }}>Terlama</option>
                    <option value="title-asc" {{ $sortAktif === 'title-asc' ? 'selected' : '' }}>Judul A–Z</option>
                    <option value="title-desc" {{ $sortAktif === 'title-desc' ? 'selected' : '' }}>Judul Z–A</option>
                </select>
                <input type="hidden" name="sort_by" value="{{ request('sort_by', 'created_at') }}">
                <input type="hidden" name="sort_dir" value="{{ request('sort_dir', 'desc') }}">
            </div>
            <button type="submit" class="bn-btn"><i class="fi fi-rs-search"></i> <span>Cari</span></button>
            @if($adaFilter)
                <a href="{{ url()->current() }}" class="bn-reset"><i class="fi fi-rs-cross-small"></i> Reset</a>
            @endif
        </form>

        @if($newsList->count() > 0)
            {{-- Info hasil --}}
            <div class="bn-info">
                @if($adaFilter)
                    Menampilkan <b>{{ $newsList->total() }}</b> berita
                    @if(request('search')) untuk "<b>{{ request('search') }}</b>"@endif
                    @if(request('year')) tahun <b>{{ request('year') }}</b>@endif
                @else
                    <b>{{ $newsList->total() }}</b> berita dipublikasikan
                @endif
            </div>

            {{-- Berita utama --}}
            @if($utama)
                <a href="{{ route('berita.detail', $utama) }}" class="bn-feat group">
                    <div class="bn-feat__media">
                        @if($utama->image)
                            <img class="bn-img" src="{{ asset('storage/' . $utama->image) }}" alt="{{ $utama->title }}">
                        @else
                            <div class="bn-noimg"><i class="fi fi-rs-newspaper"></i></div>
                        @endif
                        <span class="bn-tag bn-tag--gold"><i class="fi fi-rs-star"></i> Berita Utama</span>
                    </div>
                    <div class="bn-feat__body">
                        <div class="bn-meta">
                            <span><i class="fi fi-rs-calendar"></i> {{ $tglBerita($utama)?->translatedFormat('d F Y') }}</span>
                            @if($utama->author)<span><i class="fi fi-rs-user"></i> {{ $utama->author }}</span>@endif
                        </div>
                        <h2 class="font-heading bn-feat__title">{{ $utama->title }}</h2>
                        <p class="bn-feat__text">{{ $ringkas($utama, 260) }}</p>
                        <span class="bn-more">Baca Selengkapnya <i class="fi fi-rs-arrow-right"></i></span>
                    </div>
                </a>
            @endif

            {{-- Daftar berita --}}
            @if($daftar->count())
                <div class="bn-grid">
                    @foreach($daftar as $news)
                        @php $tgl = $tglBerita($news); @endphp
                        <a href="{{ route('berita.detail', $news) }}" class="bn-card" style="--i: {{ $loop->index }}">
                            <div class="bn-card__media">
                                @if($news->image)
                                    <img class="bn-img" src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" loading="lazy">
                                @else
                                    <div class="bn-noimg"><i class="fi fi-rs-newspaper"></i></div>
                                @endif
                                <span class="bn-glass bn-glass--left"><i class="fi fi-rs-newspaper"></i> {{ ucfirst($news->type ?: 'Berita') }}</span>                            </div>
                            <div class="bn-card__body">
                                <div class="bn-card__meta">
                                    @if($tgl)<span><i class="fi fi-rs-calendar"></i> {{ $tgl->translatedFormat('d M Y') }}</span>@endif
                                    @if($news->author)<span class="bn-card__dot"></span><span class="truncate">{{ $news->author }}</span>@endif
                                </div>
                                <h3 class="font-heading bn-card__title">{{ $news->title }}</h3>
                                <p class="bn-card__text">{{ $ringkas($news) }}</p>
                                <div class="bn-card__foot">
                                    <span class="bn-card__read">Baca Selengkapnya</span>
                                    <span class="bn-card__arrow"><i class="fi fi-rs-arrow-up-right"></i></span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif

            {{-- Navigasi halaman --}}
            @if($newsList->hasPages())
                @php
                    $hal = $newsList->currentPage();
                    $akhir = $newsList->lastPage();
                    $nomor = collect(range(max(1, $hal - 2), min($akhir, $hal + 2)));
                @endphp
                <nav class="bn-pager" aria-label="Navigasi halaman berita">
                    @if($newsList->onFirstPage())
                        <span class="bn-pg bn-pg--nav is-disabled"><i class="fi fi-rs-angle-left"></i> <span>Sebelumnya</span></span>
                    @else
                        <a href="{{ $newsList->previousPageUrl() }}" class="bn-pg bn-pg--nav"><i class="fi fi-rs-angle-left"></i> <span>Sebelumnya</span></a>
                    @endif

                    <div class="bn-pg__nums">
                        @if($nomor->first() > 1)
                            <a href="{{ $newsList->url(1) }}" class="bn-pg">1</a>
                            @if($nomor->first() > 2)<span class="bn-pg__dots">…</span>@endif
                        @endif
                        @foreach($nomor as $n)
                            @if($n === $hal)
                                <span class="bn-pg is-active" aria-current="page">{{ $n }}</span>
                            @else
                                <a href="{{ $newsList->url($n) }}" class="bn-pg">{{ $n }}</a>
                            @endif
                        @endforeach
                        @if($nomor->last() < $akhir)
                            @if($nomor->last() < $akhir - 1)<span class="bn-pg__dots">…</span>@endif
                            <a href="{{ $newsList->url($akhir) }}" class="bn-pg">{{ $akhir }}</a>
                        @endif
                    </div>

                    @if($newsList->hasMorePages())
                        <a href="{{ $newsList->nextPageUrl() }}" class="bn-pg bn-pg--nav"><span>Selanjutnya</span> <i class="fi fi-rs-angle-right"></i></a>
                    @else
                        <span class="bn-pg bn-pg--nav is-disabled"><span>Selanjutnya</span> <i class="fi fi-rs-angle-right"></i></span>
                    @endif
                </nav>
            @endif
        @else
            <!-- Empty State -->
            <div class="bn-empty">
                <div class="bn-empty__icon"><i class="fi fi-rs-{{ $adaFilter ? 'search' : 'newspaper' }}"></i></div>
                @if($adaFilter)
                    <h3 class="font-heading">Berita tidak ditemukan</h3>
                    <p>Tidak ada berita yang sesuai dengan pencarian Anda. Coba kata kunci lain atau tampilkan semua berita.</p>
                    <a href="{{ url()->current() }}" class="bn-btn mt-5"><i class="fi fi-rs-refresh"></i> <span>Tampilkan Semua Berita</span></a>
                @else
                    <h3 class="font-heading">Belum Ada Berita</h3>
                    <p>Belum ada berita yang dipublikasikan saat ini. Silakan kunjungi kembali halaman ini untuk mendapatkan informasi terbaru dari PT PEMA.</p>
                @endif
            </div>
        @endif
    </div>
</section>

@push('styles')
<style>
    .bn-wrap { background: #f6f8fb; padding-bottom: 5rem; }

    /* Toolbar pencarian */
    .bn-toolbar { position: relative; z-index: 5; margin-top: 2.5rem; display: flex; flex-wrap: wrap; gap: .65rem; align-items: center; padding: .75rem; background: #fff; border: 1px solid #eef0f3; border-radius: 1.25rem; box-shadow: 0 24px 48px -28px rgba(4,44,87,.45); }
    .bn-search { position: relative; flex: 1; min-width: 220px; }
    .bn-search i, .bn-select i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 14px; display: flex; pointer-events: none; }
    .bn-search input, .bn-select select { width: 100%; height: 46px; border: 1px solid #e2e8f0; border-radius: 12px; background: #f8fafc; font-size: .875rem; color: #0f172a; outline: none; transition: border-color .15s, box-shadow .15s, background-color .15s; }
    .bn-search input { padding: 0 14px 0 40px; }
    .bn-select { position: relative; }
    .bn-select select { padding: 0 34px 0 38px; min-width: 160px; cursor: pointer; appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; background-size: 14px; }
    .bn-search input:focus, .bn-select select:focus { background-color: #fff; border-color: #0A6AC9; box-shadow: 0 0 0 3px rgba(10,106,201,.12); }
    .bn-btn { display: inline-flex; align-items: center; justify-content: center; gap: .45rem; height: 46px; padding: 0 1.25rem; border-radius: 12px; background: #0A6AC9; color: #fff; font-size: .875rem; font-weight: 600; transition: background-color .15s, box-shadow .15s; }
    .bn-btn:hover { background: #0857a6; box-shadow: 0 10px 20px -10px rgba(10,106,201,.6); }
    .bn-btn i, .bn-reset i { display: flex; }
    .bn-reset { display: inline-flex; align-items: center; gap: .3rem; height: 46px; padding: 0 1rem; border-radius: 12px; border: 1px solid #e2e8f0; color: #475569; font-size: .85rem; font-weight: 600; }
    .bn-reset:hover { background: #f8fafc; }
    @media (max-width: 640px) { .bn-select { flex: 1; } .bn-select select { min-width: 0; } .bn-btn { flex: 1; } }

    .bn-info { margin: 2rem 0 1.25rem; font-size: .875rem; color: #64748b; }
    .bn-info b { color: #0f172a; }

    /* Gambar: bingkai mengikuti ukuran asli foto (tidak terpotong, tanpa ruang kosong) */
    .bn-img { position: relative; z-index: 0; display: block; width: 100%; height: auto; transition: transform .6s cubic-bezier(.25,1,.5,1); }
    .bn-noimg { position: relative; aspect-ratio: 16 / 10; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #eef4fc, #dbe7f6); color: #93c5fd; font-size: 2.5rem; }
    .bn-noimg i { display: flex; }

    /* Berita utama */
    .bn-feat { position: relative; display: grid; background: #fff; border: 1px solid #eef0f3; border-radius: 1.5rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); margin-bottom: 1.75rem; transition: box-shadow .3s, transform .3s; }
    @media (min-width: 1024px) { .bn-feat { grid-template-columns: 1fr 1fr; align-items: center; } .bn-feat__media { border-radius: calc(1.5rem - 1px) 0 0 calc(1.5rem - 1px); } }
    .bn-feat:hover { transform: translateY(-4px); box-shadow: 0 30px 50px -30px rgba(4,44,87,.45); }
    .bn-feat__media { position: relative; overflow: hidden; border-radius: calc(1.5rem - 1px) calc(1.5rem - 1px) 0 0; align-self: stretch; display: flex; align-items: center; background: #f1f5f9; }
    .bn-feat__media .bn-img, .bn-feat__media .bn-noimg { width: 100%; }
    .bn-feat:hover .bn-img { transform: scale(1.04); }
    .bn-feat__body { padding: 1.4rem 1.5rem; display: flex; flex-direction: column; justify-content: center; }
    @media (min-width: 1024px) { .bn-feat__body { padding: 1.6rem 1.9rem; } }
    .bn-feat__title { font-size: clamp(1.15rem, 1.8vw, 1.4rem); font-weight: 700; line-height: 1.35; color: #0f172a; margin-top: .6rem; transition: color .2s; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .bn-feat:hover .bn-feat__title { color: #0A6AC9; }
    .bn-feat__text { font-size: .88rem; line-height: 1.65; color: #64748b; margin-top: .6rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .bn-feat .bn-more { margin-top: 1rem; padding-top: 0; }

    .bn-tag { position: absolute; z-index: 2; top: 1rem; left: 1rem; display: inline-flex; align-items: center; gap: .35rem; padding: .35rem .75rem; border-radius: 9999px; font-size: .72rem; font-weight: 700; }
    .bn-tag i { display: flex; font-size: 11px; }
    .bn-tag--gold { background: #e8bf4a; color: #042c57; box-shadow: 0 8px 18px -8px rgba(180,130,50,.8); }

    .bn-meta { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem 1rem; font-size: .78rem; color: #94a3b8; }
    .bn-meta span { display: inline-flex; align-items: center; gap: .35rem; }
    .bn-meta i { display: flex; font-size: 12px; }
    .bn-chip { padding: .2rem .6rem; border-radius: 9999px; background: #eef4fc; color: #0A6AC9; font-weight: 700; font-size: .7rem; }

    /* Kartu berita */
    .bn-grid { display: grid; gap: 1.75rem; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); align-items: start; }

    /* Kartu berita modern: gambar inset, label kaca, tombol panah bulat */
    .bn-card { position: relative; display: flex; flex-direction: column; padding: .6rem; background: #fff; border: 1px solid #eef0f3; border-radius: 1.5rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); transition: transform .45s cubic-bezier(.25,1,.5,1), box-shadow .45s cubic-bezier(.25,1,.5,1), border-color .3s; animation: bn-muncul .7s cubic-bezier(.25,1,.5,1) both; animation-delay: calc(var(--i, 0) * 70ms); }
    .bn-card:hover { transform: translateY(-8px); border-color: #d6e4f5; box-shadow: 0 34px 60px -34px rgba(4,44,87,.55), 0 0 0 4px rgba(10,106,201,.05); }
    /* pakai properti translate (bukan transform) agar efek angkat saat hover tetap jalan setelah animasi selesai */
    @keyframes bn-muncul { from { opacity: 0; translate: 0 18px; } to { opacity: 1; translate: 0 0; } }

    .bn-card__media { position: relative; overflow: hidden; border-radius: 1.05rem; background: #f1f5f9; isolation: isolate; }
    .bn-card__media::after { content: ''; position: absolute; inset: 0; z-index: 1; background: linear-gradient(180deg, rgba(4,44,87,.35) 0%, transparent 35%, transparent 65%, rgba(4,44,87,.45) 100%); opacity: .8; transition: opacity .4s; }
    .bn-card:hover .bn-card__media::after { opacity: 1; }
    .bn-card:hover .bn-img { transform: scale(1.07); }
    .bn-glass { position: absolute; z-index: 2; top: .7rem; display: inline-flex; align-items: center; gap: .35rem; padding: .32rem .65rem; border-radius: 9999px; font-size: .7rem; font-weight: 600; color: #fff; background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.28); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); }
    .bn-glass i { display: flex; font-size: 11px; }
    .bn-glass--left { left: .7rem; }

    .bn-card__body { position: relative; flex: 1; display: flex; flex-direction: column; padding: 1.15rem .85rem .7rem; }
    .bn-card__body::before { content: ''; position: absolute; top: 0; left: .85rem; width: 32px; height: 3px; border-radius: 9999px; background: linear-gradient(90deg, #d4a73a, #e8bf4a); transition: width .45s cubic-bezier(.25,1,.5,1); }
    .bn-card:hover .bn-card__body::before { width: 72px; }
    .bn-card__meta { display: flex; align-items: center; gap: .5rem; min-width: 0; font-size: .76rem; color: #94a3b8; margin-top: .35rem; }
    .bn-card__meta span { display: inline-flex; align-items: center; gap: .35rem; }
    .bn-card__meta i { display: flex; font-size: 12px; color: #0A6AC9; }
    .bn-card__dot { width: 4px; height: 4px; border-radius: 9999px; background: #cbd5e1; flex-shrink: 0; }
    .bn-card__title { font-size: 1.08rem; font-weight: 700; line-height: 1.4; color: #0f172a; margin-top: .6rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; transition: color .25s; }
    .bn-card:hover .bn-card__title { color: #0A6AC9; }
    .bn-card__text { font-size: .86rem; line-height: 1.65; color: #64748b; margin-top: .5rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .bn-card__foot { display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-top: auto; padding-top: 1rem; border-top: 1px dashed #e8edf3; margin-top: auto; }
    .bn-card__text + .bn-card__foot { margin-top: 1.1rem; }
    .bn-card__read { font-size: .84rem; font-weight: 600; color: #0f172a; transition: color .25s; }
    .bn-card:hover .bn-card__read { color: #0A6AC9; }
    .bn-card__arrow { width: 38px; height: 38px; border-radius: 9999px; display: flex; align-items: center; justify-content: center; background: #eef4fc; color: #0A6AC9; transition: background-color .3s, color .3s, transform .45s cubic-bezier(.25,1,.5,1), box-shadow .3s; }
    .bn-card__arrow i { display: flex; font-size: 13px; }
    .bn-card:hover .bn-card__arrow { background: #0A6AC9; color: #fff; transform: rotate(45deg); box-shadow: 0 10px 20px -10px rgba(10,106,201,.8); }

    .bn-more { display: inline-flex; align-items: center; gap: .45rem; margin-top: auto; padding-top: 1rem; font-size: .85rem; font-weight: 600; color: #0A6AC9; transition: gap .2s; }
    .bn-more i { display: flex; font-size: 12px; }
    .bn-feat:hover .bn-more { gap: .7rem; }
    @media (prefers-reduced-motion: reduce) { .bn-card { animation: none; } }

    /* Navigasi halaman */
    .bn-pager { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: .75rem; margin-top: 3rem; }
    .bn-pg__nums { display: flex; align-items: center; gap: .35rem; }
    .bn-pg { display: inline-flex; align-items: center; justify-content: center; gap: .4rem; min-width: 42px; height: 42px; padding: 0 .75rem; border-radius: 12px; background: #fff; border: 1px solid #e2e8f0; color: #334155; font-size: .875rem; font-weight: 600; transition: background-color .15s, color .15s, border-color .15s, box-shadow .15s; }
    .bn-pg i { display: flex; font-size: 12px; }
    a.bn-pg:hover { border-color: #0A6AC9; color: #0A6AC9; box-shadow: 0 8px 18px -12px rgba(10,106,201,.6); }
    .bn-pg.is-active { background: #0A6AC9; border-color: #0A6AC9; color: #fff; box-shadow: 0 10px 20px -10px rgba(10,106,201,.7); }
    .bn-pg.is-disabled { opacity: .45; cursor: not-allowed; }
    .bn-pg--nav { padding: 0 1rem; }
    .bn-pg__dots { color: #94a3b8; padding: 0 .25rem; }
    @media (max-width: 640px) { .bn-pg--nav span { display: none; } }

    .bn-empty { margin-top: 2.5rem; text-align: center; padding: 4rem 1.5rem; background: #fff; border: 1px dashed #cbd5e1; border-radius: 1.5rem; }
    .bn-empty__icon { width: 72px; height: 72px; margin: 0 auto 1.25rem; border-radius: 20px; background: #eef4fc; color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-size: 1.75rem; }
    .bn-empty__icon i { display: flex; }
    .bn-empty h3 { font-size: 1.25rem; font-weight: 700; color: #0f172a; }
    .bn-empty p { color: #64748b; max-width: 28rem; margin: .5rem auto 0; line-height: 1.6; }
</style>
@endpush
@endsection
