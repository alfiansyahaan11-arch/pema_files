@extends('admin.layouts.master')

@section('title', 'Galeri Foto')
@section('page_title', 'Galeri Foto')

@php
    $fotoDari = fn ($image) => array_values(array_filter(array_map('trim', explode(',', (string) $image))));
    $semuaGambar = \App\Models\Gallery::pluck('image');
    $totalAlbum = $semuaGambar->count();
    $totalFoto = $semuaGambar->sum(fn ($img) => count($fotoDari($img)));
    $terbaru = \App\Models\Gallery::latest('updated_at')->value('updated_at');
@endphp

@push('styles')
<style>
    .gx i.fi { display: inline-flex; line-height: 1; }
    .gx { display: flex; flex-direction: column; gap: 1.25rem; }

    /* Header */
    .gx-hero { position: relative; overflow: hidden; isolation: isolate; padding: 1.6rem 1.75rem; border-radius: 1.4rem; background: linear-gradient(135deg, #053468 0%, #042c57 55%, #031f40 100%); color: #fff; box-shadow: 0 20px 40px -26px rgba(4,44,87,.7); }
    .gx-hero::before { content: ''; position: absolute; z-index: -1; right: -60px; top: 50%; width: 300px; aspect-ratio: 1; transform: translateY(-50%); background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .1; }
    .gx-hero__top { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; }
    .gx-hero__title { display: flex; align-items: center; gap: 1rem; }
    .gx-hero__icon { width: 50px; height: 50px; flex-shrink: 0; border-radius: 15px; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.16); color: #e8bf4a; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .gx-hero h1 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 700; }
    .gx-hero__sub { margin-top: .15rem; font-size: .85rem; color: rgba(255,255,255,.7); }
    .gx-add { display: inline-flex; align-items: center; gap: .5rem; height: 44px; padding: 0 1.2rem; border-radius: 12px; background: linear-gradient(135deg, #d4a73a, #e8bf4a); color: #042c57; font-size: .86rem; font-weight: 600; box-shadow: 0 12px 24px -12px rgba(232,191,74,.75); transition: filter .2s; }
    .gx-add:hover { filter: brightness(1.06); }
    .gx-sum { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .75rem; margin-top: 1.4rem; }
    .gx-sum__item { display: flex; align-items: center; gap: .75rem; padding: .85rem 1rem; border-radius: 1rem; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12); min-width: 0; }
    .gx-sum__icon { width: 38px; height: 38px; flex-shrink: 0; border-radius: 11px; background: rgba(255,255,255,.12); display: flex; align-items: center; justify-content: center; font-size: 15px; }
    .gx-sum__val { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 700; line-height: 1; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    /* Teks panjang: line-height normal agar huruf berekor (g, y) tidak terpotong oleh overflow */
    .gx-sum__val.is-sm { font-size: 1rem; line-height: 1.3; padding-bottom: .05rem; }
    .gx-sum__lbl { margin-top: .25rem; font-size: .74rem; color: rgba(255,255,255,.65); }
    @media (max-width: 640px) { .gx-sum { grid-template-columns: 1fr; } .gx-add { width: 100%; justify-content: center; } }

    /* Toolbar */
    .gx-bar { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem; }
    .gx-search { flex: 1; min-width: 220px; display: flex; align-items: center; gap: .5rem; padding: .35rem .35rem .35rem 1rem; background: #fff; border: 1px solid #e8edf3; border-radius: 14px; transition: border-color .2s, box-shadow .2s; }
    .gx-search:focus-within { border-color: #0A6AC9; box-shadow: 0 0 0 4px rgba(10,106,201,.1); }
    .gx-search > i { color: #94a3b8; font-size: 14px; }
    .gx-search input { flex: 1; min-width: 0; height: 36px; border: 0; outline: none; background: transparent; font-size: .88rem; color: #0f172a; }
    .gx-search input:focus { box-shadow: none; }
    .gx-search button { height: 36px; padding: 0 1rem; border-radius: 10px; background: #0A6AC9; color: #fff; font-size: .82rem; font-weight: 600; transition: background-color .2s; }
    .gx-search button:hover { background: #0857a6; }
    .gx-reset { display: inline-flex; align-items: center; gap: .35rem; font-size: .8rem; font-weight: 600; color: #dc2626; }

    /* Daftar */
    .gx-list { display: flex; flex-direction: column; background: #fff; border: 1px solid #eef0f3; border-radius: 1.3rem; padding: .4rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .gx-row { display: flex; align-items: center; gap: 1rem; padding: .85rem 1rem; border-radius: 1rem; transition: background-color .2s; }
    .gx-row + .gx-row { border-top: 1px dashed #eef0f3; }
    .gx-row:hover { background: #f8fafc; }
    .gx-order { width: 30px; height: 30px; flex-shrink: 0; border-radius: 9px; background: #f1f5f9; color: #64748b; display: flex; align-items: center; justify-content: center; font-size: .76rem; font-weight: 700; }

    .gx-stack { position: relative; width: 96px; height: 72px; flex-shrink: 0; margin: 0 .5rem 0 .25rem; }
    .gx-stack__img { position: absolute; inset: 0; border-radius: 12px; overflow: hidden; background: #e8eef6; border: 2px solid #fff; box-shadow: 0 6px 14px -8px rgba(15,23,42,.5); }
    .gx-stack__img img { width: 100%; height: 100%; object-fit: cover; }
    .gx-stack__img--2 { transform: rotate(6deg) translate(6px, -2px); opacity: .8; }
    .gx-stack__img--3 { transform: rotate(-5deg) translate(-4px, 1px); opacity: .7; }
    .gx-stack__img--1 { z-index: 2; transition: transform .3s; }
    .gx-row:hover .gx-stack__img--1 { transform: translateY(-2px); }
    .gx-stack__empty { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; color: #b6c4d6; font-size: 20px; }
    .gx-stack__count { position: absolute; z-index: 3; right: -6px; bottom: -6px; display: inline-flex; align-items: center; gap: .2rem; padding: .15rem .45rem; border-radius: 9999px; background: #042c57; color: #fff; font-size: .66rem; font-weight: 700; border: 2px solid #fff; }

    .gx-main { flex: 1; min-width: 0; }
    .gx-title { font-size: .92rem; font-weight: 600; color: #0f172a; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .gx-meta { display: flex; flex-wrap: wrap; align-items: center; gap: .3rem .9rem; margin-top: .3rem; font-size: .76rem; color: #64748b; }
    .gx-meta span { display: inline-flex; align-items: center; gap: .3rem; }
    .gx-meta i { font-size: 11px; color: #94a3b8; }
    .gx-cap { margin-top: .3rem; font-size: .78rem; color: #94a3b8; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .gx-cap.is-empty { font-style: italic; color: #cbd5e1; }
    .gx-actions { display: flex; gap: .35rem; flex-shrink: 0; }
    .gx-btn { width: 36px; height: 36px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; font-size: 13px; transition: background-color .2s, color .2s; }
    .gx-btn--edit { background: #eef4fc; color: #0A6AC9; }
    .gx-btn--edit:hover { background: #0A6AC9; color: #fff; }
    .gx-btn--del { background: #fef2f2; color: #dc2626; }
    .gx-btn--del:hover { background: #dc2626; color: #fff; }
    @media (max-width: 640px) {
        .gx-row { flex-wrap: wrap; gap: .75rem; }
        .gx-order { display: none; }
        .gx-main { flex-basis: calc(100% - 112px); }
        .gx-actions { width: 100%; justify-content: flex-end; }
    }
    .gx-pages { padding: .25rem; }

    /* Versi lebih ringkas */
    .gx-row { gap: .75rem; padding: .5rem .75rem; border-radius: .8rem; }
    .gx-order { width: 24px; height: 24px; border-radius: 7px; font-size: .7rem; }
    .gx-stack { width: 64px; height: 48px; margin: 0 .35rem 0 .15rem; }
    .gx-stack__img { border-radius: 9px; border-width: 1.5px; }
    .gx-stack__img--2 { transform: rotate(6deg) translate(4px, -2px); }
    .gx-stack__img--3 { transform: rotate(-5deg) translate(-3px, 1px); }
    .gx-stack__empty { font-size: 15px; }
    .gx-stack__count { right: -5px; bottom: -5px; padding: .05rem .35rem; font-size: .58rem; border-width: 1.5px; }
    .gx-title { font-size: .84rem; }
    .gx-meta { margin-top: .12rem; gap: .2rem .75rem; font-size: .7rem; }
    .gx-meta i { font-size: 10px; }
    .gx-cap { margin-top: .12rem; font-size: .7rem; }
    .gx-cap.is-empty { display: none; }
    .gx-btn { width: 30px; height: 30px; border-radius: 8px; font-size: 12px; }
    @media (max-width: 640px) { .gx-main { flex-basis: calc(100% - 84px); } }

    /* Kosong */
    .gx-empty { display: flex; flex-direction: column; align-items: center; text-align: center; padding: 3.5rem 1.5rem; background: #fff; border: 1px dashed #d7e1ec; border-radius: 1.4rem; }
    .gx-empty__icon { width: 64px; height: 64px; border-radius: 1.1rem; background: #eef4fc; color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 1rem; }
    .gx-empty h3 { font-size: 1rem; font-weight: 600; color: #0f172a; }
    .gx-empty p { margin: .3rem 0 1.25rem; font-size: .84rem; color: #64748b; }
    .gx-empty a { display: inline-flex; align-items: center; gap: .45rem; height: 42px; padding: 0 1.15rem; border-radius: 12px; background: #0A6AC9; color: #fff; font-size: .85rem; font-weight: 600; }
</style>
@endpush

@section('content')
<div class="gx" x-data="{ deleteUrl: '' }" x-on:confirm-action.window="
    if($event.detail.id==='delete-confirm') { const f=document.createElement('form'); f.method='POST'; f.action=deleteUrl; const t=document.querySelector('meta[name=\'csrf-token\']').getAttribute('content'); f.innerHTML='<input type=\'hidden\' name=\'_token\' value=\''+t+'\'><input type=\'hidden\' name=\'_method\' value=\'DELETE\'>'; document.body.appendChild(f); f.submit(); }
">
    <x-admin.confirm-modal
        id="delete-confirm"
        title="Hapus Galeri"
        message="Apakah Anda yakin ingin menghapus galeri ini? Data yang sudah dihapus tidak dapat dikembalikan."
        confirmText="Ya, Hapus"
        variant="danger"
    />

    {{-- Header + ringkasan --}}
    <section class="gx-hero">
        <div class="gx-hero__top">
            <div class="gx-hero__title">
                <span class="gx-hero__icon"><i class="fi fi-rs-images"></i></span>
                <div>
                    <h1>Galeri Foto</h1>
                    <p class="gx-hero__sub">Kelola album dokumentasi kegiatan yang tampil di halaman Galeri website</p>
                </div>
            </div>
            <a href="{{ route('admin.galeri.create') }}" class="gx-add"><i class="fi fi-rs-plus-small"></i> Tambah Galeri</a>
        </div>
        <div class="gx-sum">
            <div class="gx-sum__item">
                <span class="gx-sum__icon"><i class="fi fi-rs-folder-open"></i></span>
                <div><p class="gx-sum__val">{{ $totalAlbum }}</p><p class="gx-sum__lbl">Total Album</p></div>
            </div>
            <div class="gx-sum__item">
                <span class="gx-sum__icon" style="color:#93c5fd"><i class="fi fi-rs-picture"></i></span>
                <div><p class="gx-sum__val">{{ $totalFoto }}</p><p class="gx-sum__lbl">Total Foto</p></div>
            </div>
            <div class="gx-sum__item">
                <span class="gx-sum__icon" style="color:#fcd34d"><i class="fi fi-rs-clock"></i></span>
                <div class="min-w-0"><p class="gx-sum__val is-sm">{{ $terbaru ? \Carbon\Carbon::parse($terbaru)->diffForHumans() : '-' }}</p><p class="gx-sum__lbl">Terakhir Diperbarui</p></div>
            </div>
        </div>
    </section>

    {{-- Pencarian --}}
    <form method="GET" action="{{ url()->current() }}" class="gx-bar">
        <div class="gx-search">
            <i class="fi fi-rs-search"></i>
            <input type="text" name="search" placeholder="Cari judul galeri..." value="{{ request('search') }}">
            <button type="submit">Cari</button>
        </div>
        @if(request('search'))
            <a href="{{ url()->current() }}" class="gx-reset"><i class="fi fi-rs-cross-small"></i> Reset</a>
        @endif
    </form>

    @if($galleries->count())
        <div class="gx-list">
            @foreach($galleries as $gallery)
                @php $foto = $fotoDari($gallery->image); @endphp
                <article class="gx-row">
                    <span class="gx-order" title="Urutan tampil">{{ ($gallery->sort_order ?? 0) + 1 }}</span>
                    <div class="gx-stack">
                        @if(isset($foto[2]))<span class="gx-stack__img gx-stack__img--3"><img src="{{ \App\Helpers\ThumbHelper::url($foto[2]) }}" alt="" loading="lazy" onerror="this.remove()"></span>@endif
                        @if(isset($foto[1]))<span class="gx-stack__img gx-stack__img--2"><img src="{{ \App\Helpers\ThumbHelper::url($foto[1]) }}" alt="" loading="lazy" onerror="this.remove()"></span>@endif
                        <span class="gx-stack__img gx-stack__img--1">
                            <span class="gx-stack__empty"><i class="fi fi-rs-picture"></i></span>
                            @if(isset($foto[0]))<img src="{{ \App\Helpers\ThumbHelper::url($foto[0]) }}" alt="{{ $gallery->title }}" loading="lazy" style="position:relative" onerror="this.remove()">@endif
                        </span>
                        <span class="gx-stack__count"><i class="fi fi-rs-picture"></i> {{ count($foto) }}</span>
                    </div>
                    <div class="gx-main">
                        <p class="gx-title">{{ $gallery->title ?: 'Tanpa judul' }}</p>
                        <div class="gx-meta">
                            <span><i class="fi fi-rs-images"></i> {{ count($foto) }} foto</span>
                            <span><i class="fi fi-rs-clock"></i> Diperbarui {{ $gallery->updated_at?->diffForHumans() ?? '-' }}</span>
                        </div>
                        <p class="gx-cap {{ $gallery->caption ? '' : 'is-empty' }}">{{ $gallery->caption ?: 'Tanpa keterangan' }}</p>
                    </div>
                    <div class="gx-actions">
                        <a href="{{ route('admin.galeri.edit', $gallery) }}" class="gx-btn gx-btn--edit" title="Edit" aria-label="Edit {{ $gallery->title }}"><i class="fi fi-rs-pencil"></i></a>
                        @can('delete gallery')
                            <button type="button" class="gx-btn gx-btn--del" title="Hapus" aria-label="Hapus {{ $gallery->title }}"
                                    x-on:click="deleteUrl = @js(route('admin.galeri.destroy', $gallery)); $dispatch('open-confirm-modal', { id: 'delete-confirm' })">
                                <i class="fi fi-rs-trash"></i>
                            </button>
                        @endcan
                    </div>
                </article>
            @endforeach
        </div>

        @if($galleries->hasPages())
            <div class="gx-pages">{{ $galleries->links() }}</div>
        @endif
    @else
        <div class="gx-empty">
            <span class="gx-empty__icon"><i class="fi {{ request('search') ? 'fi-rs-search' : 'fi-rs-images' }}"></i></span>
            <h3>{{ request('search') ? 'Galeri tidak ditemukan' : 'Belum ada data galeri' }}</h3>
            <p>{{ request('search') ? 'Coba gunakan kata kunci lain.' : 'Tambahkan album dokumentasi pertama.' }}</p>
            <a href="{{ request('search') ? url()->current() : route('admin.galeri.create') }}">
                @unless(request('search'))<i class="fi fi-rs-plus-small"></i>@endunless
                {{ request('search') ? 'Tampilkan semua galeri' : 'Tambah Galeri' }}
            </a>
        </div>
    @endif
</div>
@endsection
