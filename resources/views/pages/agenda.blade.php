@extends('layouts.app')

@section('title', 'Agenda - PT PEMA')
@section('meta_description', 'Agenda kegiatan dan acara PT Pembangunan Aceh (PEMA) — Informasi jadwal kegiatan perusahaan.')

@php
    $filterAktif = request('filter');
    $tabFilter = ['' => 'Semua', 'upcoming' => 'Akan Datang', 'past' => 'Telah Dilaksanakan'];
    // Kelompokkan agenda per bulan (urutan mengikuti hasil query)
    $perBulan = $agendaList->getCollection()->groupBy(fn ($a) => $a->date->format('Y-m'));
@endphp

@section('content')
<!-- Page Header -->
<section class="relative pt-20 pb-16 lg:pb-20 bg-pema-800 overflow-hidden">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12">
        <div class="max-w-3xl">
            <div class="animate-fade-in-up">
                <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-white/10 backdrop-blur-sm rounded-full text-gold-400 text-sm font-medium">
                    <i class="fi fi-rs-calendar flex"></i> Kegiatan
                </span>
            </div>
            <h1 class="animate-fade-in-up delay-100 text-3xl sm:text-4xl lg:text-5xl font-heading font-bold text-white mt-4 mb-4">
                <span class="gradient-gold">Agenda</span> Kegiatan
            </h1>
            <p class="animate-fade-in-up delay-200 text-gray-300 text-lg max-w-2xl">
                Jadwal kegiatan dan acara PT Pembangunan Aceh (PEMA) yang akan datang maupun yang telah dilaksanakan.
            </p>
        </div>
    </div>
</section>

