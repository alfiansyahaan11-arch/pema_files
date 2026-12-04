@extends('layouts.app')

@section('title', $news->title . ' - PT PEMA')
@section('meta_description', Str::limit(strip_tags($news->content), 160))
@section('og_title', $news->title)
@section('og_description', Str::limit(strip_tags($news->content), 160))

@php
    $tglBerita = fn ($n) => $n->date ? ($n->date instanceof \Carbon\Carbon ? $n->date : \Carbon\Carbon::parse($n->date)) : $n->created_at;
    $tanggal = $tglBerita($news);

    // Slider foto: relasi $news->photos (jika ada), kalau tidak pakai kolom image (satu foto)
    $newsPhotos = (isset($news->photos) && $news->photos->count())
        ? $news->photos->pluck('path')->map(fn ($p) => asset('storage/' . $p))->all()
        : ($news->image ? [asset('storage/' . $news->image)] : []);

    $urlIni = url()->current();
@endphp

@section('content')
@include('partials.word-content-style')

{{-- Bilah progres membaca --}}
<div class="bd-progress" aria-hidden="true"><span id="bdProgress"></span></div>

<!-- Page Header -->
<section class="relative pt-20 pb-12 lg:pb-16 bg-pema-800 overflow-hidden">
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-0 left-0 w-80 h-80 bg-gold-500/30 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-pema-400/20 rounded-full blur-3xl"></div>
    </div>
    <div class="absolute inset-0 opacity-[0.03]"
         style="background-image: linear-gradient(rgba(255,255,255,.1) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.1) 1px, transparent 1px); background-size: 60px 60px;">
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12">
        {{-- Breadcrumb --}}
        <nav class="bd-crumb animate-fade-in-up" aria-label="Breadcrumb">
            <a href="{{ url('/') }}"><i class="fi fi-rs-home"></i> Beranda</a>
            <i class="fi fi-rs-angle-small-right bd-crumb__sep"></i>
            <a href="{{ route('berita.index') }}">Berita</a>
            <i class="fi fi-rs-angle-small-right bd-crumb__sep"></i>
            <span class="bd-crumb__now">{{ Str::limit($news->title, 60) }}</span>
        </nav>

        <div class="max-w-4xl">
            <span class="animate-fade-in-up delay-100 bd-hero-chip"><i class="fi fi-rs-newspaper"></i> Berita</span>
            <h1 class="animate-fade-in-up delay-200 font-heading bd-hero-title">{{ $news->title }}</h1>
            <div class="animate-fade-in-up delay-300 bd-hero-meta">
                @if($tanggal)
                    <span><i class="fi fi-rs-calendar"></i> {{ $tanggal->translatedFormat('l, d F Y') }}</span>
                @endif
                @if($news->author)
                    <span class="bd-hero-meta__dot"></span>
                    <span><i class="fi fi-rs-user"></i> {{ $news->author }}</span>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Article Content -->
