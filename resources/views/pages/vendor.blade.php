@extends('layouts.app')

@section('title', 'Produk Vendor - PT PEMA')
@section('meta_description', 'Jelajahi produk unggulan dari mitra vendor PT Pembangunan Aceh (PEMA).')

@section('content')
<!-- Page Header -->
<section class="relative pt-20 pb-16 lg:pb-20 bg-pema-800 overflow-hidden">
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-0 -right-20 w-80 h-80 bg-gold-500/30 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 -left-20 w-80 h-80 bg-pema-400/20 rounded-full blur-3xl"></div>
    </div>
    <div class="absolute inset-0 opacity-[0.03]"
         style="background-image: linear-gradient(rgba(255,255,255,.1) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.1) 1px, transparent 1px); background-size: 60px 60px;">
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12">
        <div class="max-w-3xl">
            <div class="animate-fade-in-up">
                <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-white/10 backdrop-blur-sm rounded-full text-gold-400 text-sm font-medium">
                    Vendor
                </span>
            </div>
            <h1 class="animate-fade-in-up delay-100 text-3xl sm:text-4xl lg:text-5xl font-heading font-bold text-white mt-4 mb-4">
                Produk <span class="gradient-gold">Vendor</span>
            </h1>
            <p class="animate-fade-in-up delay-200 text-gray-300 text-lg max-w-2xl">
                Produk unggulan dari mitra vendor yang bekerja sama dengan PT Pembangunan Aceh (PEMA).
            </p>
        </div>
    </div>
</section>

<!-- Produk Vendor -->
<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-10 lg:mb-14">
            <span class="text-gold-500 font-semibold text-sm uppercase tracking-widest">Katalog</span>
            <h2 class="vd-heading font-heading font-bold text-gray-900 mt-3 mb-4">
                Produk Unggulan <span class="text-pema-500">Vendor PEMA</span>
            </h2>
            <div class="w-16 h-1 bg-gold-500 rounded-full mx-auto"></div>
            <p class="vd-lead text-gray-600 mt-5">
                Beragam produk berkualitas dari vendor dan UMKM yang bermitra dengan PT Pembangunan Aceh (PEMA).
            </p>
        </div>

        {{-- Ajakan daftar vendor (di atas kartu produk) --}}
        <div class="vd-cta">
            <div class="vd-cta__text">
                <span class="vd-cta__icon"><i class="fi fi-rs-shop"></i></span>
                <div>
                    <h3 class="font-heading">Ingin menjadi vendor PT Pembangunan Aceh?</h3>
                    <p>Silakan daftar melalui portal registrasi vendor PEMA dengan klik tombol berikut.</p>
                </div>
            </div>
            <a href="https://ivds.pema.co.id/" target="_blank" rel="noopener noreferrer" class="vd-cta__btn">Registrasi Vendor <i class="fi fi-rs-arrow-right"></i></a>
        </div>

        @if($products && $products->count() > 0)
            @php
                $jumlahVendor = $products->pluck('vendor')->filter()->unique()->count();
                $jumlahKategori = $products->pluck('kategori')->filter()->unique()->count();
            @endphp

            {{-- Ringkasan --}}
            <div class="vd-strip">
                <div class="vd-strip__item">
                    <span class="vd-strip__icon"><i class="fi fi-rs-shopping-bag"></i></span>
                    <div><b>{{ $products->count() }}</b><span>Produk unggulan</span></div>
                </div>
                <span class="vd-strip__sep"></span>
                <div class="vd-strip__item">
                    <span class="vd-strip__icon" style="background:#fdf6e7;color:#b7862e"><i class="fi fi-rs-shop"></i></span>
                    <div><b>{{ $jumlahVendor }}</b><span>Vendor mitra</span></div>
                </div>
                <span class="vd-strip__sep"></span>
                <div class="vd-strip__item">
                    <span class="vd-strip__icon" style="background:#ecfdf5;color:#16a34a"><i class="fi fi-rs-tags"></i></span>
                    <div><b>{{ $jumlahKategori }}</b><span>Kategori produk</span></div>
                </div>
            </div>

            {{-- Kartu produk --}}
            <div class="vd-grid">
                @foreach($products as $produk)
                    <article class="vd-card">
                        <div class="vd-top">
                            <div class="vd-plate">
                                @if($produk->gambar)
                                    <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}" loading="lazy"
                                         onerror="this.replaceWith(Object.assign(document.createElement('span'), { className: 'vd-plate__empty', innerHTML: '<i class=&quot;fi fi-rs-picture&quot;></i>' }))">
                                @else
                                    <span class="vd-plate__empty"><i class="fi fi-rs-picture"></i></span>
                                @endif
                            </div>
                        </div>
                        <div class="vd-body">
                            <h3 class="font-heading vd-name">{{ $produk->nama }}</h3>
                            @if($produk->vendor)
                                <p class="vd-vendor"><i class="fi fi-rs-shop"></i> {{ $produk->vendor }}</p>
                            @endif
                            <div class="vd-foot">
                                @if($produk->kategori)
                                    <span class="vd-badge"><i class="fi fi-rs-tag"></i> {{ $produk->kategori }}</span>
                                @endif
                                @if($produk->harga)
                                    <span class="vd-price">{{ $produk->harga }}</span>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="text-center py-16 max-w-lg mx-auto">
                <div class="w-20 h-20 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <i class="fi fi-rs-shopping-bag text-gray-300 text-3xl"></i>
                </div>
                <h3 class="font-heading font-semibold text-xl text-gray-900 mb-2">Belum Ada Produk</h3>
                <p class="text-gray-500">Produk unggulan vendor belum tersedia</p>
            </div>
        @endif
    </div>