<section class="ag-wrap">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Pencarian & filter --}}
        <form method="GET" action="{{ url()->current() }}" class="ag-toolbar">
            @if($filterAktif)<input type="hidden" name="filter" value="{{ $filterAktif }}">@endif
            <label class="ag-search">
                <i class="fi fi-rs-search"></i>
                <input type="text" name="search" placeholder="Cari judul agenda..." value="{{ request('search') }}">
            </label>
            <button type="submit" class="ag-btn">Cari</button>
        </form>

        <div class="ag-bar">
            <div class="ag-tabs">
                @foreach($tabFilter as $val => $label)
                    <a href="{{ url()->current() . '?' . http_build_query(array_filter(['filter' => $val, 'search' => request('search')])) }}"
                       class="ag-tab {{ (string) $filterAktif === (string) $val ? 'is-active' : '' }}">{{ $label }}</a>
                @endforeach
            </div>
            <p class="ag-count">
                <strong>{{ $agendaList->total() }}</strong> agenda
                @if(request('search') || $filterAktif)
                    · <a href="{{ url()->current() }}">Hapus filter</a>
                @endif
            </p>
        </div>

        @if($agendaList->count() > 0)
            @foreach($perBulan as $bulan => $items)
                <div class="ag-month">
                    <span class="ag-month__dot"></span>
                    <h2 class="font-heading">{{ \Carbon\Carbon::createFromFormat('Y-m', $bulan)->translatedFormat('F Y') }}</h2>
                    <span class="ag-month__line"></span>
                </div>

                <div class="ag-list">
                    @foreach($items as $agenda)
                        @php
                            $tgl = $agenda->date;
                            $hariIni = $tgl->isToday();
                            $lewat = !$hariIni && $tgl->isPast();
                            $status = $hariIni ? 'today' : ($lewat ? 'past' : 'up');
                            $petaUrl = ($agenda->latitude && $agenda->longitude)
                                ? 'https://www.google.com/maps?q=' . $agenda->latitude . ',' . $agenda->longitude
                                : ($agenda->location ? 'https://www.google.com/maps/search/?api=1&query=' . urlencode($agenda->location) : null);
                            $kalenderUrl = 'https://calendar.google.com/calendar/render?' . http_build_query([
                                'action' => 'TEMPLATE',
                                'text' => $agenda->title,
                                'dates' => $tgl->format('Ymd') . '/' . $tgl->copy()->addDay()->format('Ymd'),
                                'details' => Str::limit((string) $agenda->description, 500),
                                'location' => (string) $agenda->location,
                            ]);
                        @endphp
                        <article class="ag-item ag-item--{{ $status }}" style="--d: {{ $loop->index * 60 }}ms">
                            <div class="ag-date">
                                <span class="ag-date__wd">{{ $tgl->translatedFormat('D') }}</span>
                                <strong>{{ $tgl->format('d') }}</strong>
                                <span class="ag-date__my">{{ $tgl->translatedFormat('M Y') }}</span>
                            </div>

                            <div class="ag-body">
                                <div class="ag-top">
                                    @if($status === 'today')
                                        <span class="ag-status ag-status--today"><span class="ag-pulse"></span> Hari Ini</span>
                                    @elseif($status === 'up')
                                        <span class="ag-status ag-status--up"><i class="fi fi-rs-time-fast"></i> Akan Datang</span>
                                        @php $sisa = (int) today()->diffInDays($tgl); @endphp
                                        <span class="ag-when">{{ $sisa <= 1 ? 'Besok' : ($sisa <= 60 ? $sisa . ' hari lagi' : $tgl->diffForHumans(today(), ['syntax' => \Carbon\CarbonInterface::DIFF_RELATIVE_TO_NOW, 'parts' => 1])) }}</span>
                                    @else
                                        <span class="ag-status ag-status--past"><i class="fi fi-rs-check"></i> Selesai</span>
                                    @endif
                                </div>

                                <h3 class="ag-title font-heading">{{ $agenda->title }}</h3>

                                @if($agenda->description)
                                    <p class="ag-desc">{{ $agenda->description }}</p>
                                @endif

                                <div class="ag-foot">
                                    <div class="ag-meta">
                                        <span><i class="fi fi-rs-calendar"></i> {{ $tgl->translatedFormat('l, d F Y') }}</span>
                                        @if($agenda->location)
                                            <span><i class="fi fi-rs-marker"></i> {{ $agenda->location }}</span>
                                        @endif
                                    </div>
                                    <div class="ag-actions">
                                        @if($petaUrl)
                                            <a href="{{ $petaUrl }}" target="_blank" rel="noopener" class="ag-act"><i class="fi fi-rs-map-marker"></i> Lihat Peta</a>
                                        @endif
                                        @if($status !== 'past')
                                            <a href="{{ $kalenderUrl }}" target="_blank" rel="noopener" class="ag-act ag-act--primary"><i class="fi fi-rs-calendar-plus"></i> Simpan ke Kalender</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endforeach

            @if($agendaList->hasPages())
                @php
                    $hal = $agendaList->currentPage();
                    $akhir = $agendaList->lastPage();
                    $nomor = collect(range(max(1, $hal - 2), min($akhir, $hal + 2)));
                @endphp
                <nav class="ag-pager" aria-label="Navigasi halaman agenda">
                    @if($agendaList->onFirstPage())
                        <span class="ag-pg ag-pg--nav is-disabled"><i class="fi fi-rs-angle-left"></i> <span>Sebelumnya</span></span>
                    @else
                        <a href="{{ $agendaList->previousPageUrl() }}" class="ag-pg ag-pg--nav"><i class="fi fi-rs-angle-left"></i> <span>Sebelumnya</span></a>
                    @endif
                    <div class="ag-pg__nums">
                        @if($nomor->first() > 1)
                            <a href="{{ $agendaList->url(1) }}" class="ag-pg">1</a>
                            @if($nomor->first() > 2)<span class="ag-pg__dots">…</span>@endif
                        @endif
                        @foreach($nomor as $n)
                            @if($n === $hal)
                                <span class="ag-pg is-active" aria-current="page">{{ $n }}</span>
                            @else
                                <a href="{{ $agendaList->url($n) }}" class="ag-pg">{{ $n }}</a>
                            @endif
                        @endforeach
                        @if($nomor->last() < $akhir)
                            @if($nomor->last() < $akhir - 1)<span class="ag-pg__dots">…</span>@endif
                            <a href="{{ $agendaList->url($akhir) }}" class="ag-pg">{{ $akhir }}</a>
                        @endif
                    </div>
                    @if($agendaList->hasMorePages())
                        <a href="{{ $agendaList->nextPageUrl() }}" class="ag-pg ag-pg--nav"><span>Selanjutnya</span> <i class="fi fi-rs-angle-right"></i></a>
                    @else
                        <span class="ag-pg ag-pg--nav is-disabled"><span>Selanjutnya</span> <i class="fi fi-rs-angle-right"></i></span>
                    @endif
                </nav>
            @endif
        @else
            <div class="ag-empty">
                <span class="ag-empty__icon"><i class="fi fi-rs-calendar"></i></span>
                <h3 class="font-heading">{{ request('search') || $filterAktif ? 'Agenda tidak ditemukan' : 'Belum Ada Agenda' }}</h3>
                <p>{{ request('search') || $filterAktif ? 'Tidak ada agenda yang sesuai dengan pencarian atau filter Anda.' : 'Belum ada agenda kegiatan yang tersedia. Silakan kunjungi halaman ini kembali di lain waktu.' }}</p>
                @if(request('search') || $filterAktif)
                    <a href="{{ url()->current() }}" class="ag-btn">Lihat semua agenda</a>
                @endif
            </div>
        @endif
    </div>
</section>

