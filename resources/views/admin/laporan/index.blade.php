@extends('admin.layouts.master')

@section('title', 'Laporan')
@section('page_title', 'Laporan')

@php
    $status = request('status');
    $tabs = [
        ''       => ['label' => 'Semua',  'count' => $stats['total']],
        'publik' => ['label' => 'Publik', 'count' => $stats['publik']],
        'draft'  => ['label' => 'Draf',   'count' => $stats['draft']],
    ];
    $tautan = fn (array $ubah) => url()->current() . '?' . http_build_query(array_filter(array_merge(request()->only(['search', 'filter', 'status']), $ubah), fn ($v) => $v !== null && $v !== ''));
    $adaFilter = request('search') || request('filter') || $status;
@endphp

@push('styles')
<style>
    .lx i.fi { display: inline-flex; line-height: 1; }
    .lx { display: flex; flex-direction: column; gap: 1.25rem; }

    /* Header */
    .lx-hero { position: relative; overflow: hidden; isolation: isolate; padding: 1.6rem 1.75rem; border-radius: 1.4rem; background: linear-gradient(135deg, #053468 0%, #042c57 55%, #031f40 100%); color: #fff; box-shadow: 0 20px 40px -26px rgba(4,44,87,.7); }
    .lx-hero::before { content: ''; position: absolute; z-index: -1; right: -60px; top: 50%; width: 300px; aspect-ratio: 1; transform: translateY(-50%); background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .1; }
    .lx-hero__top { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; }
    .lx-hero__title { display: flex; align-items: center; gap: 1rem; }
    .lx-hero__icon { width: 50px; height: 50px; flex-shrink: 0; border-radius: 15px; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.16); color: #e8bf4a; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .lx-hero h1 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 700; }
    .lx-hero__sub { margin-top: .15rem; font-size: .85rem; color: rgba(255,255,255,.7); max-width: 40rem; }
    .lx-add { display: inline-flex; align-items: center; gap: .5rem; height: 44px; padding: 0 1.2rem; border-radius: 12px; background: linear-gradient(135deg, #d4a73a, #e8bf4a); color: #042c57; font-size: .86rem; font-weight: 600; box-shadow: 0 12px 24px -12px rgba(232,191,74,.75); transition: filter .2s; }
    .lx-add:hover { filter: brightness(1.06); }
    .lx-sum { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .75rem; margin-top: 1.4rem; }
    @media (min-width: 768px) { .lx-sum { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
    .lx-sum__item { display: flex; align-items: center; gap: .75rem; padding: .85rem 1rem; border-radius: 1rem; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12); }
    .lx-sum__icon { width: 38px; height: 38px; flex-shrink: 0; border-radius: 11px; background: rgba(255,255,255,.12); display: flex; align-items: center; justify-content: center; font-size: 15px; }
    .lx-sum__val { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 700; line-height: 1; }
    .lx-sum__lbl { margin-top: .25rem; font-size: .74rem; color: rgba(255,255,255,.65); }
    @media (max-width: 640px) { .lx-add { width: 100%; justify-content: center; } }

    /* Toolbar */
    .lx-bar { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem; }
    .lx-tabs { display: inline-flex; padding: .25rem; gap: .2rem; border-radius: 12px; background: #fff; border: 1px solid #e8edf3; }
    .lx-tab { display: inline-flex; align-items: center; gap: .4rem; padding: .5rem .9rem; border-radius: 9px; font-size: .82rem; font-weight: 600; color: #64748b; white-space: nowrap; transition: background-color .2s, color .2s; }
    .lx-tab:hover { color: #0f172a; }
    .lx-tab.is-active { background: #042c57; color: #fff; }
    .lx-tab__count { min-width: 20px; padding: 0 .4rem; border-radius: 9999px; background: #f1f5f9; color: #475569; font-size: .7rem; text-align: center; }
    .lx-tab.is-active .lx-tab__count { background: rgba(255,255,255,.18); color: #fff; }
    .lx-select { height: 46px; padding: 0 2.2rem 0 1rem; border: 1px solid #e8edf3; border-radius: 12px; background-color: #fff; font-size: .85rem; font-weight: 500; color: #334155; outline: none; cursor: pointer; }
    .lx-select:focus { border-color: #0A6AC9; box-shadow: 0 0 0 4px rgba(10,106,201,.1); }
    .lx-search { flex: 1; min-width: 220px; display: flex; align-items: center; gap: .5rem; padding: .35rem .35rem .35rem 1rem; background: #fff; border: 1px solid #e8edf3; border-radius: 14px; transition: border-color .2s, box-shadow .2s; }
    .lx-search:focus-within { border-color: #0A6AC9; box-shadow: 0 0 0 4px rgba(10,106,201,.1); }
    .lx-search > i { color: #94a3b8; font-size: 14px; }
    .lx-search input { flex: 1; min-width: 0; height: 36px; border: 0; outline: none; background: transparent; font-size: .88rem; color: #0f172a; }
    .lx-search input:focus { box-shadow: none; }
    .lx-search button { height: 36px; padding: 0 1rem; border-radius: 10px; background: #0A6AC9; color: #fff; font-size: .82rem; font-weight: 600; transition: background-color .2s; }
    .lx-search button:hover { background: #0857a6; }
    .lx-reset { display: inline-flex; align-items: center; gap: .35rem; font-size: .8rem; font-weight: 600; color: #dc2626; }

    /* Daftar */
    .lx-list { display: flex; flex-direction: column; background: #fff; border: 1px solid #eef0f3; border-radius: 1.3rem; padding: .4rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .lx-row { display: flex; align-items: center; gap: 1rem; padding: .9rem 1rem; border-radius: 1rem; transition: background-color .2s; }
    .lx-row + .lx-row { border-top: 1px dashed #eef0f3; }
    .lx-row:hover { background: #f8fafc; }
    .lx-doc { position: relative; width: 50px; height: 58px; flex-shrink: 0; border-radius: 10px 14px 10px 10px; display: flex; align-items: center; justify-content: center; font-size: 20px; background: linear-gradient(160deg, #042c57, #0A6AC9); color: #fff; box-shadow: 0 10px 20px -14px rgba(4,44,87,.8); }
    .lx-doc::after { content: ''; position: absolute; top: 0; right: 0; width: 14px; height: 14px; border-radius: 0 14px 0 6px; background: rgba(255,255,255,.25); }
    .lx-doc em { position: absolute; bottom: -6px; left: 50%; transform: translateX(-50%); padding: .05rem .4rem; border-radius: 5px; background: #d4a73a; color: #fff; font-size: .55rem; font-style: normal; font-weight: 700; letter-spacing: .04em; }
    .lx-doc.is-none { background: #eef2f7; color: #94a3b8; box-shadow: none; }
    .lx-doc.is-none::after { background: #dbe3ee; }
    .lx-main { flex: 1; min-width: 0; }
    .lx-title { font-size: .92rem; font-weight: 600; color: #0f172a; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .lx-meta { display: flex; flex-wrap: wrap; align-items: center; gap: .35rem .75rem; margin-top: .3rem; font-size: .76rem; color: #64748b; }
    .lx-year { padding: .12rem .55rem; border-radius: 6px; background: #eef4fc; color: #0A6AC9; font-size: .72rem; font-weight: 700; }
    .lx-file { display: inline-flex; align-items: center; gap: .3rem; font-weight: 600; }
    .lx-file.is-ok { color: #0A6AC9; }
    .lx-file.is-ok:hover { text-decoration: underline; text-underline-offset: 3px; }
    .lx-file.is-none { color: #d97706; }
    .lx-file i { font-size: 11px; }
    .lx-desc { margin-top: .3rem; font-size: .78rem; color: #94a3b8; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .lx-side { display: flex; align-items: center; gap: .85rem; flex-shrink: 0; }
    .lx-status { display: inline-flex; align-items: center; gap: .4rem; padding: .3rem .7rem; border-radius: 9999px; font-size: .72rem; font-weight: 600; }
    .lx-status span { width: 6px; height: 6px; border-radius: 9999px; }
    .lx-status.is-on { background: #ecfdf5; color: #15803d; }
    .lx-status.is-on span { background: #22c55e; }
    .lx-status.is-off { background: #f1f5f9; color: #64748b; }
    .lx-status.is-off span { background: #94a3b8; }
    .lx-actions { display: flex; gap: .35rem; }
    .lx-btn { width: 36px; height: 36px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; font-size: 13px; transition: background-color .2s, color .2s; }
    .lx-btn--view { background: #f1f5f9; color: #475569; }
    .lx-btn--view:hover { background: #475569; color: #fff; }
    .lx-btn--edit { background: #eef4fc; color: #0A6AC9; }
    .lx-btn--edit:hover { background: #0A6AC9; color: #fff; }
    .lx-btn--del { background: #fef2f2; color: #dc2626; }
    .lx-btn--del:hover { background: #dc2626; color: #fff; }
    @media (max-width: 640px) {
        .lx-row { flex-wrap: wrap; gap: .75rem; }
        .lx-main { flex-basis: calc(100% - 66px); }
        .lx-side { width: 100%; justify-content: space-between; padding-left: 66px; }
    }

    .lx-pages { padding: .25rem; }

    /* Kosong */
    .lx-empty { display: flex; flex-direction: column; align-items: center; text-align: center; padding: 3.5rem 1.5rem; background: #fff; border: 1px dashed #d7e1ec; border-radius: 1.4rem; }
    .lx-empty__icon { width: 64px; height: 64px; border-radius: 1.1rem; background: #eef4fc; color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 1rem; }
    .lx-empty h3 { font-size: 1rem; font-weight: 600; color: #0f172a; }
    .lx-empty p { margin: .3rem 0 1.25rem; font-size: .84rem; color: #64748b; }
    .lx-empty a { display: inline-flex; align-items: center; gap: .45rem; height: 42px; padding: 0 1.15rem; border-radius: 12px; background: #0A6AC9; color: #fff; font-size: .85rem; font-weight: 600; }
</style>
@endpush

@section('content')
<div class="lx" x-data="{ deleteUrl: '' }" x-on:confirm-action.window="
    if($event.detail.id==='delete-confirm') { const f=document.createElement('form'); f.method='POST'; f.action=deleteUrl; const t=document.querySelector('meta[name=\'csrf-token\']').getAttribute('content'); f.innerHTML='<input type=\'hidden\' name=\'_token\' value=\''+t+'\'><input type=\'hidden\' name=\'_method\' value=\'DELETE\'>'; document.body.appendChild(f); f.submit(); }
">
    <x-admin.confirm-modal
        id="delete-confirm"
        title="Hapus Laporan"
        message="Apakah Anda yakin ingin menghapus laporan ini? Data yang sudah dihapus tidak dapat dikembalikan."
        confirmText="Ya, Hapus"
        variant="danger"
    />

    {{-- Header + ringkasan --}}
    <section class="lx-hero">
        <div class="lx-hero__top">
            <div class="lx-hero__title">
                <span class="lx-hero__icon"><i class="fi fi-rs-document"></i></span>
                <div>
                    <h1>Laporan Perusahaan</h1>
                    <p class="lx-hero__sub">Laporan berstatus Publik dapat dilihat &amp; diunduh di halaman Laporan website.</p>
                </div>
            </div>
            @can('create report')
                <a href="{{ route('admin.laporan.create') }}" class="lx-add"><i class="fi fi-rs-plus-small"></i> Tambah Laporan</a>
            @endcan
        </div>
        <div class="lx-sum">
            <div class="lx-sum__item">
                <span class="lx-sum__icon"><i class="fi fi-rs-list"></i></span>
                <div><p class="lx-sum__val">{{ $stats['total'] }}</p><p class="lx-sum__lbl">Total Laporan</p></div>
            </div>
            <div class="lx-sum__item">
                <span class="lx-sum__icon" style="color:#4ade80"><i class="fi fi-rs-check-circle"></i></span>
                <div><p class="lx-sum__val">{{ $stats['publik'] }}</p><p class="lx-sum__lbl">Publik</p></div>
            </div>
            <div class="lx-sum__item">
                <span class="lx-sum__icon" style="color:#cbd5e1"><i class="fi fi-rs-ban"></i></span>
                <div><p class="lx-sum__val">{{ $stats['draft'] }}</p><p class="lx-sum__lbl">Draf</p></div>
            </div>
            <div class="lx-sum__item">
                <span class="lx-sum__icon" style="color:#fbbf24"><i class="fi fi-rs-exclamation"></i></span>
                <div><p class="lx-sum__val">{{ $stats['tanpaFile'] }}</p><p class="lx-sum__lbl">Belum Ada File</p></div>
            </div>
        </div>
    </section>

    {{-- Filter & pencarian --}}
    <form method="GET" action="{{ url()->current() }}" class="lx-bar">
        <div class="lx-tabs">
            @foreach($tabs as $kode => $tab)
                <a href="{{ $tautan(['status' => $kode]) }}" class="lx-tab {{ (string) $status === (string) $kode ? 'is-active' : '' }}">
                    {{ $tab['label'] }} <span class="lx-tab__count">{{ $tab['count'] }}</span>
                </a>
            @endforeach
        </div>
        @if($status)<input type="hidden" name="status" value="{{ $status }}">@endif
        <select name="filter" class="lx-select" onchange="this.form.submit()" title="Filter tahun">
            <option value="">Semua Tahun</option>
            @foreach($years as $year)
                <option value="{{ $year }}" {{ (string) request('filter') === (string) $year ? 'selected' : '' }}>{{ $year }}</option>
            @endforeach
        </select>
        <div class="lx-search">
            <i class="fi fi-rs-search"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul laporan...">
            <button type="submit">Cari</button>
        </div>
        @if($adaFilter)
            <a href="{{ url()->current() }}" class="lx-reset"><i class="fi fi-rs-cross-small"></i> Reset</a>
        @endif
    </form>

    @if($reports->count())
        <div class="lx-list">
            @foreach($reports as $report)
                @php $ext = $report->file ? strtoupper(pathinfo($report->file, PATHINFO_EXTENSION)) : null; @endphp
                <article class="lx-row">
                    <span class="lx-doc {{ $report->file ? '' : 'is-none' }}" title="{{ $report->file ? 'File tersedia' : 'Belum ada file' }}">
                        <i class="fi {{ $report->file ? 'fi-rs-file-pdf' : 'fi-rs-document' }}"></i>
                        @if($ext)<em>{{ $ext }}</em>@endif
                    </span>
                    <div class="lx-main">
                        <p class="lx-title">{{ $report->title }}</p>
                        <div class="lx-meta">
                            <span class="lx-year">{{ $report->year }}</span>
                            @if($report->file)
                                <a href="{{ route('admin.laporan.file', $report) }}" target="_blank" class="lx-file is-ok"><i class="fi fi-rs-eye"></i> Lihat file</a>
                            @else
                                <span class="lx-file is-none" title="Unggah file lewat Edit"><i class="fi fi-rs-exclamation"></i> Belum ada file</span>
                            @endif
                        </div>
                        <p class="lx-desc" title="{{ $report->description }}">{{ $report->description ?: 'Tanpa deskripsi.' }}</p>
                    </div>
                    <div class="lx-side">
                        @if($report->is_published)
                            <span class="lx-status is-on"><span></span> Publik</span>
                        @else
                            <span class="lx-status is-off"><span></span> Draf</span>
                        @endif
                        <div class="lx-actions">
                            @can('edit report')
                                <a href="{{ route('admin.laporan.edit', $report) }}" class="lx-btn lx-btn--edit" title="Edit" aria-label="Edit {{ $report->title }}"><i class="fi fi-rs-pencil"></i></a>
                            @endcan
                            @can('delete report')
                                <button type="button" class="lx-btn lx-btn--del" title="Hapus" aria-label="Hapus {{ $report->title }}"
                                        x-on:click="deleteUrl = @js(route('admin.laporan.destroy', $report)); $dispatch('open-confirm-modal', { id: 'delete-confirm' })">
                                    <i class="fi fi-rs-trash"></i>
                                </button>
                            @endcan
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if($reports->hasPages())
            <div class="lx-pages">{{ $reports->links() }}</div>
        @endif
    @else
        <div class="lx-empty">
            <span class="lx-empty__icon"><i class="fi {{ $adaFilter ? 'fi-rs-search' : 'fi-rs-document' }}"></i></span>
            <h3>{{ $adaFilter ? 'Tidak ada laporan yang sesuai' : 'Belum ada data laporan' }}</h3>
            <p>{{ $adaFilter ? 'Coba ubah kata kunci, tahun, atau status.' : 'Tambahkan laporan perusahaan pertama.' }}</p>
            @if($adaFilter)
                <a href="{{ url()->current() }}">Tampilkan semua laporan</a>
            @else
                @can('create report')
                    <a href="{{ route('admin.laporan.create') }}"><i class="fi fi-rs-plus-small"></i> Tambah Laporan</a>
                @endcan
            @endif
        </div>
    @endif
</div>
@endsection
