@extends('admin.layouts.master')

@section('title', 'Banner Halaman Depan')
@section('page_title', 'Banner Halaman Depan')

@php
    $filter = request('filter');
    $tabs = [
        ''         => ['label' => 'Semua',    'count' => $stats['total']],
        'active'   => ['label' => 'Aktif',    'count' => $stats['aktif']],
        'inactive' => ['label' => 'Nonaktif', 'count' => $stats['nonaktif']],
    ];
    $adaFilter = request('search') || $filter;
@endphp

@push('styles')
<style>
    .bx i.fi { display: inline-flex; line-height: 1; }
    .bx { display: flex; flex-direction: column; gap: 1.25rem; }

    /* Header */
    .bx-hero { position: relative; overflow: hidden; isolation: isolate; padding: 1.6rem 1.75rem; border-radius: 1.4rem; background: linear-gradient(135deg, #053468 0%, #042c57 55%, #031f40 100%); color: #fff; box-shadow: 0 20px 40px -26px rgba(4,44,87,.7); }
    .bx-hero::before { content: ''; position: absolute; z-index: -1; right: -60px; top: 50%; width: 300px; aspect-ratio: 1; transform: translateY(-50%); background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .1; }
    .bx-hero__top { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; }
    .bx-hero__title { display: flex; align-items: center; gap: 1rem; }
    .bx-hero__icon { width: 50px; height: 50px; flex-shrink: 0; border-radius: 15px; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.16); color: #e8bf4a; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .bx-hero h1 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 700; }
    .bx-hero__sub { margin-top: .15rem; font-size: .85rem; color: rgba(255,255,255,.7); max-width: 40rem; }
    .bx-add { display: inline-flex; align-items: center; gap: .5rem; height: 44px; padding: 0 1.2rem; border-radius: 12px; background: linear-gradient(135deg, #d4a73a, #e8bf4a); color: #042c57; font-size: .86rem; font-weight: 600; box-shadow: 0 12px 24px -12px rgba(232,191,74,.75); transition: filter .2s; }
    .bx-add:hover { filter: brightness(1.06); }
    .bx-sum { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .75rem; margin-top: 1.4rem; }
    .bx-sum__item { display: flex; align-items: center; gap: .75rem; padding: .85rem 1rem; border-radius: 1rem; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12); }
    .bx-sum__icon { width: 38px; height: 38px; flex-shrink: 0; border-radius: 11px; background: rgba(255,255,255,.12); display: flex; align-items: center; justify-content: center; font-size: 15px; }
    .bx-sum__val { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 700; line-height: 1; }
    .bx-sum__lbl { margin-top: .25rem; font-size: .74rem; color: rgba(255,255,255,.65); }
    @media (max-width: 640px) { .bx-sum { grid-template-columns: 1fr; } .bx-add { width: 100%; justify-content: center; } }

    /* Toolbar */
    .bx-bar { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem; }
    .bx-tabs { display: inline-flex; padding: .25rem; gap: .2rem; border-radius: 12px; background: #fff; border: 1px solid #e8edf3; }
    .bx-tab { display: inline-flex; align-items: center; gap: .4rem; padding: .5rem .9rem; border-radius: 9px; font-size: .82rem; font-weight: 600; color: #64748b; white-space: nowrap; transition: background-color .2s, color .2s; }
    .bx-tab:hover { color: #0f172a; }
    .bx-tab.is-active { background: #042c57; color: #fff; }
    .bx-tab__count { min-width: 20px; padding: 0 .4rem; border-radius: 9999px; background: #f1f5f9; color: #475569; font-size: .7rem; text-align: center; }
    .bx-tab.is-active .bx-tab__count { background: rgba(255,255,255,.18); color: #fff; }
    .bx-search { flex: 1; min-width: 220px; display: flex; align-items: center; gap: .5rem; padding: .35rem .35rem .35rem 1rem; background: #fff; border: 1px solid #e8edf3; border-radius: 14px; transition: border-color .2s, box-shadow .2s; }
    .bx-search:focus-within { border-color: #0A6AC9; box-shadow: 0 0 0 4px rgba(10,106,201,.1); }
    .bx-search > i { color: #94a3b8; font-size: 14px; }
    .bx-search input { flex: 1; min-width: 0; height: 36px; border: 0; outline: none; background: transparent; font-size: .88rem; color: #0f172a; }
    .bx-search input:focus { box-shadow: none; }
    .bx-search button { height: 36px; padding: 0 1rem; border-radius: 10px; background: #0A6AC9; color: #fff; font-size: .82rem; font-weight: 600; transition: background-color .2s; }
    .bx-search button:hover { background: #0857a6; }
    .bx-reset { display: inline-flex; align-items: center; gap: .35rem; font-size: .8rem; font-weight: 600; color: #dc2626; }

    /* Daftar */
    .bx-list { display: flex; flex-direction: column; background: #fff; border: 1px solid #eef0f3; border-radius: 1.3rem; padding: .4rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .bx-row { display: flex; align-items: center; gap: 1rem; padding: .85rem 1rem; border-radius: 1rem; transition: background-color .2s; }
    .bx-row + .bx-row { border-top: 1px dashed #eef0f3; }
    .bx-row:hover { background: #f8fafc; }
    .bx-order { width: 30px; height: 30px; flex-shrink: 0; border-radius: 9px; background: #f1f5f9; color: #64748b; display: flex; align-items: center; justify-content: center; font-size: .76rem; font-weight: 700; }
    .bx-thumb { position: relative; width: 76px; height: 76px; flex-shrink: 0; border-radius: 14px; overflow: hidden; background: #f1f5f9; border: 1px solid #e2e8f0; cursor: zoom-in; }
    .bx-thumb img { width: 100%; height: 100%; object-fit: cover; transition: transform .4s; }
    .bx-thumb:hover img { transform: scale(1.08); }
    .bx-thumb__zoom { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; background: rgba(4,28,56,.45); color: #fff; font-size: 16px; opacity: 0; transition: opacity .25s; }
    .bx-thumb:hover .bx-thumb__zoom { opacity: 1; }
    .bx-thumb__broken { position: absolute; inset: 0; display: none; align-items: center; justify-content: center; color: #cbd5e1; font-size: 20px; background: repeating-linear-gradient(45deg, #f8fafc, #f8fafc 6px, #f1f5f9 6px, #f1f5f9 12px); }
    .bx-thumb.is-broken { cursor: default; }
    .bx-thumb.is-broken .bx-thumb__broken { display: flex; }
    .bx-thumb.is-broken .bx-thumb__zoom { display: none; }
    .bx-row.is-off .bx-thumb img { filter: grayscale(.85); opacity: .6; }
    .bx-main { flex: 1; min-width: 0; }
    .bx-title { font-size: .92rem; font-weight: 600; color: #0f172a; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .bx-row.is-off .bx-title { color: #64748b; }
    .bx-meta { display: flex; flex-wrap: wrap; align-items: center; gap: .3rem .9rem; margin-top: .3rem; font-size: .76rem; color: #64748b; }
    .bx-meta span { display: inline-flex; align-items: center; gap: .3rem; }
    .bx-meta i { font-size: 11px; color: #94a3b8; }
    .bx-warn { display: none; align-items: center; gap: .3rem; margin-top: .3rem; font-size: .74rem; font-weight: 600; color: #d97706; }
    .bx-row.has-broken .bx-warn { display: flex; }
    .bx-side { display: flex; align-items: center; gap: .85rem; flex-shrink: 0; }
    .bx-status { display: inline-flex; align-items: center; gap: .4rem; padding: .3rem .7rem; border-radius: 9999px; font-size: .72rem; font-weight: 600; }
    .bx-status span { width: 6px; height: 6px; border-radius: 9999px; }
    .bx-status.is-on { background: #ecfdf5; color: #15803d; }
    .bx-status.is-on span { background: #22c55e; }
    .bx-status.is-off { background: #f1f5f9; color: #64748b; }
    .bx-status.is-off span { background: #94a3b8; }
    .bx-actions { display: flex; gap: .35rem; }
    .bx-btn { width: 36px; height: 36px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; font-size: 13px; transition: background-color .2s, color .2s; }
    .bx-btn--edit { background: #eef4fc; color: #0A6AC9; }
    .bx-btn--edit:hover { background: #0A6AC9; color: #fff; }
    .bx-btn--del { background: #fef2f2; color: #dc2626; }
    .bx-btn--del:hover { background: #dc2626; color: #fff; }
    @media (max-width: 640px) {
        .bx-row { flex-wrap: wrap; gap: .75rem; }
        .bx-order { display: none; }
        .bx-main { flex-basis: calc(100% - 92px); }
        .bx-side { width: 100%; justify-content: space-between; padding-left: 92px; }
    }
    .bx-pages { padding: .25rem; }

    /* Versi lebih ringkas */
    .bx-row { gap: .75rem; padding: .5rem .75rem; border-radius: .8rem; }
    .bx-order { width: 24px; height: 24px; border-radius: 7px; font-size: .7rem; }
    .bx-thumb { width: 52px; height: 52px; border-radius: 10px; }
    .bx-thumb__zoom { font-size: 13px; }
    .bx-thumb__broken { font-size: 15px; }
    .bx-title { font-size: .84rem; }
    .bx-meta { margin-top: .12rem; gap: .2rem .75rem; font-size: .7rem; }
    .bx-meta i { font-size: 10px; }
    .bx-warn { margin-top: .12rem; font-size: .7rem; }
    .bx-side { gap: .6rem; }
    .bx-status { padding: .2rem .55rem; font-size: .66rem; }
    .bx-btn { width: 30px; height: 30px; border-radius: 8px; font-size: 12px; }
    @media (max-width: 640px) { .bx-main { flex-basis: calc(100% - 66px); } .bx-side { padding-left: 64px; } }

    /* Kosong */
    .bx-empty { display: flex; flex-direction: column; align-items: center; text-align: center; padding: 3.5rem 1.5rem; background: #fff; border: 1px dashed #d7e1ec; border-radius: 1.4rem; }
    .bx-empty__icon { width: 64px; height: 64px; border-radius: 1.1rem; background: #eef4fc; color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 1rem; }
    .bx-empty h3 { font-size: 1rem; font-weight: 600; color: #0f172a; }
    .bx-empty p { margin: .3rem 0 1.25rem; font-size: .84rem; color: #64748b; }
    .bx-empty a { display: inline-flex; align-items: center; gap: .45rem; height: 42px; padding: 0 1.15rem; border-radius: 12px; background: #0A6AC9; color: #fff; font-size: .85rem; font-weight: 600; }

    /* Lightbox */
    .bx-lightbox { position: fixed; inset: 0; z-index: 60; background: rgba(3,14,28,.85); -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px); display: flex; align-items: center; justify-content: center; padding: 1.5rem; }
    .bx-lightbox img { max-width: min(90vw, 760px); max-height: 85vh; border-radius: 1rem; box-shadow: 0 30px 60px -20px rgba(0,0,0,.6); background: #fff; }
    .bx-lightbox__close { position: absolute; top: 1rem; right: 1rem; width: 42px; height: 42px; border-radius: 12px; background: rgba(255,255,255,.12); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 18px; transition: background-color .2s; }
    .bx-lightbox__close:hover { background: rgba(255,255,255,.24); }
</style>
@endpush

@section('content')
<div class="bx" x-data="{ deleteUrl: '', zoom: null }"
     x-on:keydown.escape.window="zoom = null"
     x-on:confirm-action.window="
        if($event.detail.id==='delete-confirm') { const f=document.createElement('form'); f.method='POST'; f.action=deleteUrl; const t=document.querySelector('meta[name=\'csrf-token\']').getAttribute('content'); f.innerHTML='<input type=\'hidden\' name=\'_token\' value=\''+t+'\'><input type=\'hidden\' name=\'_method\' value=\'DELETE\'>'; document.body.appendChild(f); f.submit(); }
     ">
    <x-admin.confirm-modal id="delete-confirm" title="Hapus Banner" message="Apakah Anda yakin ingin menghapus banner ini? Gambar banner juga akan dihapus." confirmText="Ya, Hapus" variant="danger" />

    {{-- Header + ringkasan --}}
    <section class="bx-hero">
        <div class="bx-hero__top">
            <div class="bx-hero__title">
                <span class="bx-hero__icon"><i class="fi fi-rs-images"></i></span>
                <div>
                    <h1>Banner Halaman Depan</h1>
                    <p class="bx-hero__sub">Banner aktif tampil bergantian sebagai poster/slider di beranda website, sesuai urutannya.</p>
                </div>
            </div>
            @can('create banner')
                <a href="{{ route('admin.banner.create') }}" class="bx-add"><i class="fi fi-rs-plus-small"></i> Tambah Banner</a>
            @endcan
        </div>
        <div class="bx-sum">
            <div class="bx-sum__item">
                <span class="bx-sum__icon"><i class="fi fi-rs-list"></i></span>
                <div><p class="bx-sum__val">{{ $stats['total'] }}</p><p class="bx-sum__lbl">Total Banner</p></div>
            </div>
            <div class="bx-sum__item">
                <span class="bx-sum__icon" style="color:#4ade80"><i class="fi fi-rs-check-circle"></i></span>
                <div><p class="bx-sum__val">{{ $stats['aktif'] }}</p><p class="bx-sum__lbl">Aktif di Beranda</p></div>
            </div>
            <div class="bx-sum__item">
                <span class="bx-sum__icon" style="color:#cbd5e1"><i class="fi fi-rs-ban"></i></span>
                <div><p class="bx-sum__val">{{ $stats['nonaktif'] }}</p><p class="bx-sum__lbl">Disembunyikan</p></div>
            </div>
        </div>
    </section>

    {{-- Filter & pencarian --}}
    <form method="GET" action="{{ url()->current() }}" class="bx-bar">
        <div class="bx-tabs">
            @foreach($tabs as $kode => $tab)
                <a href="{{ url()->current() . '?' . http_build_query(array_filter(['filter' => $kode, 'search' => request('search')])) }}"
                   class="bx-tab {{ (string) $filter === (string) $kode ? 'is-active' : '' }}">
                    {{ $tab['label'] }} <span class="bx-tab__count">{{ $tab['count'] }}</span>
                </a>
            @endforeach
        </div>
        @if($filter)<input type="hidden" name="filter" value="{{ $filter }}">@endif
        <div class="bx-search">
            <i class="fi fi-rs-search"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul banner...">
            <button type="submit">Cari</button>
        </div>
        @if($adaFilter)
            <a href="{{ url()->current() }}" class="bx-reset"><i class="fi fi-rs-cross-small"></i> Reset</a>
        @endif
    </form>

    @if($banners->count())
        <div class="bx-list">
            @foreach($banners as $banner)
                @php $img = asset('storage/' . $banner->image); @endphp
                <article class="bx-row {{ $banner->is_active ? '' : 'is-off' }}">
                    <span class="bx-order" title="Urutan tampil">{{ $banner->sort_order }}</span>
                    <div class="bx-thumb" title="Klik untuk memperbesar"
                         @click="$el.classList.contains('is-broken') || (zoom = @js($img))">
                        <img src="{{ $img }}" alt="{{ $banner->title ?? 'Banner' }}" loading="lazy"
                             onerror="this.parentElement.classList.add('is-broken'); this.closest('.bx-row').classList.add('has-broken'); this.remove();">
                        <span class="bx-thumb__zoom"><i class="fi fi-rs-search"></i></span>
                        <div class="bx-thumb__broken"><i class="fi fi-rs-picture"></i></div>
                    </div>
                    <div class="bx-main">
                        <p class="bx-title" title="{{ $banner->title }}">{{ $banner->title ?: 'Tanpa judul' }}</p>
                        <div class="bx-meta">
                            <span><i class="fi fi-rs-sort-amount-down-alt"></i> Urutan ke-{{ $banner->sort_order }}</span>
                            <span><i class="fi fi-rs-clock"></i> Diperbarui {{ $banner->updated_at?->diffForHumans() ?? '-' }}</span>
                        </div>
                        <p class="bx-warn"><i class="fi fi-rs-exclamation"></i> File gambar tidak ditemukan, unggah ulang lewat Edit.</p>
                    </div>
                    <div class="bx-side">
                        @if($banner->is_active)
                            <span class="bx-status is-on"><span></span> Aktif</span>
                        @else
                            <span class="bx-status is-off"><span></span> Nonaktif</span>
                        @endif
                        <div class="bx-actions">
                            @can('edit banner')
                                <a href="{{ route('admin.banner.edit', $banner) }}" class="bx-btn bx-btn--edit" title="Edit" aria-label="Edit banner"><i class="fi fi-rs-pencil"></i></a>
                            @endcan
                            @can('delete banner')
                                <button type="button" class="bx-btn bx-btn--del" title="Hapus" aria-label="Hapus banner"
                                        x-on:click="deleteUrl = @js(route('admin.banner.destroy', $banner)); $dispatch('open-confirm-modal', { id: 'delete-confirm' })">
                                    <i class="fi fi-rs-trash"></i>
                                </button>
                            @endcan
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if($banners->hasPages())
            <div class="bx-pages">{{ $banners->links() }}</div>
        @endif
    @else
        <div class="bx-empty">
            <span class="bx-empty__icon"><i class="fi {{ $adaFilter ? 'fi-rs-search' : 'fi-rs-images' }}"></i></span>
            <h3>{{ $adaFilter ? 'Tidak ada banner yang sesuai' : 'Belum ada banner' }}</h3>
            <p>{{ $adaFilter ? 'Coba ubah kata kunci atau filter status.' : 'Tambahkan banner pertama untuk ditampilkan di beranda.' }}</p>
            @if($adaFilter)
                <a href="{{ url()->current() }}">Tampilkan semua banner</a>
            @else
                @can('create banner')
                    <a href="{{ route('admin.banner.create') }}"><i class="fi fi-rs-plus-small"></i> Tambah Banner</a>
                @endcan
            @endif
        </div>
    @endif

    {{-- Pratinjau gambar besar --}}
    <div class="bx-lightbox" x-show="zoom" x-cloak x-transition.opacity @click="zoom = null">
        <img :src="zoom" alt="Pratinjau banner" @click.stop>
        <button type="button" class="bx-lightbox__close" @click="zoom = null" title="Tutup"><i class="fi fi-rs-cross-small"></i></button>
    </div>
</div>
@endsection
