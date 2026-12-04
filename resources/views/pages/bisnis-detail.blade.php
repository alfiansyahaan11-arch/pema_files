@extends('layouts.app')

@section('title', $business->title . ' - PT PEMA')
@section('meta_description', Str::limit(strip_tags($business->description), 160))

@section('content')
@include('partials.bisnis-style')
@include('partials.word-content-style')
@php
    $bsWarna = ['pema' => ['#0A6AC9', '#eef4fc'], 'green' => ['#16a34a', '#ecfdf5'], 'amber' => ['#c99a3e', '#fdf6e7']];
    [$warna, $lembut] = $bsWarna[$cat['color']];
    $images = $business->images
        ? array_values(array_filter(array_map('trim', explode(',', $business->images))))
        : ($business->image ? [$business->image] : []);
    $urlIni = url()->current();
@endphp

<div style="--c: {{ $warna }}; --cs: {{ $lembut }}">
<!-- Page Header -->
<section class="bs-hero">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="bs-crumb animate-fade-in-up" aria-label="Breadcrumb">
            <a href="{{ route('beranda') }}"><i class="fi fi-rs-home"></i> Beranda</a>
            <i class="fi fi-rs-angle-small-right"></i>
            <a href="{{ route('bisnis') }}">Bisnis</a>
            <i class="fi fi-rs-angle-small-right"></i>
            <a href="{{ route('bisnis.category', $category) }}">{{ $cat['label'] }}</a>
            <i class="fi fi-rs-angle-small-right"></i>
            <span class="bs-crumb__now">{{ Str::limit($business->title, 50) }}</span>
        </nav>
        <div class="max-w-4xl">
            <span class="bs-chip animate-fade-in-up"><i class="{{ $cat['icon'] }}"></i> {{ $cat['label'] }}</span>
            <h1 class="font-heading bs-title animate-fade-in-up delay-100" style="font-size: clamp(1.6rem, 3.4vw, 2.5rem)">{{ $business->title }}</h1>
            @if(!empty($business->tags))
                <div class="bs-tags animate-fade-in-up delay-200">
                    @foreach($business->tags as $tag)
                        <span class="bs-tag">{{ $tag }}</span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>

