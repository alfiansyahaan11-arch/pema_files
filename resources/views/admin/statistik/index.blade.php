@extends('admin.layouts.master')

@section('title', 'Statistik Beranda')
@section('page_title', 'Statistik Beranda')

@php
    $total = $statistik->count();
    $aktifCount = $statistik->where('is_active', true)->count();
    $nonaktifCount = $total - $aktifCount;
@endphp

@push('styles')
<style>
    .sx i.fi { display: inline-flex; line-height: 1; }
    .sx { display: flex; flex-direction: column; gap: 1.25rem; max-width: 72rem; margin: 0 auto; }

    /* Header */
    .sx-hero { position: relative; overflow: hidden; isolation: isolate; padding: 1.6rem 1.75rem; border-radius: 1.4rem; background: linear-gradient(135deg, #053468 0%, #042c57 55%, #031f40 100%); color: #fff; box-shadow: 0 20px 40px -26px rgba(4,44,87,.7); }
    .sx-hero::before { content: ''; position: absolute; z-index: -1; right: -60px; top: 50%; width: 300px; aspect-ratio: 1; transform: translateY(-50%); background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .1; }
    .sx-hero__top { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; }
    .sx-hero__title { display: flex; align-items: center; gap: 1rem; }
    .sx-hero__icon { width: 50px; height: 50px; flex-shrink: 0; border-radius: 15px; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.16); color: #e8bf4a; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .sx-hero h1 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 700; }
    .sx-hero__title p { margin-top: .15rem; font-size: .85rem; color: rgba(255,255,255,.7); }
    .sx-add { display: inline-flex; align-items: center; gap: .5rem; height: 44px; padding: 0 1.2rem; border-radius: 12px; background: linear-gradient(135deg, #d4a73a, #e8bf4a); color: #042c57; font-size: .86rem; font-weight: 600; box-shadow: 0 12px 24px -12px rgba(232,191,74,.75); transition: filter .2s; }
    .sx-add:hover { filter: brightness(1.06); }
    .sx-sum { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .75rem; margin-top: 1.4rem; }
    .sx-sum__item { display: flex; align-items: center; gap: .75rem; padding: .85rem 1rem; border-radius: 1rem; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12); }
    .sx-sum__icon { width: 38px; height: 38px; flex-shrink: 0; border-radius: 11px; background: rgba(255,255,255,.12); display: flex; align-items: center; justify-content: center; font-size: 15px; }
    .sx-sum__val { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 700; line-height: 1; }
    .sx-sum__lbl { margin-top: .25rem; font-size: .74rem; color: rgba(255,255,255,.65); }
    @media (max-width: 640px) { .sx-sum { grid-template-columns: 1fr; } .sx-add { width: 100%; justify-content: center; } }

    .sx-flash { display: flex; align-items: center; gap: .6rem; padding: .85rem 1rem; border-radius: 1rem; background: #ecfdf5; border: 1px solid #bbf7d0; color: #15803d; font-size: .86rem; }

    /* Judul bagian */
    .sx-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .5rem; }
    .sx-head h2 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1rem; font-weight: 600; color: #0f172a; }
    .sx-head p { font-size: .78rem; color: #94a3b8; }

    /* Kartu statistik */
    .sx-grid { display: grid; gap: 1rem; }
    @media (min-width: 640px) { .sx-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (min-width: 1024px) { .sx-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1.25rem; } }
    .sx-card { display: flex; flex-direction: column; background: #fff; border: 1px solid #eef0f3; border-radius: 1.35rem; padding: .5rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); transition: border-color .25s, box-shadow .25s; }
    .sx-card:hover { border-color: #dbe7f5; box-shadow: 0 22px 40px -28px rgba(4,44,87,.5); }

    .sx-show { position: relative; overflow: hidden; padding: 1.25rem 1.25rem 1.15rem; border-radius: 1rem; background: linear-gradient(145deg, #0A6AC9, #042c57); color: #fff; }
    .sx-show::after { content: ''; position: absolute; right: -40px; top: -40px; width: 130px; height: 130px; border-radius: 9999px; background: rgba(255,255,255,.08); }
    .sx-card.is-off .sx-show { background: linear-gradient(145deg, #94a3b8, #64748b); }
    .sx-order { position: absolute; top: .85rem; right: .85rem; z-index: 1; min-width: 30px; height: 30px; padding: 0 .5rem; border-radius: 9px; background: rgba(255,255,255,.16); display: flex; align-items: center; justify-content: center; font-size: .75rem; font-weight: 600; }
    .sx-value { position: relative; z-index: 1; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 2.1rem; font-weight: 800; line-height: 1.1; font-variant-numeric: tabular-nums; letter-spacing: -.01em; }
    .sx-value small { font-size: 1.1rem; font-weight: 700; color: #e8bf4a; margin-left: .15rem; }
    .sx-card.is-off .sx-value small { color: #f1f5f9; }
    .sx-label { position: relative; z-index: 1; margin-top: .35rem; font-size: .86rem; font-weight: 500; color: rgba(255,255,255,.85); }
    .sx-bar { position: relative; z-index: 1; width: 34px; height: 3px; margin-top: .85rem; border-radius: 9999px; background: #e8bf4a; }
    .sx-card.is-off .sx-bar { background: rgba(255,255,255,.5); }

    .sx-body { display: flex; flex-direction: column; flex: 1; padding: .9rem .75rem .5rem; }
    .sx-desc { font-size: .82rem; line-height: 1.6; color: #64748b; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .sx-desc.is-empty { color: #cbd5e1; font-style: italic; }
    .sx-foot { display: flex; align-items: center; justify-content: space-between; gap: .5rem; margin-top: auto; padding-top: .9rem; }
    .sx-status { display: inline-flex; align-items: center; gap: .4rem; padding: .3rem .7rem; border-radius: 9999px; font-size: .72rem; font-weight: 600; }
    .sx-status span { width: 6px; height: 6px; border-radius: 9999px; }
    .sx-status.is-on { background: #ecfdf5; color: #15803d; }
    .sx-status.is-on span { background: #22c55e; }
    .sx-status.is-off { background: #f1f5f9; color: #64748b; }
    .sx-status.is-off span { background: #94a3b8; }
    .sx-actions { display: flex; gap: .35rem; }
    .sx-btn { width: 36px; height: 36px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; font-size: 13px; transition: background-color .2s, color .2s; }
    .sx-btn--edit { background: #eef4fc; color: #0A6AC9; }
    .sx-btn--edit:hover { background: #0A6AC9; color: #fff; }
    .sx-btn--del { background: #fef2f2; color: #dc2626; }
    .sx-btn--del:hover { background: #dc2626; color: #fff; }

    /* Daftar (list) */
    .sx-list { display: flex; flex-direction: column; background: #fff; border: 1px solid #eef0f3; border-radius: 1.3rem; padding: .4rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .sx-row { display: flex; align-items: center; gap: 1rem; padding: .85rem 1rem; border-radius: 1rem; transition: background-color .2s; }
    .sx-row + .sx-row { border-top: 1px dashed #eef0f3; }
    .sx-row:hover { background: #f8fafc; }
    .sx-row__order { width: 32px; height: 32px; flex-shrink: 0; border-radius: 10px; background: #f1f5f9; color: #64748b; display: flex; align-items: center; justify-content: center; font-size: .78rem; font-weight: 600; }
    .sx-row__value { min-width: 96px; flex-shrink: 0; padding: .55rem .85rem; border-radius: 12px; background: linear-gradient(145deg, #0A6AC9, #042c57); color: #fff; text-align: center; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.15rem; font-weight: 700; font-variant-numeric: tabular-nums; box-shadow: 0 10px 20px -14px rgba(4,44,87,.8); }
    .sx-row__value small { font-size: .85rem; color: #e8bf4a; margin-left: .1rem; }
    .sx-row.is-off .sx-row__value { background: linear-gradient(145deg, #94a3b8, #64748b); box-shadow: none; }
    .sx-row.is-off .sx-row__value small { color: #f1f5f9; }
    .sx-row__main { flex: 1; min-width: 0; }
    .sx-row__label { font-size: .9rem; font-weight: 600; color: #0f172a; }
    .sx-row.is-off .sx-row__label { color: #64748b; }
    .sx-row__desc { margin-top: .15rem; font-size: .78rem; color: #94a3b8; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .sx-row__desc.is-empty { font-style: italic; color: #cbd5e1; }
    .sx-row__side { display: flex; align-items: center; gap: .85rem; flex-shrink: 0; }
    @media (max-width: 640px) {
        .sx-row { flex-wrap: wrap; gap: .75rem; }
        .sx-row__main { flex-basis: calc(100% - 48px - 110px); }
        .sx-row__side { width: 100%; justify-content: space-between; padding-left: 44px; }
    }

    /* Kosong */
    .sx-empty { display: flex; flex-direction: column; align-items: center; text-align: center; padding: 3.5rem 1.5rem; background: #fff; border: 1px dashed #d7e1ec; border-radius: 1.4rem; }
    .sx-empty__icon { width: 64px; height: 64px; border-radius: 1.1rem; background: #eef4fc; color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 1rem; }
    .sx-empty h3 { font-size: 1rem; font-weight: 600; color: #0f172a; }
    .sx-empty p { margin: .3rem 0 1.25rem; font-size: .84rem; color: #64748b; }
    .sx-empty a { display: inline-flex; align-items: center; gap: .45rem; height: 42px; padding: 0 1.15rem; border-radius: 12px; background: #0A6AC9; color: #fff; font-size: .85rem; font-weight: 600; }
</style>
@endpush

@section('content')
<div class="sx">

    {{-- Header + ringkasan --}}
    <section class="sx-hero">
        <div class="sx-hero__top">
            <div class="sx-hero__title">
                <span class="sx-hero__icon"><i class="fi fi-rs-stats"></i></span>
                <div>
                    <h1>Statistik Beranda</h1>
                    <p>Kelola angka pencapaian yang tampil di halaman depan website</p>
                </div>
            </div>
            <a href="{{ route('admin.statistik.create') }}" class="sx-add"><i class="fi fi-rs-plus-small"></i> Tambah Statistik</a>
        </div>
        <div class="sx-sum">
            <div class="sx-sum__item">
                <span class="sx-sum__icon"><i class="fi fi-rs-list"></i></span>
                <div><p class="sx-sum__val">{{ $total }}</p><p class="sx-sum__lbl">Total Statistik</p></div>
            </div>
            <div class="sx-sum__item">
                <span class="sx-sum__icon" style="color:#4ade80"><i class="fi fi-rs-check-circle"></i></span>
                <div><p class="sx-sum__val">{{ $aktifCount }}</p><p class="sx-sum__lbl">Tampil di Beranda</p></div>
            </div>
            <div class="sx-sum__item">
                <span class="sx-sum__icon" style="color:#cbd5e1"><i class="fi fi-rs-ban"></i></span>
                <div><p class="sx-sum__val">{{ $nonaktifCount }}</p><p class="sx-sum__lbl">Disembunyikan</p></div>
            </div>
        </div>
    </section>

    @if (session('status'))
        <div class="sx-flash"><i class="fi fi-rs-check-circle"></i> {{ session('status') }}</div>
    @endif

    @if($total)
        <div class="sx-head">
            <h2>Daftar Statistik</h2>
            <p>Diurutkan sesuai urutan tampil di beranda</p>
        </div>

        <div class="sx-list">
            @foreach ($statistik as $item)
                <article class="sx-row {{ $item->is_active ? '' : 'is-off' }}">
                    <span class="sx-row__order" title="Urutan tampil">{{ $item->urutan }}</span>
                    <span class="sx-row__value">{{ $item->prefix }}{{ $item->value_formatted }}@if($item->suffix)<small>{{ $item->suffix }}</small>@endif</span>
                    <div class="sx-row__main">
                        <p class="sx-row__label">{{ $item->label }}</p>
                        <p class="sx-row__desc {{ $item->deskripsi ? '' : 'is-empty' }}">{{ $item->deskripsi ?: 'Tidak ada deskripsi' }}</p>
                    </div>
                    <div class="sx-row__side">
                        @if ($item->is_active)
                            <span class="sx-status is-on"><span></span> Tampil</span>
                        @else
                            <span class="sx-status is-off"><span></span> Disembunyikan</span>
                        @endif
                        <div class="sx-actions">
                            <a href="{{ route('admin.statistik.edit', $item) }}" class="sx-btn sx-btn--edit" title="Edit" aria-label="Edit {{ $item->label }}"><i class="fi fi-rs-pencil"></i></a>
                            @can('delete statistik')
                                <form action="{{ route('admin.statistik.destroy', $item) }}" method="POST"
                                      onsubmit="return confirm('Hapus statistik &quot;{{ $item->label }}&quot;?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="sx-btn sx-btn--del" title="Hapus" aria-label="Hapus {{ $item->label }}"><i class="fi fi-rs-trash"></i></button>
                                </form>
                            @endcan
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="sx-empty">
            <span class="sx-empty__icon"><i class="fi fi-rs-stats"></i></span>
            <h3>Belum ada data statistik</h3>
            <p>Tambahkan angka pencapaian pertama untuk ditampilkan di beranda.</p>
            <a href="{{ route('admin.statistik.create') }}"><i class="fi fi-rs-plus-small"></i> Tambah Statistik</a>
        </div>
    @endif
</div>
@endsection
