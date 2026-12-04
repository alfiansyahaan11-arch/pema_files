@extends('admin.layouts.master')

@section('title', 'Agenda')
@section('page_title', 'Agenda')

@php
    $filterAktif = request('filter');
    $tab = ['' => 'Semua', 'published' => 'Publik', 'draft' => 'Draft'];
@endphp

@push('styles')
<style>
    .ax i.fi { display: inline-flex; line-height: 1; }
    .ax { display: flex; flex-direction: column; gap: 1.25rem; }

    /* Header */
    .ax-hero { position: relative; overflow: hidden; isolation: isolate; padding: 1.6rem 1.75rem; border-radius: 1.4rem; background: linear-gradient(135deg, #053468 0%, #042c57 55%, #031f40 100%); color: #fff; box-shadow: 0 20px 40px -26px rgba(4,44,87,.7); }
    .ax-hero::before { content: ''; position: absolute; z-index: -1; right: -60px; top: 50%; width: 300px; aspect-ratio: 1; transform: translateY(-50%); background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .1; }
    .ax-hero__top { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; }
    .ax-hero__title { display: flex; align-items: center; gap: 1rem; }
    .ax-hero__icon { width: 50px; height: 50px; flex-shrink: 0; border-radius: 15px; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.16); color: #e8bf4a; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .ax-hero h1 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 700; }
    .ax-hero__sub { margin-top: .15rem; font-size: .85rem; color: rgba(255,255,255,.7); }
    .ax-add { display: inline-flex; align-items: center; gap: .5rem; height: 44px; padding: 0 1.2rem; border-radius: 12px; background: linear-gradient(135deg, #d4a73a, #e8bf4a); color: #042c57; font-size: .86rem; font-weight: 600; box-shadow: 0 12px 24px -12px rgba(232,191,74,.75); transition: filter .2s; }
    .ax-add:hover { filter: brightness(1.06); }
    .ax-sum { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .75rem; margin-top: 1.4rem; }
    @media (min-width: 768px) { .ax-sum { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
    .ax-sum__item { display: flex; align-items: center; gap: .75rem; padding: .85rem 1rem; border-radius: 1rem; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12); }
    .ax-sum__icon { width: 38px; height: 38px; flex-shrink: 0; border-radius: 11px; background: rgba(255,255,255,.12); display: flex; align-items: center; justify-content: center; font-size: 15px; }
    .ax-sum__val { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 700; line-height: 1; }
    .ax-sum__lbl { margin-top: .25rem; font-size: .74rem; color: rgba(255,255,255,.65); }
    @media (max-width: 640px) { .ax-add { width: 100%; justify-content: center; } }

    /* Toolbar */
    .ax-bar { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem; }
    .ax-search { flex: 1; min-width: 220px; display: flex; align-items: center; gap: .5rem; padding: .35rem .35rem .35rem 1rem; background: #fff; border: 1px solid #e8edf3; border-radius: 14px; box-shadow: 0 1px 2px rgba(16,24,40,.04); transition: border-color .2s, box-shadow .2s; }
    .ax-search:focus-within { border-color: #0A6AC9; box-shadow: 0 0 0 4px rgba(10,106,201,.1); }
    .ax-search > i { color: #94a3b8; font-size: 14px; }
    .ax-search input { flex: 1; min-width: 0; height: 38px; border: 0; outline: none; background: transparent; font-size: .88rem; color: #0f172a; }
    .ax-search input:focus { box-shadow: none; }
    .ax-search button { height: 38px; padding: 0 1rem; border-radius: 10px; background: #0A6AC9; color: #fff; font-size: .82rem; font-weight: 600; transition: background-color .2s; }
    .ax-search button:hover { background: #0857a6; }
    .ax-tabs { display: inline-flex; padding: .25rem; gap: .2rem; border-radius: 12px; background: #fff; border: 1px solid #e8edf3; }
    .ax-tab { padding: .5rem 1rem; border-radius: 9px; font-size: .82rem; font-weight: 600; color: #64748b; transition: background-color .2s, color .2s; }
    .ax-tab:hover { color: #0f172a; }
    .ax-tab.is-active { background: #042c57; color: #fff; }
    .ax-reset { display: inline-flex; align-items: center; gap: .35rem; font-size: .8rem; font-weight: 600; color: #dc2626; }

    /* Daftar */
    .ax-list { display: flex; flex-direction: column; background: #fff; border: 1px solid #eef0f3; border-radius: 1.3rem; padding: .4rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .ax-row { display: flex; align-items: center; gap: 1rem; padding: .9rem 1rem; border-radius: 1rem; transition: background-color .2s; }
    .ax-row + .ax-row { border-top: 1px dashed #eef0f3; }
    .ax-row:hover { background: #f8fafc; }
    .ax-date { width: 62px; flex-shrink: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: .5rem .25rem; border-radius: 14px; line-height: 1; background: linear-gradient(160deg, #042c57, #0A6AC9); color: #fff; border-bottom: 3px solid #d4a73a; }
    .ax-date strong { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 800; }
    .ax-date span { margin-top: .25rem; font-size: .62rem; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; color: rgba(255,255,255,.8); }
    .ax-row.is-today .ax-date { background: linear-gradient(160deg, #b7862a, #e8bf4a); border-bottom-color: #042c57; }
    .ax-row.is-past .ax-date { background: #eef2f7; color: #475569; border-bottom-color: #cbd5e1; }
    .ax-row.is-past .ax-date span { color: #94a3b8; }
    .ax-main { flex: 1; min-width: 0; }
    .ax-title { font-size: .92rem; font-weight: 600; color: #0f172a; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .ax-meta { display: flex; flex-wrap: wrap; align-items: center; gap: .3rem .9rem; margin-top: .3rem; font-size: .76rem; color: #64748b; }
    .ax-meta > span { display: inline-flex; align-items: center; gap: .3rem; min-width: 0; }
    .ax-meta i { font-size: 11px; color: #94a3b8; }
    .ax-desc { margin-top: .3rem; font-size: .78rem; color: #94a3b8; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .ax-when { padding: .12rem .5rem; border-radius: 6px; font-size: .68rem; font-weight: 600; }
    .ax-when.is-up { background: #eef4fc; color: #0A6AC9; }
    .ax-when.is-today { background: #fdf6e7; color: #a16207; }
    .ax-when.is-past { background: #f1f5f9; color: #64748b; }
    .ax-side { display: flex; align-items: center; gap: .85rem; flex-shrink: 0; }
    .ax-status { display: inline-flex; align-items: center; gap: .4rem; padding: .3rem .7rem; border-radius: 9999px; font-size: .72rem; font-weight: 600; }
    .ax-status span { width: 6px; height: 6px; border-radius: 9999px; }
    .ax-status.is-on { background: #ecfdf5; color: #15803d; }
    .ax-status.is-on span { background: #22c55e; }
    .ax-status.is-off { background: #f1f5f9; color: #64748b; }
    .ax-status.is-off span { background: #94a3b8; }
    .ax-actions { display: flex; gap: .35rem; }
    .ax-btn { width: 36px; height: 36px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; font-size: 13px; transition: background-color .2s, color .2s; }
    .ax-btn--edit { background: #eef4fc; color: #0A6AC9; }
    .ax-btn--edit:hover { background: #0A6AC9; color: #fff; }
    .ax-btn--del { background: #fef2f2; color: #dc2626; }
    .ax-btn--del:hover { background: #dc2626; color: #fff; }
    @media (max-width: 640px) {
        .ax-row { flex-wrap: wrap; gap: .75rem; }
        .ax-main { flex-basis: calc(100% - 78px); }
        .ax-side { width: 100%; justify-content: space-between; padding-left: 78px; }
    }

    /* Halaman */
    .ax-pager { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem; padding: .25rem .25rem 0; font-size: .8rem; color: #64748b; }
    .ax-pager__nums { display: flex; gap: .3rem; }
    .ax-pg { min-width: 36px; height: 36px; padding: 0 .6rem; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; background: #fff; border: 1px solid #e2e8f0; color: #334155; font-weight: 600; transition: border-color .2s, color .2s; }
    a.ax-pg:hover { border-color: #0A6AC9; color: #0A6AC9; }
    .ax-pg.is-active { background: #0A6AC9; border-color: #0A6AC9; color: #fff; }
    .ax-pg.is-disabled { opacity: .45; }

    /* Kosong */
    .ax-empty { display: flex; flex-direction: column; align-items: center; text-align: center; padding: 3.5rem 1.5rem; background: #fff; border: 1px dashed #d7e1ec; border-radius: 1.4rem; }
    .ax-empty__icon { width: 64px; height: 64px; border-radius: 1.1rem; background: #eef4fc; color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 1rem; }
    .ax-empty h3 { font-size: 1rem; font-weight: 600; color: #0f172a; }
    .ax-empty p { margin: .3rem 0 1.25rem; font-size: .84rem; color: #64748b; }
    .ax-empty a { display: inline-flex; align-items: center; gap: .45rem; height: 42px; padding: 0 1.15rem; border-radius: 12px; background: #0A6AC9; color: #fff; font-size: .85rem; font-weight: 600; }
</style>
@endpush

@section('content')
<div class="ax" x-data="{ deleteUrl: '' }" x-on:confirm-action.window="
    if($event.detail.id==='delete-confirm') { const f=document.createElement('form'); f.method='POST'; f.action=deleteUrl; const t=document.querySelector('meta[name=\'csrf-token\']').getAttribute('content'); f.innerHTML='<input type=\'hidden\' name=\'_token\' value=\''+t+'\'><input type=\'hidden\' name=\'_method\' value=\'DELETE\'>'; document.body.appendChild(f); f.submit(); }
">
    <x-admin.confirm-modal
        id="delete-confirm"
        title="Hapus Agenda"
        message="Apakah Anda yakin ingin menghapus agenda ini? Data yang sudah dihapus tidak dapat dikembalikan."
        confirmText="Ya, Hapus"
        variant="danger"
    />

    {{-- Header + ringkasan --}}
    <section class="ax-hero">
        <div class="ax-hero__top">
            <div class="ax-hero__title">
                <span class="ax-hero__icon"><i class="fi fi-rs-calendar"></i></span>
                <div>
                    <h1>Agenda Kegiatan</h1>
                    <p class="ax-hero__sub">Kelola jadwal kegiatan perusahaan yang tampil di website</p>
                </div>
            </div>
            <a href="{{ route('admin.agenda.create') }}" class="ax-add"><i class="fi fi-rs-plus-small"></i> Tambah Agenda</a>
        </div>
        <div class="ax-sum">
            <div class="ax-sum__item">
                <span class="ax-sum__icon"><i class="fi fi-rs-list"></i></span>
                <div><p class="ax-sum__val">{{ $stats['total'] }}</p><p class="ax-sum__lbl">Total Agenda</p></div>
            </div>
            <div class="ax-sum__item">
                <span class="ax-sum__icon" style="color:#93c5fd"><i class="fi fi-rs-time-fast"></i></span>
                <div><p class="ax-sum__val">{{ $stats['mendatang'] }}</p><p class="ax-sum__lbl">Akan Datang</p></div>
            </div>
            <div class="ax-sum__item">
                <span class="ax-sum__icon" style="color:#4ade80"><i class="fi fi-rs-check-circle"></i></span>
                <div><p class="ax-sum__val">{{ $stats['publik'] }}</p><p class="ax-sum__lbl">Dipublikasikan</p></div>
            </div>
            <div class="ax-sum__item">
                <span class="ax-sum__icon" style="color:#cbd5e1"><i class="fi fi-rs-document"></i></span>
                <div><p class="ax-sum__val">{{ $stats['draft'] }}</p><p class="ax-sum__lbl">Draft</p></div>
            </div>
        </div>
    </section>

    {{-- Pencarian & filter --}}
    <div class="ax-bar">
        <form method="GET" action="{{ url()->current() }}" class="ax-search">
            @if($filterAktif)<input type="hidden" name="filter" value="{{ $filterAktif }}">@endif
            <i class="fi fi-rs-search"></i>
            <input type="text" name="search" placeholder="Cari judul agenda..." value="{{ request('search') }}">
            <button type="submit">Cari</button>
        </form>
        <div class="ax-tabs">
            @foreach($tab as $val => $label)
                <a href="{{ url()->current() . '?' . http_build_query(array_filter(['filter' => $val, 'search' => request('search')])) }}"
                   class="ax-tab {{ (string) $filterAktif === (string) $val ? 'is-active' : '' }}">{{ $label }}</a>
            @endforeach
        </div>
        @if(request('search') || $filterAktif)
            <a href="{{ url()->current() }}" class="ax-reset"><i class="fi fi-rs-cross-small"></i> Reset</a>
        @endif
    </div>

    @if($agendas->count())
        <div class="ax-list">
            @foreach($agendas as $agenda)
                @php
                    $tgl = \Carbon\Carbon::parse($agenda->date);
                    $kondisi = $tgl->isToday() ? 'today' : ($tgl->isPast() ? 'past' : 'up');
                @endphp
                <article class="ax-row is-{{ $kondisi }}">
                    <div class="ax-date">
                        <strong>{{ $tgl->format('d') }}</strong>
                        <span>{{ $tgl->translatedFormat('M Y') }}</span>
                    </div>
                    <div class="ax-main">
                        <p class="ax-title">{{ $agenda->title }}</p>
                        <div class="ax-meta">
                            @if($kondisi === 'today')
                                <span class="ax-when is-today">Hari ini</span>
                            @elseif($kondisi === 'up')
                                <span class="ax-when is-up">Akan datang</span>
                            @else
                                <span class="ax-when is-past">Selesai</span>
                            @endif
                            <span><i class="fi fi-rs-calendar"></i> {{ $tgl->translatedFormat('l, d F Y') }}</span>
                            @if($agenda->location)
                                <span><i class="fi fi-rs-marker"></i> {{ Str::limit($agenda->location, 40) }}</span>
                            @endif
                        </div>
                        @if($agenda->description)
                            <p class="ax-desc">{{ $agenda->description }}</p>
                        @endif
                    </div>
                    <div class="ax-side">
                        @if($agenda->is_published)
                            <span class="ax-status is-on"><span></span> Publik</span>
                        @else
                            <span class="ax-status is-off"><span></span> Draft</span>
                        @endif
                        <div class="ax-actions">
                            <a href="{{ route('admin.agenda.edit', $agenda) }}" class="ax-btn ax-btn--edit" title="Edit" aria-label="Edit {{ $agenda->title }}"><i class="fi fi-rs-pencil"></i></a>
                            @can('delete agenda')
                                <button type="button" class="ax-btn ax-btn--del" title="Hapus" aria-label="Hapus {{ $agenda->title }}"
                                        x-on:click="deleteUrl = '{{ route('admin.agenda.destroy', $agenda) }}'; $dispatch('open-confirm-modal', { id: 'delete-confirm' })">
                                    <i class="fi fi-rs-trash"></i>
                                </button>
                            @endcan
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if($agendas->hasPages())
            @php
                $hal = $agendas->currentPage();
                $akhir = $agendas->lastPage();
                $nomor = range(max(1, $hal - 2), min($akhir, $hal + 2));
            @endphp
            <nav class="ax-pager" aria-label="Navigasi halaman">
                <p>Menampilkan {{ $agendas->firstItem() }}–{{ $agendas->lastItem() }} dari {{ $agendas->total() }} agenda</p>
                <div class="ax-pager__nums">
                    @if($agendas->onFirstPage())
                        <span class="ax-pg is-disabled"><i class="fi fi-rs-angle-left"></i></span>
                    @else
                        <a href="{{ $agendas->previousPageUrl() }}" class="ax-pg" aria-label="Sebelumnya"><i class="fi fi-rs-angle-left"></i></a>
                    @endif
                    @foreach($nomor as $n)
                        @if($n === $hal)
                            <span class="ax-pg is-active">{{ $n }}</span>
                        @else
                            <a href="{{ $agendas->url($n) }}" class="ax-pg">{{ $n }}</a>
                        @endif
                    @endforeach
                    @if($agendas->hasMorePages())
                        <a href="{{ $agendas->nextPageUrl() }}" class="ax-pg" aria-label="Selanjutnya"><i class="fi fi-rs-angle-right"></i></a>
                    @else
                        <span class="ax-pg is-disabled"><i class="fi fi-rs-angle-right"></i></span>
                    @endif
                </div>
            </nav>
        @endif
    @else
        <div class="ax-empty">
            <span class="ax-empty__icon"><i class="fi fi-rs-calendar"></i></span>
            <h3>{{ request('search') || $filterAktif ? 'Agenda tidak ditemukan' : 'Belum ada data agenda' }}</h3>
            <p>{{ request('search') || $filterAktif ? 'Coba ubah kata kunci atau filter pencarian.' : 'Tambahkan agenda kegiatan pertama perusahaan.' }}</p>
            <a href="{{ route('admin.agenda.create') }}"><i class="fi fi-rs-plus-small"></i> Tambah Agenda</a>
        </div>
    @endif
</div>
@endsection
