@extends('layouts.app')

@section('title', 'Bidang Bisnis - PT PEMA')
@section('meta_description', 'PT Pembangunan Aceh (PEMA) bergerak di tiga sektor bisnis utama: Migas, Agroindustri, serta Jasa & Perdagangan.')

@section('content')
@include('partials.bisnis-style')
@php $bsWarna = ['pema' => ['#0A6AC9', '#eef4fc'], 'green' => ['#16a34a', '#ecfdf5'], 'amber' => ['#c99a3e', '#fdf6e7']]; @endphp

<!-- Page Header -->
<section class="bs-hero">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="bs-crumb animate-fade-in-up" aria-label="Breadcrumb">
            <a href="{{ route('beranda') }}"><i class="fi fi-rs-home"></i> Beranda</a>
            <i class="fi fi-rs-angle-small-right"></i>
            <span class="bs-crumb__now">Bidang Bisnis</span>
        </nav>
        <span class="bs-chip animate-fade-in-up"><i class="fi fi-rs-briefcase"></i> Bidang Usaha</span>
        <h1 class="font-heading bs-title animate-fade-in-up delay-100">Program dan <span>Bisnis Kami</span></h1>
        <p class="bs-lead animate-fade-in-up delay-200">PT PEMA mengelola tiga pilar bisnis utama yang menjadi fondasi pembangunan ekonomi Aceh.</p>
    </div>
</section>

