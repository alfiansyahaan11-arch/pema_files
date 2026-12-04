@extends('admin.layouts.master')

@section('title', 'Produk Vendor')
@section('page_title', 'Produk Vendor')

@php
    $totalProduk = \App\Models\Product::count();
    $totalVendor = \App\Models\Product::whereNotNull('vendor')->where('vendor', '!=', '')->distinct()->count('vendor');
    $totalKategori = \App\Models\Product::whereNotNull('kategori')->where('kategori', '!=', '')->distinct()->count('kategori');
@endphp

@push('styles')
<style>
    .px i.fi { display: inline-flex; line-height: 1; }
    .px { display: flex; flex-direction: column; gap: 1.25rem; }

    /* Header */
    .px-hero { position: relative; overflow: hidden; isolation: isolate; padding: 1.6rem 1.75rem; border-radius: 1.4rem; background: linear-gradient(135deg, #053468 0%, #042c57 55%, #031f40 100%); color: #fff; box-shadow: 0 20px 40px -26px rgba(4,44,87,.7); }
    .px-hero::before { content: ''; position: absolute; z-index: -1; right: -60px; top: 50%; width: 300px; aspect-ratio: 1; transform: translateY(-50%); background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .1; }
    .px-hero__top { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; }
    .px-hero__title { display: flex; align-items: center; gap: 1rem; }
    .px-hero__icon { width: 50px; height: 50px; flex-shrink: 0; border-radius: 15px; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.16); color: #e8bf4a; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .px-hero h1 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 700; }
    .px-hero__sub { margin-top: .15rem; font-size: .85rem; color: rgba(255,255,255,.7); }
    .px-add { display: inline-flex; align-items: center; gap: .5rem; height: 44px; padding: 0 1.2rem; border-radius: 12px; background: linear-gradient(135deg, #d4a73a, #e8bf4a); color: #042c57; font-size: .86rem; font-weight: 600; box-shadow: 0 12px 24px -12px rgba(232,191,74,.75); transition: filter .2s; }
    .px-add:hover { filter: brightness(1.06); }
    .px-sum { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .75rem; margin-top: 1.4rem; }
    .px-sum__item { display: flex; align-items: center; gap: .75rem; padding: .85rem 1rem; border-radius: 1rem; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12); }
    .px-sum__icon { width: 38px; height: 38px; flex-shrink: 0; border-radius: 11px; background: rgba(255,255,255,.12); display: flex; align-items: center; justify-content: center; font-size: 15px; }
    .px-sum__val { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 700; line-height: 1; }
    .px-sum__lbl { margin-top: .25rem; font-size: .74rem; color: rgba(255,255,255,.65); }
    @media (max-width: 640px) { .px-sum { grid-template-columns: 1fr; } .px-add { width: 100%; justify-content: center; } }

    /* Toolbar */
    .px-bar { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem; }
    .px-search { flex: 1; min-width: 220px; display: flex; align-items: center; gap: .5rem; padding: .35rem .35rem .35rem 1rem; background: #fff; border: 1px solid #e8edf3; border-radius: 14px; transition: border-color .2s, box-shadow .2s; }
    .px-search:focus-within { border-color: #0A6AC9; box-shadow: 0 0 0 4px rgba(10,106,201,.1); }
    .px-search > i { color: #94a3b8; font-size: 14px; }
    .px-search input { flex: 1; min-width: 0; height: 36px; border: 0; outline: none; background: transparent; font-size: .88rem; color: #0f172a; }
    .px-search input:focus { box-shadow: none; }
    .px-search button { height: 36px; padding: 0 1rem; border-radius: 10px; background: #0A6AC9; color: #fff; font-size: .82rem; font-weight: 600; transition: background-color .2s; }
    .px-search button:hover { background: #0857a6; }
    .px-reset { display: inline-flex; align-items: center; gap: .35rem; font-size: .8rem; font-weight: 600; color: #dc2626; }

    /* Daftar (ringkas) */
    .px-list { display: flex; flex-direction: column; background: #fff; border: 1px solid #eef0f3; border-radius: 1.3rem; padding: .4rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .px-row { display: flex; align-items: center; gap: .8rem; padding: .55rem .8rem; border-radius: .85rem; transition: background-color .2s; }
    .px-row + .px-row { border-top: 1px dashed #eef0f3; }
    .px-row:hover { background: #f8fafc; }
    .px-order { width: 24px; height: 24px; flex-shrink: 0; border-radius: 7px; background: #f1f5f9; color: #64748b; display: flex; align-items: center; justify-content: center; font-size: .7rem; font-weight: 700; }
    .px-img { position: relative; isolation: isolate; width: 48px; height: 48px; flex-shrink: 0; border-radius: 10px; overflow: hidden; background: #f1f5f9; border: 1px solid #e8edf3; display: flex; align-items: center; justify-content: center; color: #b6c4d6; font-size: 16px; }
    .px-img img { width: 100%; height: 100%; object-fit: cover; transition: transform .35s; }
    .px-row:hover .px-img img { transform: scale(1.08); }
    .px-main { flex: 1; min-width: 0; }
    .px-name { font-size: .86rem; font-weight: 600; color: #0f172a; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .px-meta { display: flex; flex-wrap: wrap; align-items: center; gap: .25rem .8rem; margin-top: .15rem; font-size: .72rem; color: #64748b; }
    .px-meta > span { display: inline-flex; align-items: center; gap: .3rem; min-width: 0; }
    .px-meta i { font-size: 10px; color: #94a3b8; }
    .px-cat { padding: .08rem .5rem; border-radius: 6px; background: #fdf6e7; color: #a16207; font-weight: 600; }
    .px-price { flex-shrink: 0; padding: .3rem .7rem; border-radius: 9px; background: #eef4fc; color: #0A6AC9; font-size: .76rem; font-weight: 700; white-space: nowrap; max-width: 180px; overflow: hidden; text-overflow: ellipsis; }
    .px-price.is-empty { background: #f8fafc; color: #cbd5e1; font-weight: 500; font-style: italic; }
    .px-actions { display: flex; gap: .3rem; flex-shrink: 0; }
    .px-btn { width: 30px; height: 30px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; transition: background-color .2s, color .2s; }
    .px-btn--edit { background: #eef4fc; color: #0A6AC9; }
    .px-btn--edit:hover { background: #0A6AC9; color: #fff; }
    .px-btn--del { background: #fef2f2; color: #dc2626; }
    .px-btn--del:hover { background: #dc2626; color: #fff; }
    @media (max-width: 640px) {
        .px-row { flex-wrap: wrap; }
        .px-order { display: none; }
        .px-main { flex-basis: calc(100% - 64px); }
        .px-price { margin-left: 60px; }
        .px-actions { margin-left: auto; }
    }
    .px-pages { padding: .25rem; }

    /* Kosong */
    .px-empty { display: flex; flex-direction: column; align-items: center; text-align: center; padding: 3.5rem 1.5rem; background: #fff; border: 1px dashed #d7e1ec; border-radius: 1.4rem; }
    .px-empty__icon { width: 64px; height: 64px; border-radius: 1.1rem; background: #eef4fc; color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 1rem; }
    .px-empty h3 { font-size: 1rem; font-weight: 600; color: #0f172a; }
    .px-empty p { margin: .3rem 0 1.25rem; font-size: .84rem; color: #64748b; }
    .px-empty a { display: inline-flex; align-items: center; gap: .45rem; height: 42px; padding: 0 1.15rem; border-radius: 12px; background: #0A6AC9; color: #fff; font-size: .85rem; font-weight: 600; }
</style>
@endpush

@section('content')
<div class="px" x-data="{ deleteUrl: '' }" x-on:confirm-action.window="
    if($event.detail.id==='delete-confirm') { const f=document.createElement('form'); f.method='POST'; f.action=deleteUrl; const t=document.querySelector('meta[name=\'csrf-token\']').getAttribute('content'); f.innerHTML='<input type=\'hidden\' name=\'_token\' value=\''+t+'\'><input type=\'hidden\' name=\'_method\' value=\'DELETE\'>'; document.body.appendChild(f); f.submit(); }
">
    <x-admin.confirm-modal
        id="delete-confirm"
        title="Hapus Produk"
        message="Apakah Anda yakin ingin menghapus produk ini? Data yang sudah dihapus tidak dapat dikembalikan."
        confirmText="Ya, Hapus"
        variant="danger"
    />

    {{-- Header + ringkasan --}}
    <section class="px-hero">
        <div class="px-hero__top">
            <div class="px-hero__title">
                <span class="px-hero__icon"><i class="fi fi-rs-shopping-bag"></i></span>
                <div>
                    <h1>Produk Vendor</h1>
                    <p class="px-hero__sub">Produk unggulan vendor tampil di halaman Vendor website.</p>
                </div>
            </div>
            <a href="{{ route('admin.produk.create') }}" class="px-add"><i class="fi fi-rs-plus-small"></i> Tambah Produk</a>
        </div>
        <div class="px-sum">
            <div class="px-sum__item">
                <span class="px-sum__icon"><i class="fi fi-rs-shopping-bag"></i></span>
                <div><p class="px-sum__val">{{ $totalProduk }}</p><p class="px-sum__lbl">Total Produk</p></div>
            </div>
            <div class="px-sum__item">
                <span class="px-sum__icon" style="color:#93c5fd"><i class="fi fi-rs-building"></i></span>
                <div><p class="px-sum__val">{{ $totalVendor }}</p><p class="px-sum__lbl">Vendor</p></div>
            </div>
            <div class="px-sum__item">
                <span class="px-sum__icon" style="color:#fcd34d"><i class="fi fi-rs-apps"></i></span>
                <div><p class="px-sum__val">{{ $totalKategori }}</p><p class="px-sum__lbl">Kategori</p></div>
            </div>
        </div>
    </section>

    {{-- Pencarian --}}
    <form method="GET" action="{{ url()->current() }}" class="px-bar">
        <div class="px-search">
            <i class="fi fi-rs-search"></i>
            <input type="text" name="search" placeholder="Cari nama produk..." value="{{ request('search') }}">
            <button type="submit">Cari</button>
        </div>
        @if(request('search'))
            <a href="{{ url()->current() }}" class="px-reset"><i class="fi fi-rs-cross-small"></i> Reset</a>
        @endif
    </form>

    @if($products->count())
        <div class="px-list">
            @foreach($products as $product)
                <article class="px-row">
                    <span class="px-order" title="Urutan tampil">{{ $product->sort_order ?? '-' }}</span>
                    <div class="px-img">
                        @if($product->gambar)
                            <img src="{{ Storage::url($product->gambar) }}" alt="{{ $product->nama }}" loading="lazy" onerror="this.remove()">
                        @endif
                        <i class="fi fi-rs-picture" @if($product->gambar) style="position:absolute;z-index:-1" @endif></i>
                    </div>
                    <div class="px-main">
                        <p class="px-name">{{ $product->nama }}</p>
                        <div class="px-meta">
                            <span><i class="fi fi-rs-building"></i> {{ $product->vendor ?: 'Vendor belum diisi' }}</span>
                            @if($product->kategori)<span class="px-cat">{{ $product->kategori }}</span>@endif
                        </div>
                    </div>
                    <span class="px-price {{ $product->harga ? '' : 'is-empty' }}" title="{{ $product->harga }}">{{ $product->harga ?: 'Tanpa harga' }}</span>
                    <div class="px-actions">
                        <a href="{{ route('admin.produk.edit', $product) }}" class="px-btn px-btn--edit" title="Edit" aria-label="Edit {{ $product->nama }}"><i class="fi fi-rs-pencil"></i></a>
                        @can('delete product')
                            <button type="button" class="px-btn px-btn--del" title="Hapus" aria-label="Hapus {{ $product->nama }}"
                                    x-on:click="deleteUrl = @js(route('admin.produk.destroy', $product)); $dispatch('open-confirm-modal', { id: 'delete-confirm' })">
                                <i class="fi fi-rs-trash"></i>
                            </button>
                        @endcan
                    </div>
                </article>
            @endforeach
        </div>

        @if($products->hasPages())
            <div class="px-pages">{{ $products->links() }}</div>
        @endif
    @else
        <div class="px-empty">
            <span class="px-empty__icon"><i class="fi {{ request('search') ? 'fi-rs-search' : 'fi-rs-shopping-bag' }}"></i></span>
            <h3>{{ request('search') ? 'Produk tidak ditemukan' : 'Belum ada produk vendor' }}</h3>
            <p>{{ request('search') ? 'Coba gunakan kata kunci lain.' : 'Tambahkan produk unggulan vendor pertama.' }}</p>
            <a href="{{ request('search') ? url()->current() : route('admin.produk.create') }}">
                @unless(request('search'))<i class="fi fi-rs-plus-small"></i>@endunless
                {{ request('search') ? 'Tampilkan semua produk' : 'Tambah Produk' }}
            </a>
        </div>
    @endif
</div>
@endsection