<section class="bd-wrap">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bd-layout">
            <!-- Main Article -->
            <div class="min-w-0">
                <div class="bd-paper">
                    {{-- Foto berita --}}
                    @if(count($newsPhotos) === 1)
                        <figure class="bd-photo animate-fade-in-up">
                            <img src="{{ $newsPhotos[0] }}" alt="{{ $news->title }}">
                        </figure>
                    @elseif(count($newsPhotos) > 1)
                        <div class="bd-slider animate-fade-in-up" x-data="newsSlider({{ count($newsPhotos) }})">
                            <div class="bd-slider__stage">
                                @foreach($newsPhotos as $i => $photo)
                                    <img x-show="active === {{ $i }}"
                                         x-transition:enter="transition ease-out duration-500"
                                         x-transition:enter-start="opacity-0"
                                         x-transition:enter-end="opacity-100"
                                         src="{{ $photo }}" alt="{{ $news->title }} - Foto {{ $i + 1 }}"
                                         @if($i > 0) x-cloak @endif>
                                @endforeach

                                <button @click="prev()" type="button" class="bd-slider__nav bd-slider__nav--prev" aria-label="Foto sebelumnya"><i class="fi fi-rs-angle-left"></i></button>
                                <button @click="next()" type="button" class="bd-slider__nav bd-slider__nav--next" aria-label="Foto selanjutnya"><i class="fi fi-rs-angle-right"></i></button>
                                <span class="bd-slider__count"><span x-text="active + 1"></span> / {{ count($newsPhotos) }}</span>
                            </div>
                            <div class="bd-slider__thumbs">
                                @foreach($newsPhotos as $i => $photo)
                                    <button @click="go({{ $i }})" type="button" class="bd-slider__thumb" :class="active === {{ $i }} && 'is-active'" aria-label="Ke foto {{ $i + 1 }}">
                                        <img src="{{ $photo }}" alt="" loading="lazy">
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Isi artikel --}}
                    <article id="bdArticle" class="bd-article word-content animate-fade-in-up delay-100">
                        {!! html_entity_decode($news->content) !!}
                    </article>

                    {{-- Bagikan --}}
                    <div class="bd-share" x-data="{ copied: false }">
                        <div>
                            <p class="bd-share__title">Bagikan berita ini</p>
                            <p class="bd-share__sub">Bantu sebarkan informasi dari PT PEMA</p>
                        </div>
                        <div class="bd-share__btns">
                            <a href="https://wa.me/?text={{ urlencode($news->title . ' - ' . $urlIni) }}" target="_blank" rel="noopener noreferrer" class="bd-sh bd-sh--wa" aria-label="Bagikan ke WhatsApp"><i class="fi fi-brands-whatsapp"></i></a>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($urlIni) }}" target="_blank" rel="noopener noreferrer" class="bd-sh bd-sh--fb" aria-label="Bagikan ke Facebook"><i class="fi fi-brands-facebook"></i></a>
                            <a href="https://twitter.com/intent/tweet?text={{ urlencode($news->title) }}&url={{ urlencode($urlIni) }}" target="_blank" rel="noopener noreferrer" class="bd-sh bd-sh--x" aria-label="Bagikan ke X / Twitter"><i class="fi fi-brands-twitter-alt"></i></a>
                            <a href="https://t.me/share/url?url={{ urlencode($urlIni) }}&text={{ urlencode($news->title) }}" target="_blank" rel="noopener noreferrer" class="bd-sh bd-sh--tg" aria-label="Bagikan ke Telegram"><i class="fi fi-brands-telegram"></i></a>
                            <button type="button" class="bd-sh bd-sh--link" :class="copied && 'is-copied'"
                                    @click="navigator.clipboard.writeText(window.location.href).then(() => { copied = true; setTimeout(() => copied = false, 2000) })">
                                <i class="fi" :class="copied ? 'fi-rs-check' : 'fi-rs-link'"></i>
                                <span x-text="copied ? 'Tersalin!' : 'Salin Link'">Salin Link</span>
                            </button>
                        </div>
                    </div>
                </div>

                <a href="{{ route('berita.index') }}" class="bd-back"><i class="fi fi-rs-arrow-left"></i> Kembali ke daftar berita</a>
            </div>

            <!-- Sidebar -->
            <aside class="bd-side">
                <div class="animate-fade-in-up delay-150">
                    <x-banner-carousel />
                </div>

                <div class="bd-related animate-fade-in-up delay-200">
                    <div class="bd-related__head">
                        <span class="bd-related__icon"><i class="fi fi-rs-newspaper"></i></span>
                        <h3 class="font-heading">Berita Lainnya</h3>
                    </div>

                    @if($relatedNews->count() > 0)
                        <div class="bd-related__list">
                            @foreach($relatedNews as $related)
                                @php $tglRel = $tglBerita($related); @endphp
                                <a href="{{ route('berita.detail', $related) }}" class="bd-rel">
                                    <div class="bd-rel__thumb">
                                        @if($related->image)
                                            <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->title }}" loading="lazy">
                                        @else
                                            <i class="fi fi-rs-newspaper"></i>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <h4 class="bd-rel__title">{{ $related->title }}</h4>
                                        @if($tglRel)<p class="bd-rel__date"><i class="fi fi-rs-calendar"></i> {{ $tglRel->translatedFormat('d M Y') }}</p>@endif
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="bd-related__empty">Belum ada berita lainnya.</p>
                    @endif

                    <a href="{{ route('berita.index') }}" class="bd-related__all">Lihat Semua Berita <i class="fi fi-rs-arrow-right"></i></a>
                </div>
            </aside>
        </div>
    </div>