@push('styles')
<style>
    .ag-wrap { background: #f6f8fb; padding: 2.5rem 0 5rem; }
    @media (min-width: 1024px) { .ag-wrap { padding: 3rem 0 6rem; } }

    /* Pencarian */
    .ag-toolbar { display: flex; gap: .6rem; padding: .55rem; background: #fff; border: 1px solid #e8edf3; border-radius: 1.1rem; box-shadow: 0 12px 30px -22px rgba(4,44,87,.35); }
    .ag-search { flex: 1; display: flex; align-items: center; gap: .65rem; padding: 0 .9rem; min-width: 0; }
    .ag-search i { display: flex; color: #94a3b8; font-size: 15px; }
    .ag-search input { flex: 1; min-width: 0; height: 44px; border: 0; outline: none; background: transparent; font-size: .92rem; color: #0f172a; }
    .ag-search input:focus { box-shadow: none; }
    .ag-btn { display: inline-flex; align-items: center; justify-content: center; height: 44px; padding: 0 1.4rem; border-radius: .8rem; background: #0A6AC9; color: #fff; font-size: .875rem; font-weight: 600; transition: background-color .2s, box-shadow .2s; }
    .ag-btn:hover { background: #0857a6; box-shadow: 0 10px 20px -12px rgba(10,106,201,.7); }

    .ag-bar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem; margin: 1.25rem 0 .5rem; }
    .ag-tabs { display: flex; flex-wrap: wrap; gap: .4rem; }
    .ag-tab { padding: .5rem 1rem; border-radius: 9999px; background: #fff; border: 1px solid #e2e8f0; color: #475569; font-size: .82rem; font-weight: 600; transition: border-color .2s, color .2s, background-color .2s; }
    .ag-tab:hover { border-color: #0A6AC9; color: #0A6AC9; }
    .ag-tab.is-active { background: #042c57; border-color: #042c57; color: #fff; }
    .ag-count { font-size: .85rem; color: #64748b; }
    .ag-count strong { color: #0f172a; }
    .ag-count a { color: #0A6AC9; font-weight: 600; }

    /* Judul bulan */
    .ag-month { display: flex; align-items: center; gap: .75rem; margin: 2rem 0 1rem; }
    .ag-month__dot { width: 12px; height: 12px; border-radius: 9999px; background: #d4a73a; box-shadow: 0 0 0 4px rgba(212,167,58,.2); flex-shrink: 0; }
    .ag-month h2 { font-size: 1.1rem; font-weight: 700; color: #042c57; white-space: nowrap; }
    .ag-month__line { flex: 1; height: 1px; background: linear-gradient(90deg, #dbe3ee, transparent); }

    /* Kartu agenda */
    .ag-list { display: flex; flex-direction: column; gap: 1rem; }
    .ag-item { display: flex; gap: 1.1rem; padding: 1rem; background: #fff; border: 1px solid #eef0f3; border-radius: 1.35rem; box-shadow: 0 1px 2px rgba(16,24,40,.04);
               animation: agMuncul .55s cubic-bezier(.2,.7,.2,1) both; animation-delay: var(--d, 0ms);
               transition: transform .35s cubic-bezier(.2,.7,.2,1), box-shadow .35s, border-color .35s; }
    .ag-item:hover { transform: translateY(-4px); border-color: #dbe7f5; box-shadow: 0 22px 40px -26px rgba(4,44,87,.45); }
    @keyframes agMuncul { from { opacity: 0; translate: 0 16px; } to { opacity: 1; translate: 0 0; } }
    @media (min-width: 640px) { .ag-item { padding: 1.15rem 1.25rem; gap: 1.35rem; } }

    .ag-date { width: 84px; flex-shrink: 0; align-self: flex-start; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: .75rem .25rem; border-radius: 1rem; line-height: 1;
               background: linear-gradient(160deg, #042c57, #0A6AC9); color: #fff; border-bottom: 3px solid #d4a73a; }
    .ag-date strong { font-size: 2rem; font-weight: 800; font-family: 'Plus Jakarta Sans', sans-serif; margin: .3rem 0; }
    .ag-date__wd { font-size: .68rem; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: #e8bf4a; }
    .ag-date__my { font-size: .68rem; font-weight: 600; color: rgba(255,255,255,.75); text-transform: uppercase; letter-spacing: .03em; }
    .ag-item--today .ag-date { background: linear-gradient(160deg, #b7862a, #e8bf4a); border-bottom-color: #042c57; }
    .ag-item--today .ag-date__wd { color: #042c57; }
    .ag-item--past .ag-date { background: #eef2f7; color: #475569; border-bottom-color: #cbd5e1; }
    .ag-item--past .ag-date__wd { color: #64748b; }
    .ag-item--past .ag-date__my { color: #94a3b8; }

    .ag-body { flex: 1; min-width: 0; display: flex; flex-direction: column; }
    .ag-top { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem; }
    .ag-status { display: inline-flex; align-items: center; gap: .35rem; padding: .25rem .65rem; border-radius: 9999px; font-size: .72rem; font-weight: 700; }
    .ag-status i { display: flex; font-size: 11px; }
    .ag-status--up { background: #eef4fc; color: #0A6AC9; }
    .ag-status--today { background: #fdf6e7; color: #a16207; }
    .ag-status--past { background: #f1f5f9; color: #64748b; }
    .ag-pulse { width: 7px; height: 7px; border-radius: 9999px; background: #d4a73a; animation: agPulse 1.4s ease-out infinite; }
    @keyframes agPulse { 0% { box-shadow: 0 0 0 0 rgba(212,167,58,.6); } 100% { box-shadow: 0 0 0 8px rgba(212,167,58,0); } }
    .ag-when { font-size: .75rem; font-weight: 600; color: #94a3b8; }

    .ag-title { margin-top: .55rem; font-size: 1.08rem; font-weight: 700; line-height: 1.4; color: #0f172a; transition: color .2s; }
    .ag-item:hover .ag-title { color: #0A6AC9; }
    .ag-item--past .ag-title { color: #334155; }
    .ag-desc { margin-top: .35rem; font-size: .88rem; line-height: 1.65; color: #64748b; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

    .ag-foot { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem; margin-top: .9rem; padding-top: .85rem; border-top: 1px dashed #e8edf3; }
    .ag-meta { display: flex; flex-wrap: wrap; gap: .4rem 1rem; font-size: .78rem; color: #64748b; }
    .ag-meta span { display: inline-flex; align-items: center; gap: .35rem; }
    .ag-meta i { display: flex; font-size: 12px; color: #0A6AC9; }
    .ag-actions { display: flex; flex-wrap: wrap; gap: .45rem; }
    .ag-act { display: inline-flex; align-items: center; gap: .4rem; height: 36px; padding: 0 .85rem; border-radius: 10px; background: #fff; border: 1px solid #dbe3ee; color: #334155; font-size: .78rem; font-weight: 600; transition: border-color .2s, color .2s, background-color .2s, box-shadow .2s; }
    .ag-act i { display: flex; font-size: 12px; }
    .ag-act:hover { border-color: #0A6AC9; color: #0A6AC9; }
    .ag-act--primary { background: #0A6AC9; border-color: #0A6AC9; color: #fff; }
    .ag-act--primary:hover { background: #0857a6; color: #fff; box-shadow: 0 10px 20px -12px rgba(10,106,201,.7); }

    @media (max-width: 520px) {
        .ag-item { flex-direction: column; }
        .ag-date { flex-direction: row; gap: .5rem; width: auto; align-self: stretch; padding: .6rem .9rem; justify-content: flex-start; }
        .ag-date strong { font-size: 1.4rem; margin: 0; }
    }

    /* Halaman */
    .ag-pager { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: .75rem; margin-top: 3rem; }
    .ag-pg__nums { display: flex; align-items: center; gap: .35rem; }
    .ag-pg { display: inline-flex; align-items: center; justify-content: center; gap: .4rem; min-width: 42px; height: 42px; padding: 0 .75rem; border-radius: 12px; background: #fff; border: 1px solid #e2e8f0; color: #334155; font-size: .875rem; font-weight: 600; transition: background-color .15s, color .15s, border-color .15s, box-shadow .15s; }
    .ag-pg i { display: flex; font-size: 12px; }
    a.ag-pg:hover { border-color: #0A6AC9; color: #0A6AC9; box-shadow: 0 8px 18px -12px rgba(10,106,201,.6); }
    .ag-pg.is-active { background: #0A6AC9; border-color: #0A6AC9; color: #fff; box-shadow: 0 10px 20px -10px rgba(10,106,201,.7); }
    .ag-pg.is-disabled { opacity: .45; cursor: not-allowed; }
    .ag-pg--nav { padding: 0 1rem; }
    .ag-pg__dots { color: #94a3b8; padding: 0 .25rem; }
    @media (max-width: 640px) { .ag-pg--nav span { display: none; } }

    /* Kosong */
    .ag-empty { text-align: center; margin-top: 2rem; padding: 4rem 1rem; background: #fff; border: 1px dashed #d7e1ec; border-radius: 1.5rem; }
    .ag-empty__icon { width: 72px; height: 72px; margin: 0 auto 1.25rem; border-radius: 1.25rem; background: #eef4fc; color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-size: 28px; }
    .ag-empty__icon i { display: flex; }
    .ag-empty h3 { font-size: 1.2rem; font-weight: 700; color: #0f172a; }
    .ag-empty p { margin: .4rem auto 1.25rem; max-width: 28rem; font-size: .9rem; color: #64748b; }
</style>
@endpush
@endsection