</section>

@push('styles')
<style>
    .vd-heading { font-size: clamp(1.6rem, 3vw, 2.25rem); line-height: 1.25; }
    .vd-lead { font-size: 1rem; line-height: 1.7; }

    .vd-strip { display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 1rem 2rem; padding: 1rem 1.5rem; margin: 0 auto 2.5rem; max-width: 56rem; background: #f8fafc; border: 1px solid #eef0f3; border-radius: 1.25rem; }
    .vd-strip__item { display: flex; align-items: center; gap: .7rem; }
    .vd-strip__item b { display: block; font-size: 1rem; color: #0f172a; line-height: 1.2; }
    .vd-strip__item span:not(.vd-strip__icon) { font-size: .78rem; color: #64748b; }
    .vd-strip__icon { width: 40px; height: 40px; border-radius: 12px; background: #eef4fc; color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-size: 17px; flex-shrink: 0; }
    .vd-strip__icon i { display: flex; }
    .vd-strip__sep { width: 1px; height: 32px; background: #e2e8f0; }
    @media (max-width: 640px) { .vd-strip__sep { display: none; } }

    .vd-grid { display: grid; gap: 1.5rem; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); }
    .vd-card { position: relative; display: flex; flex-direction: column; background: #fff; border: 1px solid #eef0f3; border-radius: 1.4rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); transition: transform .3s, box-shadow .3s, border-color .3s; }
    .vd-card:hover { transform: translateY(-6px); box-shadow: 0 28px 48px -26px rgba(10,106,201,.55); border-color: #d3e3f6; }

    /* Bagian atas berwarna (sama seperti kartu mitra) */
    .vd-top { position: relative; height: 128px; border-radius: calc(1.4rem - 1px) calc(1.4rem - 1px) 0 0; background: radial-gradient(circle at calc(100% - 35px) 35px, rgba(255,255,255,.08) 0 75px, transparent 76px), linear-gradient(135deg, #042c57 0%, #0A6AC9 100%); }
    .vd-top::before { content: ''; position: absolute; left: 0; right: 0; bottom: 0; height: 4px; background: linear-gradient(90deg, #d4a73a, #e8bf4a); z-index: 1; }
    .vd-top::after { display: none; }
    .vd-card:hover .vd-top::after { transform: scale(1.25); }

    /* Pelat foto produk yang menjorok ke bawah */
    .vd-plate { position: absolute; left: 50%; bottom: -60px; z-index: 2; transform: translateX(-50%); width: 170px; height: 124px; border-radius: 1.1rem; background: #fff; overflow: hidden; display: flex; align-items: center; justify-content: center; box-shadow: 0 14px 30px -14px rgba(15,23,42,.35), 0 0 0 5px rgba(255,255,255,.65); transition: transform .3s, box-shadow .3s; }
    .vd-card:hover .vd-plate { transform: translateX(-50%) translateY(-4px); box-shadow: 0 20px 36px -16px rgba(15,23,42,.4), 0 0 0 5px rgba(255,255,255,.8); }
    .vd-plate img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s; }
    .vd-card:hover .vd-plate img { transform: scale(1.06); }
    .vd-plate__empty { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: #f1f5f9; color: #cbd5e1; font-size: 2rem; }
    .vd-plate__empty i { display: flex; }

    .vd-body { padding: 4.6rem 1.35rem 1.35rem; display: flex; flex-direction: column; flex: 1; text-align: center; }
    .vd-name { font-size: 1.02rem; font-weight: 700; color: #0f172a; line-height: 1.35; transition: color .2s; }
    .vd-card:hover .vd-name { color: #0A6AC9; }
    .vd-vendor { display: inline-flex; align-items: center; justify-content: center; gap: .35rem; font-size: .84rem; color: #64748b; margin-top: .4rem; }
    .vd-vendor i { display: flex; font-size: 12px; color: #94a3b8; }
    .vd-foot { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: .5rem; margin-top: auto; padding-top: 1.1rem; }
    .vd-badge { display: inline-flex; align-items: center; gap: .3rem; padding: .3rem .7rem; border-radius: 9999px; background: #eef4fc; color: #0A6AC9; font-size: .72rem; font-weight: 700; }
    .vd-badge i { display: flex; font-size: 10px; }
    .vd-price { display: inline-flex; align-items: center; padding: .3rem .75rem; border-radius: 9999px; background: #fdf6e7; color: #b7862e; font-size: .78rem; font-weight: 700; }

    .vd-cta { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1.25rem; margin-bottom: 2rem; padding: 1.5rem 1.75rem; border-radius: 1.25rem; color: #fff; background: linear-gradient(135deg, #042c57 0%, #0A6AC9 100%); position: relative; overflow: hidden; }
    .vd-cta::after { content: ''; position: absolute; right: -60px; top: -60px; width: 220px; height: 220px; border-radius: 9999px; background: rgba(255,255,255,.07); }
    .vd-cta__text { position: relative; z-index: 1; display: flex; align-items: center; gap: 1rem; }
    .vd-cta__icon { width: 48px; height: 48px; border-radius: 14px; background: rgba(255,255,255,.15); color: #e8bf4a; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
    .vd-cta__icon i { display: flex; }
    .vd-cta h3 { font-size: 1.1rem; font-weight: 700; }
    .vd-cta p { font-size: .875rem; color: rgba(255,255,255,.8); margin-top: .2rem; }
    .vd-cta__btn { position: relative; z-index: 1; display: inline-flex; align-items: center; gap: .5rem; padding: .75rem 1.25rem; border-radius: 12px; background: #e8bf4a; color: #042c57; font-size: .875rem; font-weight: 700; transition: background-color .15s; }
    .vd-cta__btn i { display: flex; transition: transform .25s cubic-bezier(.25,1,.5,1); }
    .vd-cta__btn:hover { background: #f0cd63; }
    .vd-cta__btn:hover i { transform: translateX(4px); }
</style>
@endpush
@endsection
