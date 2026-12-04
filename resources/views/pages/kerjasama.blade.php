@extends('layouts.app')

@section('title', 'Kerjasama - PT PEMA')
@section('meta_description', 'Informasi kerjasama dan kemitraan PT Pembangunan Aceh (PEMA) — Bersama membangun Aceh melalui sinergi dan kolaborasi strategis.')

@section('content')
<!-- Page Header -->
<section class="relative pt-20 pb-16 lg:pb-20 bg-pema-800 overflow-hidden">
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-0 -left-20 w-80 h-80 bg-gold-500/30 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-pema-400/20 rounded-full blur-3xl"></div>
    </div>
    <div class="absolute inset-0 opacity-[0.03]"
         style="background-image: linear-gradient(rgba(255,255,255,.1) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.1) 1px, transparent 1px); background-size: 60px 60px;">
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12">
        <div class="max-w-3xl">
            <div class="animate-fade-in-up">
                <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-white/10 backdrop-blur-sm rounded-full text-gold-400 text-sm font-medium">
                    Kemitraan
                </span>
            </div>
            <h1 class="animate-fade-in-up delay-100 text-3xl sm:text-4xl lg:text-5xl font-heading font-bold text-white mt-4 mb-4">
                <span class="gradient-gold">Kerjasama</span> & Mitra
            </h1>
            <p class="animate-fade-in-up delay-200 text-gray-300 text-lg max-w-2xl">
                Sinergi dan kolaborasi strategis dengan berbagai mitra terpercaya untuk mendorong pembangunan dan perekonomian Aceh.
            </p>
        </div>
    </div>
</section>

<!-- Partners Section -->
<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-10 lg:mb-14">
            <span class="text-gold-500 font-semibold text-sm uppercase tracking-widest">Mitra Strategis</span>
            <h2 class="ks-heading font-heading font-bold text-gray-900 mt-3 mb-4">
                Mitra Kerja Sama <span class="text-pema-500">PEMA</span>
            </h2>
            <div class="w-16 h-1 bg-gold-500 rounded-full mx-auto"></div>
            <p class="ks-lead text-gray-600 mt-5">
                PEMA menjalin kemitraan dengan berbagai perusahaan dan institusi terkemuka untuk mewujudkan visi pembangunan Aceh yang berkelanjutan.
            </p>
        </div>

        @if($partners && $partners->count() > 0)
            {{-- Ringkasan --}}
            <div class="ks-strip">
                <div class="ks-strip__item">
                    <span class="ks-strip__icon"><i class="fi fi-rs-handshake"></i></span>
                    <div><b>{{ $partners->count() }}</b><span>Mitra kerja sama</span></div>
                </div>
                <span class="ks-strip__sep"></span>
                <div class="ks-strip__item">
                    <span class="ks-strip__icon" style="background:#fdf6e7;color:#b7862e"><i class="fi fi-rs-chart-network"></i></span>
                    <div><b>Sinergi</b><span>Lintas sektor & institusi</span></div>
                </div>
                <span class="ks-strip__sep"></span>
                <div class="ks-strip__item">
                    <span class="ks-strip__icon" style="background:#ecfdf5;color:#16a34a"><i class="fi fi-rs-leaf"></i></span>
                    <div><b>Berkelanjutan</b><span>Untuk pembangunan Aceh</span></div>
                </div>
            </div>
            {{-- Kartu mitra --}}
            @php
                // Warna aksen kartu (nama saat hover, label, tombol situs): biru PEMA untuk semua kartu
                $warna = [
                    ['#0A6AC9', '#0b8bd9', '#eef4fc'],
                ];
            @endphp
            <div class="ks-grid">
                @foreach($partners as $partner)
                    @php
                        $domain = $partner->website ? preg_replace('#^www\.#', '', parse_url($partner->website, PHP_URL_HOST) ?: $partner->website) : null;
                    @endphp
                    <article class="ks-card" style="--ks-c1: {{ $warna[$loop->index % count($warna)][0] }}; --ks-c2: {{ $warna[$loop->index % count($warna)][1] }}; --ks-soft: {{ $warna[$loop->index % count($warna)][2] }}">
                        <div class="ks-top">
                            <div class="ks-plate">
                                @if($partner->logo)
                                    <img src="{{ asset('storage/' . $partner->logo) }}" alt="Logo {{ $partner->name }}" loading="lazy"
                                         onerror="this.replaceWith(Object.assign(document.createElement('span'), { className: 'ks-logo__text', textContent: @js($partner->name) }))">
                                @else
                                    <span class="ks-logo__text">{{ $partner->name }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="ks-body">
                            <h3 class="font-heading ks-name">{{ $partner->name }}</h3>
                            <p class="ks-caption">{{ $partner->caption ?: 'Mitra kerja sama PT Pembangunan Aceh (PEMA).' }}</p>
                            <div class="ks-foot">
                                <span class="ks-badge"><i class="fi fi-rs-handshake"></i> Mitra PEMA</span>
                                @if($partner->website)
                                    <a href="{{ $partner->website }}" target="_blank" rel="noopener noreferrer" class="ks-link" title="Kunjungi {{ $partner->website }}">
                                        <i class="fi fi-rs-globe"></i> {{ $domain }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Ajakan bermitra --}}
            <div class="ks-cta">
                <div class="ks-cta__text">
                    <span class="ks-cta__icon"><i class="fi fi-rs-handshake"></i></span>
                    <div>
                        <h3 class="font-heading">Tertarik menjalin kerja sama dengan PEMA?</h3>
                        <p>Mari bersinergi membangun Aceh. Hubungi kami untuk mendiskusikan peluang kemitraan.</p>
                    </div>
                </div>
                <a href="{{ route('kontak') }}" class="ks-cta__btn">Hubungi Kami <i class="fi fi-rs-arrow-right"></i></a>
            </div>
        @else
            <div class="text-center py-16 max-w-lg mx-auto">
                <div class="w-20 h-20 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <i class="fi fi-rs-handshake text-gray-300 text-3xl"></i>
                </div>
                <h3 class="font-heading font-semibold text-xl text-gray-900 mb-2">Belum Ada Data Mitra</h3>
                <p class="text-gray-500">Informasi mitra kerja sama belum tersedia</p>
            </div>
        @endif
    </div>