</section>

@push('styles')
<style>
    /* Progres membaca */
    .bd-progress { position: fixed; top: 0; left: 0; right: 0; height: 3px; z-index: 70; pointer-events: none; }
    .bd-progress span { display: block; height: 100%; width: 0; background: linear-gradient(90deg, #d4a73a, #e8bf4a); box-shadow: 0 0 10px rgba(232,191,74,.6); transition: width .1s linear; }

    /* Header */
    .bd-crumb { display: flex; flex-wrap: wrap; align-items: center; gap: .4rem; margin-bottom: 1.5rem; font-size: .82rem; color: rgba(255,255,255,.6); }
    .bd-crumb a { display: inline-flex; align-items: center; gap: .35rem; color: rgba(255,255,255,.75); transition: color .15s; }
    .bd-crumb a:hover { color: #e8bf4a; }
    .bd-crumb i { display: flex; font-size: 12px; }
    .bd-crumb__sep { opacity: .5; }
    .bd-crumb__now { color: rgba(255,255,255,.5); max-width: 100%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .bd-hero-chip { display: inline-flex; align-items: center; gap: .4rem; padding: .35rem .8rem; border-radius: 9999px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.15); color: #e8bf4a; font-size: .8rem; font-weight: 600; -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px); }
    .bd-hero-chip i { display: flex; font-size: 12px; }
    .bd-hero-title { font-size: clamp(1.6rem, 3.4vw, 2.5rem); font-weight: 700; line-height: 1.25; color: #fff; margin-top: 1rem; }
    .bd-hero-meta { display: flex; flex-wrap: wrap; align-items: center; gap: .6rem 1rem; margin-top: 1.25rem; font-size: .875rem; color: rgba(255,255,255,.75); }
    .bd-hero-meta span { display: inline-flex; align-items: center; gap: .45rem; }
    .bd-hero-meta i { display: flex; color: #e8bf4a; font-size: 13px; }
    .bd-hero-meta__dot { width: 4px; height: 4px; border-radius: 9999px; background: rgba(255,255,255,.35); }

    /* Tata letak */
    .bd-wrap { background: #f6f8fb; padding: 2.5rem 0 4.5rem; }
    @media (min-width: 1024px) { .bd-wrap { padding: 3rem 0 5.5rem; } }
    .bd-layout { display: grid; gap: 2rem; }
    @media (min-width: 1024px) { .bd-layout { grid-template-columns: minmax(0, 1fr) 340px; gap: 2.5rem; align-items: start; } }
    .bd-paper { background: #fff; border: 1px solid #eef0f3; border-radius: 1.5rem; padding: 1rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    @media (min-width: 768px) { .bd-paper { padding: 1.25rem; } }

    /* Foto (bingkai mengikuti ukuran asli foto) */
    .bd-photo { margin: 0; border-radius: 1.1rem; overflow: hidden; background: #f1f5f9; }
    .bd-photo img { display: block; width: 100%; height: auto; max-height: 75vh; object-fit: contain; margin: 0 auto; }
    .bd-slider__stage { position: relative; aspect-ratio: 16 / 10; border-radius: 1.1rem; overflow: hidden; background: #f1f5f9; }
    .bd-slider__stage img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: contain; }
    .bd-slider__nav { position: absolute; top: 50%; transform: translateY(-50%); width: 42px; height: 42px; border-radius: 9999px; background: rgba(255,255,255,.92); color: #0f172a; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 24px -12px rgba(15,23,42,.5); transition: background-color .2s, color .2s; }
    .bd-slider__nav:hover { background: #0A6AC9; color: #fff; }
    .bd-slider__nav i { display: flex; }
    .bd-slider__nav--prev { left: .85rem; }
    .bd-slider__nav--next { right: .85rem; }
    .bd-slider__count { position: absolute; top: .85rem; right: .85rem; padding: .25rem .65rem; border-radius: 9999px; background: rgba(15,23,42,.6); color: #fff; font-size: .72rem; font-weight: 600; }
    .bd-slider__thumbs { display: flex; gap: .5rem; margin-top: .65rem; overflow-x: auto; padding-bottom: .25rem; }
    .bd-slider__thumb { flex-shrink: 0; width: 76px; height: 56px; border-radius: 10px; overflow: hidden; background: #f1f5f9; border: 2px solid transparent; opacity: .6; transition: opacity .2s, border-color .2s; }
    .bd-slider__thumb img { width: 100%; height: 100%; object-fit: cover; }
    .bd-slider__thumb:hover { opacity: 1; }
    .bd-slider__thumb.is-active { opacity: 1; border-color: #d4a73a; }

    /* Tipografi artikel yang nyaman dibaca */
    .bd-article { max-width: 46rem; margin: 0 auto; padding: 1.75rem .5rem .5rem; font-size: 1.04rem; line-height: 1.9; color: #334155; }
    @media (min-width: 768px) { .bd-article { padding: 2.25rem 1.5rem .75rem; } }
    .bd-article.word-content > * + * { margin-top: 1.1em; }
    .bd-article p { color: #334155; }
    .bd-article h1, .bd-article h2, .bd-article h3, .bd-article h4 { color: #0f172a; line-height: 1.35; margin-top: 1.8em; }
    .bd-article h2 { font-size: 1.45rem; }
    .bd-article h3 { font-size: 1.2rem; }
    .bd-article a { color: #0A6AC9; text-decoration: underline; text-underline-offset: 3px; }
    .bd-article strong, .bd-article b { color: #0f172a; }
    .bd-article blockquote { position: relative; margin: 1.8em 0; padding: 1.1rem 1.35rem; border-left: 4px solid #d4a73a; border-radius: 0 1rem 1rem 0; background: #fdf8ec; color: #475569; font-style: italic; }
    .bd-article img { border-radius: 1rem; margin: 1.5em auto; }
    .bd-article figcaption { display: none; }
    .bd-article ul li::marker, .bd-article ol li::marker { color: #0A6AC9; font-weight: 700; }
    .bd-article hr { border: 0; height: 1px; background: linear-gradient(90deg, transparent, #e2e8f0, transparent); margin: 2em 0; }
    /* Trix: <div>teks<br><br></div> -> sembunyikan baris kosong ganda */
    .bd-article div > br + br:last-child { display: none; }

    /* Bagikan */
    .bd-share { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; max-width: 46rem; margin: 2rem auto .5rem; padding: 1.1rem 1.25rem; border-radius: 1.1rem; background: linear-gradient(135deg, #f8fafc, #eef4fc); border: 1px solid #e5edf7; }
    .bd-share__title { font-size: .95rem; font-weight: 700; color: #0f172a; }
    .bd-share__sub { font-size: .78rem; color: #64748b; margin-top: .1rem; }
    .bd-share__btns { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem; }
    .bd-sh { height: 40px; min-width: 40px; padding: 0 .75rem; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; gap: .4rem; background: #fff; border: 1px solid #e2e8f0; font-size: .8rem; font-weight: 600; color: #475569; transition: transform .2s, background-color .2s, color .2s, border-color .2s, box-shadow .2s; }
    .bd-sh i { display: flex; font-size: 15px; }
    .bd-sh:hover { transform: translateY(-2px); color: #fff; box-shadow: 0 10px 20px -12px rgba(15,23,42,.5); }
    .bd-sh--wa:hover { background: #22c55e; border-color: #22c55e; }
    .bd-sh--fb:hover { background: #1877f2; border-color: #1877f2; }
    .bd-sh--x:hover { background: #0f172a; border-color: #0f172a; }
    .bd-sh--tg:hover { background: #229ed9; border-color: #229ed9; }
    .bd-sh--link:hover { background: #0A6AC9; border-color: #0A6AC9; }
    .bd-sh--link.is-copied { background: #16a34a; border-color: #16a34a; color: #fff; }

    .bd-back { display: inline-flex; align-items: center; gap: .5rem; margin-top: 1.25rem; padding: .7rem 1.1rem; border-radius: 12px; background: #fff; border: 1px solid #e2e8f0; color: #334155; font-size: .85rem; font-weight: 600; transition: border-color .2s, color .2s, gap .2s; }
    .bd-back i { display: flex; font-size: 12px; }
    .bd-back:hover { border-color: #0A6AC9; color: #0A6AC9; gap: .75rem; }

    /* Sidebar */
    .bd-side { display: flex; flex-direction: column; gap: 1.5rem; }
    @media (min-width: 1024px) { .bd-side { position: sticky; top: 6.5rem; } }
    .bd-related { background: #fff; border: 1px solid #eef0f3; border-radius: 1.5rem; padding: 1.35rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .bd-related__head { display: flex; align-items: center; gap: .7rem; padding-bottom: 1rem; margin-bottom: .5rem; border-bottom: 1px solid #f1f5f9; }
    .bd-related__icon { width: 38px; height: 38px; border-radius: 12px; background: #eef4fc; color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-size: 16px; }
    .bd-related__icon i { display: flex; }
    .bd-related__head h3 { font-size: 1.05rem; font-weight: 700; color: #0f172a; }
    .bd-related__list { display: flex; flex-direction: column; }
    .bd-rel { display: flex; align-items: center; gap: .85rem; padding: .7rem .5rem; margin: 0 -.5rem; border-radius: 14px; transition: background-color .2s; }
    .bd-rel + .bd-rel { border-top: 1px dashed #eef0f3; }
    .bd-rel:hover { background: #f8fafc; }
    .bd-rel__thumb { width: 76px; height: 60px; flex-shrink: 0; border-radius: 12px; overflow: hidden; background: #f1f5f9; display: flex; align-items: center; justify-content: center; color: #cbd5e1; font-size: 20px; }
    .bd-rel__thumb img { width: 100%; height: 100%; object-fit: cover; transition: transform .4s; }
    .bd-rel:hover .bd-rel__thumb img { transform: scale(1.08); }
    .bd-rel__title { font-size: .86rem; font-weight: 600; line-height: 1.4; color: #0f172a; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; transition: color .2s; }
    .bd-rel:hover .bd-rel__title { color: #0A6AC9; }
    .bd-rel__date { display: inline-flex; align-items: center; gap: .3rem; margin-top: .3rem; font-size: .72rem; color: #94a3b8; }
    .bd-rel__date i { display: flex; font-size: 10px; }
    .bd-related__empty { text-align: center; padding: 1.5rem 0; font-size: .85rem; color: #94a3b8; }
    .bd-related__all { display: flex; align-items: center; justify-content: center; gap: .5rem; margin-top: 1rem; padding: .75rem 1rem; border-radius: 12px; background: #0A6AC9; color: #fff; font-size: .85rem; font-weight: 600; transition: background-color .2s, gap .2s, box-shadow .2s; }
    .bd-related__all i { display: flex; font-size: 12px; }
    .bd-related__all:hover { background: #0857a6; gap: .75rem; box-shadow: 0 12px 24px -12px rgba(10,106,201,.7); }
</style>
@endpush

@push('scripts')
<script>
    function newsSlider(total) {
        return {
            active: 0,
            total: total,
            next() { this.active = (this.active + 1) % this.total; },
            prev() { this.active = (this.active - 1 + this.total) % this.total; },
            go(i) { this.active = i; },
        }
    }

    // Bilah progres membaca: berdasarkan posisi gulir terhadap isi artikel
    (function () {
        const bar = document.getElementById('bdProgress');
        const art = document.getElementById('bdArticle');
        if (!bar || !art) return;
        const update = () => {
            const r = art.getBoundingClientRect();
            const total = r.height - window.innerHeight * 0.6;
            const p = total > 0 ? Math.min(1, Math.max(0, (window.innerHeight * 0.4 - r.top) / total)) : 1;
            bar.style.width = (p * 100) + '%';
        };
        window.addEventListener('scroll', update, { passive: true });
        window.addEventListener('resize', update);
        update();
    })();
</script>
@endpush
@endsection