<section class="bs-wrap">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bsd-layout">
            <!-- Konten utama -->
            <div class="min-w-0">
                <div class="bsd-paper">
                    {{-- Foto --}}
                    @if(count($images) === 1)
                        <figure class="bsd-photo animate-fade-in-up">
                            <img src="{{ asset('storage/' . $images[0]) }}" alt="{{ $business->title }}">
                        </figure>
                    @elseif(count($images) > 1)
                        <div class="animate-fade-in-up" x-data="{ current: 0, total: {{ count($images) }} }">
                            <div class="bsd-stage">
                                @foreach($images as $idx => $img)
                                    <img src="{{ asset('storage/' . $img) }}" alt="{{ $business->title }} - Foto {{ $idx + 1 }}"
                                         class="bsd-stage__img" :class="current === {{ $idx }} && 'is-active'">
                                @endforeach
                                <button type="button" @click="current = (current - 1 + total) % total" class="bsd-nav bsd-nav--prev" aria-label="Foto sebelumnya"><i class="fi fi-rs-angle-left"></i></button>
                                <button type="button" @click="current = (current + 1) % total" class="bsd-nav bsd-nav--next" aria-label="Foto selanjutnya"><i class="fi fi-rs-angle-right"></i></button>
                                <span class="bsd-count"><span x-text="current + 1"></span> / {{ count($images) }}</span>
                            </div>
                            <div class="bsd-thumbs">
                                @foreach($images as $idx => $img)
                                    <button type="button" @click="current = {{ $idx }}" class="bsd-thumb" :class="current === {{ $idx }} && 'is-active'" aria-label="Foto {{ $idx + 1 }}">
                                        <img src="{{ asset('storage/' . $img) }}" alt="" loading="lazy">
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="bsd-body">
                        @if($business->subtitle)
                            <div class="bsd-lead animate-fade-in-up">
                                <span class="bsd-lead__icon"><i class="fi fi-rs-info"></i></span>
                                <p>{{ $business->subtitle }}</p>
                            </div>
                        @endif

                        <article class="bsd-article word-content animate-fade-in-up delay-100">
                            {!! html_entity_decode($business->description) !!}
                        </article>

                        {{-- Bagikan --}}
                        <div class="bsd-share" x-data="{ copied: false }">
                            <div>
                                <p class="bsd-share__title">Bagikan informasi ini</p>
                                <p class="bsd-share__sub">{{ $cat['label'] }} · PT Pembangunan Aceh</p>
                            </div>
                            <div class="bsd-share__btns">
                                <a href="https://wa.me/?text={{ urlencode($business->title . ' - ' . $urlIni) }}" target="_blank" rel="noopener noreferrer" class="bsd-sh" style="--h:#22c55e" aria-label="Bagikan ke WhatsApp"><i class="fi fi-brands-whatsapp"></i></a>
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($urlIni) }}" target="_blank" rel="noopener noreferrer" class="bsd-sh" style="--h:#1877f2" aria-label="Bagikan ke Facebook"><i class="fi fi-brands-facebook"></i></a>
                                <a href="https://twitter.com/intent/tweet?text={{ urlencode($business->title) }}&url={{ urlencode($urlIni) }}" target="_blank" rel="noopener noreferrer" class="bsd-sh" style="--h:#0f172a" aria-label="Bagikan ke X / Twitter"><i class="fi fi-brands-twitter-alt"></i></a>
                                <button type="button" class="bsd-sh" :class="copied && 'is-copied'" style="--h: var(--c)"
                                        @click="navigator.clipboard.writeText(window.location.href).then(() => { copied = true; setTimeout(() => copied = false, 2000) })">
                                    <i class="fi" :class="copied ? 'fi-rs-check' : 'fi-rs-link'"></i>
                                    <span x-text="copied ? 'Tersalin!' : 'Salin Link'">Salin Link</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="{{ route('bisnis.category', $category) }}" class="bsd-back"><i class="fi fi-rs-arrow-left"></i> Kembali ke {{ $cat['label'] }}</a>
            </div>

            <!-- Sidebar -->
            <aside class="bsd-side">
                <div class="animate-fade-in-up delay-150">
                    <x-banner-carousel />
                </div>

                <div class="bsd-related animate-fade-in-up delay-200">
                    <div class="bsd-related__head">
                        <span class="bsd-related__icon"><i class="{{ $cat['icon'] }}"></i></span>
                        <h3 class="font-heading">{{ $cat['label'] }} Lainnya</h3>
                    </div>

                    @if($relatedItems->count() > 0)
                        @foreach($relatedItems as $related)
                            @php $thumb = $related->images ? trim(explode(',', $related->images)[0]) : $related->image; @endphp
                            <a href="{{ route('bisnis.detail', ['category' => $category, 'business' => $related]) }}" class="bsd-rel">
                                <span class="bsd-rel__thumb">
                                    @if($thumb)
                                        <img src="{{ asset('storage/' . $thumb) }}" alt="{{ $related->title }}" loading="lazy">
                                    @else
                                        <i class="{{ $cat['icon'] }}"></i>
                                    @endif
                                </span>
                                <span class="min-w-0">
                                    <span class="bsd-rel__title">{{ $related->title }}</span>
                                    @if($related->subtitle)<span class="bsd-rel__sub">{{ Str::limit(strip_tags($related->subtitle), 60) }}</span>@endif
                                </span>
                            </a>
                        @endforeach
                    @else
                        <p class="bsd-related__empty">Belum ada {{ strtolower($cat['label']) }} lainnya.</p>
                    @endif

                    <a href="{{ route('bisnis.category', $category) }}" class="bsd-related__all">Lihat Semua {{ $cat['label'] }} <i class="fi fi-rs-arrow-right"></i></a>
                </div>
            </aside>
        </div>
    </div>
</section>
</div>