</section>

@push('styles')
<style>
    .ks-heading { font-size: clamp(1.6rem, 3vw, 2.25rem); line-height: 1.25; }
    .ks-lead { font-size: 1rem; line-height: 1.7; }

    .ks-strip { display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 1rem 2rem; padding: 1rem 1.5rem; margin: 0 auto 2.5rem; max-width: 56rem; background: #f8fafc; border: 1px solid #eef0f3; border-radius: 1.25rem; }
    .ks-strip__item { display: flex; align-items: center; gap: .7rem; }
    .ks-strip__item b { display: block; font-size: 1rem; color: #0f172a; line-height: 1.2; }
    .ks-strip__item span:not(.ks-strip__icon) { font-size: .78rem; color: #64748b; }
    .ks-strip__icon { width: 40px; height: 40px; border-radius: 12px; background: #eef4fc; color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-size: 17px; flex-shrink: 0; }
    .ks-strip__icon i { display: flex; }
    .ks-strip__sep { width: 1px; height: 32px; background: #e2e8f0; }
    @media (max-width: 640px) { .ks-strip__sep { display: none; } }
    .ks-grid { display: grid; gap: 1.5rem; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); }
    .ks-card { position: relative; display: flex; flex-direction: column; background: #fff; border: 1px solid #eef0f3; border-radius: 1.4rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); transition: transform .3s, box-shadow .3s, border-color .3s; }
    .ks-card:hover { transform: translateY(-6px); box-shadow: 0 28px 48px -26px color-mix(in srgb, var(--ks-c1) 55%, transparent); border-color: color-mix(in srgb, var(--ks-c1) 25%, #eef0f3); }

    /* Bagian atas berwarna + pola titik */
    .ks-top { position: relative; height: 128px; border-radius: calc(1.4rem - 1px) calc(1.4rem - 1px) 0 0; background: radial-gradient(circle at calc(100% - 35px) 35px, rgba(255,255,255,.08) 0 75px, transparent 76px), linear-gradient(135deg, #042c57 0%, #0A6AC9 100%); }
    .ks-top::before { content: ''; position: absolute; left: 0; right: 0; bottom: 0; height: 4px; background: linear-gradient(90deg, #d4a73a, #e8bf4a); z-index: 1; }
    .ks-top::after { display: none; }
    .ks-card:hover .ks-top::after { transform: scale(1.25); }

    /* Pelat logo putih yang menjorok ke bawah */
    .ks-plate { position: absolute; left: 50%; bottom: -54px; z-index: 2; transform: translateX(-50%); width: 150px; height: 112px; padding: .9rem; border-radius: 1.1rem; background: #fff; display: flex; align-items: center; justify-content: center; box-shadow: 0 14px 30px -14px rgba(15,23,42,.35), 0 0 0 5px rgba(255,255,255,.65); transition: transform .3s, box-shadow .3s; }
    .ks-card:hover .ks-plate { transform: translateX(-50%) translateY(-4px); box-shadow: 0 20px 36px -16px rgba(15,23,42,.4), 0 0 0 5px rgba(255,255,255,.8); }
    .ks-plate img { max-width: 100%; max-height: 100%; object-fit: contain; }
    .ks-logo__text { font-weight: 700; color: var(--ks-c1); text-align: center; font-size: .85rem; line-height: 1.3; }

    .ks-body { padding: 4.4rem 1.35rem 1.35rem; display: flex; flex-direction: column; flex: 1; text-align: center; }
    .ks-name { font-size: 1.02rem; font-weight: 700; color: #0f172a; line-height: 1.35; transition: color .2s; }
    .ks-card:hover .ks-name { color: var(--ks-c1); }
    .ks-caption { font-size: .84rem; color: #64748b; line-height: 1.6; margin-top: .45rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .ks-foot { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: .5rem; margin-top: auto; padding-top: 1.1rem; }
    .ks-badge { display: inline-flex; align-items: center; gap: .3rem; padding: .3rem .7rem; border-radius: 9999px; background: var(--ks-soft); color: var(--ks-c1); font-size: .72rem; font-weight: 700; }
    .ks-badge i { display: flex; font-size: 10px; }
    .ks-link { display: inline-flex; align-items: center; gap: .35rem; padding: .3rem .75rem; border-radius: 9999px; border: 1px solid #e2e8f0; font-size: .75rem; font-weight: 600; color: #334155; max-width: 100%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; transition: background-color .15s, color .15s, border-color .15s; }
    .ks-link i { display: inline-flex; font-size: 11px; }
    .ks-link:hover { background: var(--ks-c1); border-color: var(--ks-c1); color: #fff; }
    .ks-cta { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1.25rem; margin-top: 3rem; padding: 1.5rem 1.75rem; border-radius: 1.25rem; color: #fff; background: linear-gradient(135deg, #042c57 0%, #0A6AC9 100%); position: relative; overflow: hidden; }
    .ks-cta::after { content: ''; position: absolute; right: -60px; top: -60px; width: 220px; height: 220px; border-radius: 9999px; background: rgba(255,255,255,.07); }
    .ks-cta__text { position: relative; z-index: 1; display: flex; align-items: center; gap: 1rem; }
    .ks-cta__icon { width: 48px; height: 48px; border-radius: 14px; background: rgba(255,255,255,.15); color: #e8bf4a; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
    .ks-cta__icon i { display: flex; }
    .ks-cta h3 { font-size: 1.1rem; font-weight: 700; }
    .ks-cta p { font-size: .875rem; color: rgba(255,255,255,.8); margin-top: .2rem; }
    .ks-cta__btn { position: relative; z-index: 1; display: inline-flex; align-items: center; gap: .5rem; padding: .75rem 1.25rem; border-radius: 12px; background: #e8bf4a; color: #042c57; font-size: .875rem; font-weight: 700; transition: background-color .15s; }
    .ks-cta__btn i { display: flex; transition: transform .25s cubic-bezier(.25,1,.5,1); }
    .ks-cta__btn:hover { background: #f0cd63; }
    .ks-cta__btn:hover i { transform: translateX(4px); }
</style>
@endpush
@endsection