<!-- Pilar bisnis -->
<section class="bs-wrap">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="bsx-eyebrow"><i class="fi fi-rs-apps"></i> Tiga Pilar Bisnis</span>
            <h2 class="font-heading bsx-title">Pilih <span>Bidang Bisnis</span></h2>
            <p class="bsx-lead">Klik salah satu bidang untuk melihat unit usaha dan program yang dijalankan PT PEMA.</p>
        </div>

        <div class="bsx-grid">
            @foreach($categories as $key => $cat)
                @php [$warna, $lembut] = $bsWarna[$cat['color']]; @endphp
                <a href="{{ route('bisnis.category', $key) }}" class="bsx-card" style="--c: {{ $warna }}; --cs: {{ $lembut }}; --i: {{ $loop->index }}">
                    <div class="bsx-card__media">
                        @if($cat['cover'])
                            <img src="{{ asset('storage/' . $cat['cover']) }}" alt="{{ $cat['label'] }}" loading="lazy">
                        @endif
                        <div class="bsx-card__shade"></div>
                        <span class="bsx-card__num">0{{ $loop->iteration }}</span>
                        <div class="bsx-card__head">
                            <span class="bsx-card__icon"><i class="{{ $cat['icon'] }}"></i></span>
                            <div>
                                <h3 class="font-heading">{{ $cat['label'] }}</h3>
                                <p>{{ $cat['desc'] }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="bsx-card__body">
                        <span class="bsx-card__count"><b>{{ $cat['count'] }}</b> unit usaha &amp; program</span>
                        @if(count($cat['titles']))
                            <ul class="bsx-card__list">
                                @foreach($cat['titles'] as $judul)
                                    <li>{{ $judul }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p class="bsx-card__none">Data akan segera tersedia.</p>
                        @endif
                        <div class="bsx-card__foot">
                            <span>Jelajahi {{ $cat['label'] }}</span>
                            <span class="bsx-card__arrow"><i class="fi fi-rs-arrow-up-right"></i></span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

@push('styles')
<style>
    .bsx-eyebrow { display: inline-flex; align-items: center; gap: .45rem; padding: .35rem .8rem; border-radius: 9999px; background: #fdf6e7; color: #b7862e; font-size: .75rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
    .bsx-eyebrow i { display: flex; font-size: 12px; }
    .bsx-title { font-size: clamp(1.7rem, 3.2vw, 2.4rem); font-weight: 700; color: #0f172a; margin-top: .85rem; line-height: 1.2; }
    .bsx-title span { color: #0A6AC9; }
    .bsx-lead { color: #64748b; margin-top: .75rem; line-height: 1.7; }

    .bsx-grid { display: grid; gap: 1.75rem; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); }
    .bsx-card { position: relative; display: flex; flex-direction: column; background: #fff; border: 1px solid #eef0f3; border-radius: 1.75rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); transition: transform .45s cubic-bezier(.25,1,.5,1), box-shadow .45s cubic-bezier(.25,1,.5,1), border-color .3s; animation: bs-muncul .7s cubic-bezier(.25,1,.5,1) both; animation-delay: calc(var(--i, 0) * 90ms); will-change: transform; }
    .bsx-card:hover { transform: translateY(-8px); border-color: color-mix(in srgb, var(--c) 30%, #eef0f3); box-shadow: 0 34px 60px -32px color-mix(in srgb, var(--c) 65%, transparent); }
    .bsx-card__media { position: relative; height: 230px; overflow: hidden; border-radius: calc(1.75rem - 1px) calc(1.75rem - 1px) 0 0; background: linear-gradient(135deg, var(--c), #042c57); }
    .bsx-card__media img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform .8s cubic-bezier(.25,1,.5,1); }
    .bsx-card:hover .bsx-card__media img { transform: scale(1.08); }
    .bsx-card__shade { position: absolute; inset: 0; background: linear-gradient(180deg, rgba(4,44,87,.15) 0%, rgba(4,44,87,.85) 100%), linear-gradient(135deg, color-mix(in srgb, var(--c) 45%, transparent), transparent 60%); }
    .bsx-card__num { position: absolute; top: 1rem; right: 1.1rem; font-size: 2.75rem; font-weight: 800; line-height: 1; color: rgba(255,255,255,.2); }
    .bsx-card__head { position: absolute; left: 1.25rem; right: 1.25rem; bottom: 1.15rem; display: flex; align-items: center; gap: .85rem; color: #fff; }
    .bsx-card__icon { width: 52px; height: 52px; flex-shrink: 0; border-radius: 16px; display: flex; align-items: center; justify-content: center; background: var(--c); color: #fff; font-size: 22px; box-shadow: 0 12px 24px -10px rgba(0,0,0,.5); transition: transform .45s cubic-bezier(.25,1,.5,1); }
    .bsx-card__icon i { display: flex; }
    .bsx-card:hover .bsx-card__icon { transform: rotate(-8deg) scale(1.06); }
    .bsx-card__head h3 { font-size: 1.3rem; font-weight: 700; line-height: 1.2; }
    .bsx-card__head p { font-size: .82rem; color: rgba(255,255,255,.8); margin-top: .15rem; }
    .bsx-card__body { flex: 1; display: flex; flex-direction: column; padding: 1.25rem 1.35rem 1.25rem; }
    .bsx-card__count { display: inline-flex; align-self: flex-start; align-items: center; gap: .35rem; padding: .3rem .7rem; border-radius: 9999px; background: var(--cs); color: var(--c); font-size: .75rem; font-weight: 600; }
    .bsx-card__count b { font-weight: 800; }
    .bsx-card__list { margin-top: .9rem; display: flex; flex-direction: column; gap: .45rem; }
    .bsx-card__list li { position: relative; padding-left: 1.1rem; font-size: .86rem; color: #475569; line-height: 1.45; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; }
    .bsx-card__list li::before { content: ''; position: absolute; left: 0; top: .5em; width: 6px; height: 6px; border-radius: 9999px; background: var(--c); }
    .bsx-card__none { margin-top: .9rem; font-size: .86rem; color: #94a3b8; }
    .bsx-card__foot { display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-top: auto; padding-top: 1.1rem; border-top: 1px dashed #e8edf3; font-size: .86rem; font-weight: 600; color: #0f172a; }
    .bsx-card__list + .bsx-card__foot, .bsx-card__none + .bsx-card__foot { margin-top: 1.25rem; }
    .bsx-card:hover .bsx-card__foot { color: var(--c); }
    .bsx-card__arrow { width: 38px; height: 38px; border-radius: 9999px; display: flex; align-items: center; justify-content: center; background: var(--cs); color: var(--c); transition: background-color .3s, color .3s, transform .45s cubic-bezier(.25,1,.5,1); }
    .bsx-card__arrow i { display: flex; font-size: 13px; }
    .bsx-card:hover .bsx-card__arrow { background: var(--c); color: #fff; transform: rotate(45deg); }
</style>
@endpush
@endsection