@push('styles')
<style>
    .bsd-layout { display: grid; gap: 2rem; }
    @media (min-width: 1024px) { .bsd-layout { grid-template-columns: minmax(0, 1fr) 340px; gap: 2.5rem; align-items: start; } }
    .bsd-paper { background: #fff; border: 1px solid #eef0f3; border-radius: 1.5rem; padding: 1rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    @media (min-width: 768px) { .bsd-paper { padding: 1.25rem; } }

    /* Foto: satu foto mengikuti ukuran asli, banyak foto pakai slider */
    .bsd-photo { margin: 0; border-radius: 1.1rem; overflow: hidden; background: #f1f5f9; }
    .bsd-photo img { display: block; width: 100%; height: auto; max-height: 75vh; object-fit: contain; margin: 0 auto; }
    .bsd-stage { position: relative; aspect-ratio: 16 / 10; border-radius: 1.1rem; overflow: hidden; background: #f1f5f9; }
    .bsd-stage__img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: contain; opacity: 0; transition: opacity .6s ease; }
    .bsd-stage__img.is-active { opacity: 1; }
    .bsd-nav { position: absolute; z-index: 2; top: 50%; transform: translateY(-50%); width: 42px; height: 42px; border-radius: 9999px; display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,.92); color: #0f172a; box-shadow: 0 10px 24px -12px rgba(15,23,42,.5); transition: background-color .2s, color .2s; }
    .bsd-nav:hover { background: var(--c); color: #fff; }
    .bsd-nav i { display: flex; }
    .bsd-nav--prev { left: .85rem; }
    .bsd-nav--next { right: .85rem; }
    .bsd-count { position: absolute; z-index: 2; top: .85rem; right: .85rem; padding: .25rem .65rem; border-radius: 9999px; background: rgba(15,23,42,.6); color: #fff; font-size: .72rem; font-weight: 600; }
    .bsd-thumbs { display: flex; gap: .5rem; margin-top: .65rem; overflow-x: auto; padding-bottom: .25rem; }
    .bsd-thumb { flex-shrink: 0; width: 76px; height: 56px; border-radius: 10px; overflow: hidden; background: #f1f5f9; border: 2px solid transparent; opacity: .6; transition: opacity .2s, border-color .2s; }
    .bsd-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .bsd-thumb:hover { opacity: 1; }
    .bsd-thumb.is-active { opacity: 1; border-color: var(--c); }

    .bsd-body { max-width: 46rem; margin: 0 auto; padding: 1.75rem .5rem .5rem; }
    @media (min-width: 768px) { .bsd-body { padding: 2.25rem 1.5rem .75rem; } }
    .bsd-lead { display: flex; gap: .85rem; padding: 1.1rem 1.25rem; margin-bottom: 1.75rem; border-radius: 1rem; background: var(--cs); border-left: 4px solid var(--c); }
    .bsd-lead__icon { width: 34px; height: 34px; flex-shrink: 0; border-radius: 10px; display: flex; align-items: center; justify-content: center; background: #fff; color: var(--c); }
    .bsd-lead__icon i { display: flex; }
    .bsd-lead p { font-size: .98rem; line-height: 1.75; color: #334155; font-weight: 500; }

    /* Tipografi isi */
    .bsd-article { font-size: 1.04rem; line-height: 1.9; color: #334155; }
    .bsd-article.word-content > * + * { margin-top: 1.1em; }
    .bsd-article h1, .bsd-article h2, .bsd-article h3, .bsd-article h4 { color: #0f172a; line-height: 1.35; margin-top: 1.8em; }
    .bsd-article h2 { font-size: 1.45rem; }
    .bsd-article h3 { font-size: 1.2rem; }
    .bsd-article a { color: var(--c); text-decoration: underline; text-underline-offset: 3px; }
    .bsd-article strong, .bsd-article b { color: #0f172a; }
    .bsd-article blockquote { margin: 1.8em 0; padding: 1.1rem 1.35rem; border-left: 4px solid var(--c); border-radius: 0 1rem 1rem 0; background: var(--cs); color: #475569; font-style: italic; }
    .bsd-article img { border-radius: 1rem; margin: 1.5em auto; }
    .bsd-article ul li::marker, .bsd-article ol li::marker { color: var(--c); font-weight: 700; }
    .bsd-article div > br + br:last-child { display: none; }

    /* Bagikan */
    .bsd-share { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; margin-top: 2rem; padding: 1.1rem 1.25rem; border-radius: 1.1rem; background: linear-gradient(135deg, #f8fafc, var(--cs)); border: 1px solid #e5edf7; }
    .bsd-share__title { font-size: .95rem; font-weight: 700; color: #0f172a; }
    .bsd-share__sub { font-size: .78rem; color: #64748b; margin-top: .1rem; }
    .bsd-share__btns { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem; }
    .bsd-sh { height: 40px; min-width: 40px; padding: 0 .75rem; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; gap: .4rem; background: #fff; border: 1px solid #e2e8f0; font-size: .8rem; font-weight: 600; color: #475569; transition: background-color .2s, color .2s, border-color .2s, box-shadow .2s; }
    .bsd-sh i { display: flex; font-size: 15px; }
    .bsd-sh:hover { background: var(--h); border-color: var(--h); color: #fff; box-shadow: 0 10px 20px -12px rgba(15,23,42,.5); }
    .bsd-sh.is-copied { background: #16a34a; border-color: #16a34a; color: #fff; }

    .bsd-back { display: inline-flex; align-items: center; gap: .5rem; margin-top: 1.25rem; padding: .7rem 1.1rem; border-radius: 12px; background: #fff; border: 1px solid #e2e8f0; color: #334155; font-size: .85rem; font-weight: 600; transition: border-color .2s, color .2s; }
    .bsd-back i { display: flex; font-size: 12px; transition: transform .25s cubic-bezier(.25,1,.5,1); }
    .bsd-back:hover { border-color: var(--c); color: var(--c); }
    .bsd-back:hover i { transform: translateX(-4px); }

    /* Sidebar */
    .bsd-side { display: flex; flex-direction: column; gap: 1.5rem; }
    @media (min-width: 1024px) { .bsd-side { position: sticky; top: 6.5rem; } }
    .bsd-related { background: #fff; border: 1px solid #eef0f3; border-radius: 1.5rem; padding: 1.35rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .bsd-related__head { display: flex; align-items: center; gap: .7rem; padding-bottom: 1rem; margin-bottom: .5rem; border-bottom: 1px solid #f1f5f9; }
    .bsd-related__icon { width: 38px; height: 38px; border-radius: 12px; background: var(--cs); color: var(--c); display: flex; align-items: center; justify-content: center; font-size: 16px; }
    .bsd-related__icon i { display: flex; }
    .bsd-related__head h3 { font-size: 1.05rem; font-weight: 700; color: #0f172a; }
    .bsd-rel { display: flex; align-items: center; gap: .85rem; padding: .7rem .5rem; margin: 0 -.5rem; border-radius: 14px; transition: background-color .2s; }
    .bsd-rel + .bsd-rel { border-top: 1px dashed #eef0f3; }
    .bsd-rel:hover { background: #f8fafc; }
    .bsd-rel__thumb { width: 76px; height: 60px; flex-shrink: 0; border-radius: 12px; overflow: hidden; background: var(--cs); color: var(--c); display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .bsd-rel__thumb img { width: 100%; height: 100%; object-fit: cover; transition: transform .4s; }
    .bsd-rel:hover .bsd-rel__thumb img { transform: scale(1.08); }
    .bsd-rel__title { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; font-size: .86rem; font-weight: 600; line-height: 1.4; color: #0f172a; transition: color .2s; }
    .bsd-rel:hover .bsd-rel__title { color: var(--c); }
    .bsd-rel__sub { display: block; margin-top: .25rem; font-size: .72rem; color: #94a3b8; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .bsd-related__empty { text-align: center; padding: 1.5rem 0; font-size: .85rem; color: #94a3b8; }
    .bsd-related__all { display: flex; align-items: center; justify-content: center; gap: .5rem; margin-top: 1rem; padding: .75rem 1rem; border-radius: 12px; background: var(--c); color: #fff; font-size: .85rem; font-weight: 600; transition: filter .2s, box-shadow .2s; }
    .bsd-related__all i { display: flex; font-size: 12px; transition: transform .25s cubic-bezier(.25,1,.5,1); }
    .bsd-related__all:hover { filter: brightness(1.08); box-shadow: 0 12px 24px -12px var(--c); }
    .bsd-related__all:hover i { transform: translateX(4px); }
</style>
@endpush
@endsection
