@extends('layouts.app')

@section('title', $news->title . ' - PT PEMA')
@section('meta_description', Str::limit(strip_tags($news->content), 160))
@section('og_title', $news->title)
@section('og_description', Str::limit(strip_tags($news->content), 160))

@php
    $tglOf = fn ($n) => $n->date ? ($n->date instanceof \Carbon\Carbon ? $n->date : \Carbon\Carbon::parse($n->date)) : $n->created_at;
    $tanggal = $tglOf($news);
    $urlIni = url()->current();
    $ekstensi = $news->document_path ? strtoupper(pathinfo($news->document_path, PATHINFO_EXTENSION)) : null;
    $docUrl = $news->document_path ? asset('storage/' . $news->document_path) : null;
    $ext = strtolower($ekstensi ?? '');
    // Cara pratinjau: browser langsung (pdf/gambar/teks), tabel di halaman (excel/csv), Office Online (word/ppt)
    $modePreview = match (true) {
        in_array($ext, ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'webp', 'txt']) => 'browser',
        in_array($ext, ['xlsx', 'xls', 'csv', 'ods']) => 'sheet',
        in_array($ext, ['doc', 'docx', 'ppt', 'pptx']) => 'office',
        default => null,
    };
@endphp

@section('content')
@include('partials.word-content-style')

{{-- Bilah progres membaca --}}
<div class="pd-progress" aria-hidden="true"><span id="pdProgress"></span></div>

<!-- Page Header -->
<section class="relative pt-20 pb-12 lg:pb-16 bg-pema-800 overflow-hidden">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12">
        {{-- Breadcrumb --}}
        <nav class="pd-crumb animate-fade-in-up" aria-label="Breadcrumb">
            <a href="{{ url('/') }}"><i class="fi fi-rs-home"></i> Beranda</a>
            <i class="fi fi-rs-angle-small-right pd-crumb__sep"></i>
            <a href="{{ route('pengumuman.index') }}">Pengumuman</a>
            <i class="fi fi-rs-angle-small-right pd-crumb__sep"></i>
            <span class="pd-crumb__now">{{ Str::limit($news->title, 60) }}</span>
        </nav>

        <div class="max-w-4xl">
            <span class="animate-fade-in-up delay-100 pd-hero-chip"><i class="fi fi-rs-megaphone"></i> Pengumuman Resmi</span>
            <h1 class="animate-fade-in-up delay-200 font-heading pd-hero-title">{{ $news->title }}</h1>
            <div class="animate-fade-in-up delay-300 pd-hero-meta">
                @if($tanggal)
                    <span><i class="fi fi-rs-calendar"></i> {{ $tanggal->translatedFormat('l, d F Y') }}</span>
                @endif
                @if($news->author)
                    <span class="pd-hero-meta__dot"></span>
                    <span><i class="fi fi-rs-user"></i> {{ $news->author }}</span>
                @endif
                @if($news->document_path)
                    <span class="pd-hero-meta__dot"></span>
                    <span><i class="fi fi-rs-clip"></i> Ada lampiran</span>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Isi Pengumuman -->
<section class="pd-wrap">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="pd-layout">
            <!-- Kolom utama -->
            <div class="min-w-0">
                <div class="pd-paper">
                    @if($news->image)
                        <figure class="pd-photo animate-fade-in-up">
                            <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}">
                        </figure>
                    @endif

                    <article id="pdArticle" class="pd-article word-content animate-fade-in-up delay-100">
                        {!! html_entity_decode($news->content) !!}
                    </article>

                    {{-- Lampiran dokumen --}}
                    @if($news->document_path)
                        <div class="pd-doc" x-data="sheetPreview(@js(parse_url($docUrl ?? '', PHP_URL_PATH)))">
                            <span class="pd-doc__icon">
                                <i class="fi fi-rs-document"></i>
                                @if($ekstensi)<em>{{ $ekstensi }}</em>@endif
                            </span>
                            <div class="pd-doc__info">
                                <p class="pd-doc__label">Lampiran Dokumen</p>
                                <p class="pd-doc__name">{{ $news->document_name ?: basename($news->document_path) }}</p>
                            </div>
                            <div class="pd-doc__btns">
                                @if($modePreview === 'browser')
                                    <a href="{{ $docUrl }}" target="_blank" rel="noopener" class="pd-doc__btn pd-doc__btn--ghost"><i class="fi fi-rs-eye"></i> Lihat</a>
                                @elseif($modePreview === 'sheet')
                                    <button type="button" @click="open()" class="pd-doc__btn pd-doc__btn--ghost"><i class="fi fi-rs-eye"></i> Lihat</button>
                                @elseif($modePreview === 'office')
                                    <a href="https://view.officeapps.live.com/op/view.aspx?src={{ urlencode($docUrl) }}" target="_blank" rel="noopener" class="pd-doc__btn pd-doc__btn--ghost"><i class="fi fi-rs-eye"></i> Lihat</a>
                                @endif
                                <a href="{{ $docUrl }}" download class="pd-doc__btn">
                                    <i class="fi fi-rs-download"></i> Unduh
                                </a>
                            </div>

                            @if($modePreview === 'sheet')
                                {{-- Jendela pratinjau Excel --}}
                                <template x-teleport="body">
                                    <div x-show="show" x-cloak class="pd-modal" @keydown.escape.window="show = false">
                                        <div class="pd-modal__backdrop" @click="show = false"></div>
                                        <div class="pd-modal__box" x-show="show" x-transition.opacity>
                                            <div class="pd-modal__head">
                                                <div class="min-w-0">
                                                    <p class="pd-modal__label">Pratinjau Dokumen</p>
                                                    <p class="pd-modal__name">{{ $news->document_name ?: basename($news->document_path) }}</p>
                                                </div>
                                                <div class="pd-modal__actions">
                                                    <a href="{{ $docUrl }}" download class="pd-doc__btn"><i class="fi fi-rs-download"></i> Unduh</a>
                                                    <button type="button" class="pd-modal__close" @click="show = false" aria-label="Tutup"><i class="fi fi-rs-cross-small"></i></button>
                                                </div>
                                            </div>

                                            <div class="pd-modal__tabs" x-show="sheets.length > 1">
                                                <template x-for="(s, i) in sheets" :key="i">
                                                    <button type="button" class="pd-modal__tab" :class="active === i && 'is-active'" @click="pick(i)" x-text="s"></button>
                                                </template>
                                            </div>

                                            <div class="pd-modal__body">
                                                <div x-show="loading" class="pd-modal__state"><span class="pd-spin"></span> Memuat dokumen...</div>
                                                <div x-show="error" class="pd-modal__state" x-text="error"></div>
                                                <div x-show="!loading && !error" class="pd-sheet" x-html="html"></div>
                                            </div>
                                            <p class="pd-modal__note" x-show="truncated">Hanya 500 baris pertama yang ditampilkan. Unduh file untuk melihat semuanya.</p>
                                        </div>
                                    </div>
                                </template>
                            @endif
                        </div>
                    @endif

                    {{-- Bagikan --}}
                    <div class="pd-share" x-data="{ copied: false }">
                        <div>
                            <p class="pd-share__title">Bagikan pengumuman ini</p>
                            <p class="pd-share__sub">Bantu sebarkan informasi resmi dari PT PEMA</p>
                        </div>
                        <div class="pd-share__btns">
                            <a href="https://wa.me/?text={{ urlencode($news->title . ' - ' . $urlIni) }}" target="_blank" rel="noopener noreferrer" class="pd-sh pd-sh--wa" aria-label="Bagikan ke WhatsApp"><i class="fi fi-brands-whatsapp"></i></a>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($urlIni) }}" target="_blank" rel="noopener noreferrer" class="pd-sh pd-sh--fb" aria-label="Bagikan ke Facebook"><i class="fi fi-brands-facebook"></i></a>
                            <a href="https://twitter.com/intent/tweet?text={{ urlencode($news->title) }}&url={{ urlencode($urlIni) }}" target="_blank" rel="noopener noreferrer" class="pd-sh pd-sh--x" aria-label="Bagikan ke X / Twitter"><i class="fi fi-brands-twitter-alt"></i></a>
                            <a href="https://t.me/share/url?url={{ urlencode($urlIni) }}&text={{ urlencode($news->title) }}" target="_blank" rel="noopener noreferrer" class="pd-sh pd-sh--tg" aria-label="Bagikan ke Telegram"><i class="fi fi-brands-telegram"></i></a>
                            <button type="button" class="pd-sh pd-sh--link" :class="copied && 'is-copied'"
                                    @click="navigator.clipboard.writeText(window.location.href).then(() => { copied = true; setTimeout(() => copied = false, 2000) })">
                                <i class="fi" :class="copied ? 'fi-rs-check' : 'fi-rs-link'"></i>
                                <span x-text="copied ? 'Tersalin!' : 'Salin Link'">Salin Link</span>
                            </button>
                        </div>
                    </div>
                </div>

                <a href="{{ route('pengumuman.index') }}" class="pd-back"><i class="fi fi-rs-arrow-left"></i> Kembali ke daftar pengumuman</a>
            </div>

            <!-- Sidebar -->
            <aside class="pd-side">
                <div class="animate-fade-in-up delay-150">
                    <x-banner-carousel />
                </div>

                <div class="pd-related animate-fade-in-up delay-200">
                    <div class="pd-related__head">
                        <span class="pd-related__icon"><i class="fi fi-rs-megaphone"></i></span>
                        <h3 class="font-heading">Pengumuman Lainnya</h3>
                    </div>

                    @if($relatedNews->count() > 0)
                        <div class="pd-related__list">
                            @foreach($relatedNews as $related)
                                @php $tglRel = $tglOf($related); @endphp
                                <a href="{{ route('pengumuman.detail', $related) }}" class="pd-rel">
                                    <div class="pd-rel__date">
                                        @if($tglRel)
                                            <strong>{{ $tglRel->format('d') }}</strong>
                                            <span>{{ $tglRel->translatedFormat('M Y') }}</span>
                                        @else
                                            <i class="fi fi-rs-megaphone"></i>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <h4 class="pd-rel__title">{{ $related->title }}</h4>
                                        @if($related->author)<p class="pd-rel__meta"><i class="fi fi-rs-user"></i> {{ $related->author }}</p>@endif
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="pd-related__empty">Belum ada pengumuman lainnya.</p>
                    @endif

                    <a href="{{ route('pengumuman.index') }}" class="pd-related__all">Lihat Semua Pengumuman <i class="fi fi-rs-arrow-right"></i></a>
                </div>
            </aside>
        </div>
    </div>
</section>

@push('styles')
<style>
    /* Progres membaca */
    .pd-progress { position: fixed; top: 0; left: 0; right: 0; height: 3px; z-index: 70; pointer-events: none; }
    .pd-progress span { display: block; height: 100%; width: 0; background: linear-gradient(90deg, #d4a73a, #e8bf4a); box-shadow: 0 0 10px rgba(232,191,74,.6); transition: width .1s linear; }

    /* Header */
    .pd-crumb { display: flex; flex-wrap: wrap; align-items: center; gap: .4rem; margin-bottom: 1.5rem; font-size: .82rem; color: rgba(255,255,255,.6); }
    .pd-crumb a { display: inline-flex; align-items: center; gap: .35rem; color: rgba(255,255,255,.75); transition: color .15s; }
    .pd-crumb a:hover { color: #e8bf4a; }
    .pd-crumb i { display: flex; font-size: 12px; }
    .pd-crumb__sep { opacity: .5; }
    .pd-crumb__now { color: rgba(255,255,255,.5); max-width: 100%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .pd-hero-chip { display: inline-flex; align-items: center; gap: .4rem; padding: .35rem .8rem; border-radius: 9999px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.15); color: #e8bf4a; font-size: .8rem; font-weight: 600; }
    .pd-hero-chip i { display: flex; font-size: 12px; }
    .pd-hero-title { font-size: clamp(1.6rem, 3.4vw, 2.5rem); font-weight: 700; line-height: 1.25; color: #fff; margin-top: 1rem; }
    .pd-hero-meta { display: flex; flex-wrap: wrap; align-items: center; gap: .6rem 1rem; margin-top: 1.25rem; font-size: .875rem; color: rgba(255,255,255,.75); }
    .pd-hero-meta span { display: inline-flex; align-items: center; gap: .45rem; }
    .pd-hero-meta i { display: flex; color: #e8bf4a; font-size: 13px; }
    .pd-hero-meta__dot { width: 4px; height: 4px; border-radius: 9999px; background: rgba(255,255,255,.35); }

    /* Tata letak */
    .pd-wrap { background: #f6f8fb; padding: 2.5rem 0 4.5rem; }
    @media (min-width: 1024px) { .pd-wrap { padding: 3rem 0 5.5rem; } }
    .pd-layout { display: grid; gap: 2rem; }
    @media (min-width: 1024px) { .pd-layout { grid-template-columns: minmax(0, 1fr) 340px; gap: 2.5rem; align-items: start; } }
    .pd-paper { position: relative; background: #fff; border: 1px solid #eef0f3; border-radius: 1.5rem; padding: 1rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .pd-paper::before { content: ''; position: absolute; top: -1px; left: 2rem; right: 2rem; height: 3px; border-radius: 0 0 4px 4px; background: linear-gradient(90deg, #d4a73a, #e8bf4a); }
    @media (min-width: 768px) { .pd-paper { padding: 1.25rem; } }

    /* Foto (bingkai mengikuti ukuran asli foto) */
    .pd-photo { margin: 0; border-radius: 1.1rem; overflow: hidden; background: #f1f5f9; }
    .pd-photo img { display: block; width: 100%; height: auto; max-height: 75vh; object-fit: contain; margin: 0 auto; }

    /* Tipografi */
    .pd-article { max-width: 46rem; margin: 0 auto; padding: 1.75rem .5rem .5rem; font-size: 1.04rem; line-height: 1.9; color: #334155; }
    @media (min-width: 768px) { .pd-article { padding: 2.25rem 1.5rem .75rem; } }
    .pd-article.word-content > * + * { margin-top: 1.1em; }
    .pd-article p { color: #334155; }
    .pd-article h1, .pd-article h2, .pd-article h3, .pd-article h4 { color: #0f172a; line-height: 1.35; margin-top: 1.8em; }
    .pd-article h2 { font-size: 1.45rem; }
    .pd-article h3 { font-size: 1.2rem; }
    .pd-article a { color: #0A6AC9; text-decoration: underline; text-underline-offset: 3px; }
    .pd-article strong, .pd-article b { color: #0f172a; }
    .pd-article blockquote { margin: 1.8em 0; padding: 1.1rem 1.35rem; border-left: 4px solid #d4a73a; border-radius: 0 1rem 1rem 0; background: #fdf8ec; color: #475569; font-style: italic; }
    .pd-article img { border-radius: 1rem; margin: 1.5em auto; }
    .pd-article figcaption { display: none; }
    .pd-article ul li::marker, .pd-article ol li::marker { color: #0A6AC9; font-weight: 700; }
    .pd-article hr { border: 0; height: 1px; background: linear-gradient(90deg, transparent, #e2e8f0, transparent); margin: 2em 0; }
    .pd-article div > br + br:last-child { display: none; }

    /* Lampiran */
    .pd-doc { display: flex; flex-wrap: wrap; align-items: center; gap: 1rem; max-width: 46rem; margin: 2rem auto 0; padding: 1rem 1.15rem; border-radius: 1.1rem; background: #fff; border: 1px dashed #c9d8ea; }
    .pd-doc__icon { position: relative; width: 52px; height: 52px; flex-shrink: 0; border-radius: 14px; background: linear-gradient(135deg, #042c57, #0A6AC9); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .pd-doc__icon i { display: flex; }
    .pd-doc__icon em { position: absolute; bottom: -6px; right: -8px; padding: .1rem .4rem; border-radius: 6px; background: #d4a73a; color: #fff; font-size: .6rem; font-style: normal; font-weight: 700; letter-spacing: .03em; }
    .pd-doc__info { flex: 1; min-width: 10rem; }
    .pd-doc__label { font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94a3b8; }
    .pd-doc__name { margin-top: .15rem; font-size: .92rem; font-weight: 600; color: #0f172a; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .pd-doc__btns { display: flex; gap: .5rem; }
    .pd-doc__btn { display: inline-flex; align-items: center; gap: .45rem; height: 40px; padding: 0 1rem; border-radius: 12px; background: #0A6AC9; border: 1px solid #0A6AC9; color: #fff; font-size: .82rem; font-weight: 600; transition: background-color .2s, color .2s, box-shadow .2s; }
    .pd-doc__btn i { display: flex; font-size: 13px; transition: transform .2s; }
    .pd-doc__btn:hover { background: #0857a6; box-shadow: 0 10px 20px -12px rgba(10,106,201,.7); }
    .pd-doc__btn:hover i { transform: translateY(2px); }
    .pd-doc__btn--ghost { background: #fff; color: #0A6AC9; border-color: #cfe0f3; }
    .pd-doc__btn--ghost:hover { background: #eef4fc; box-shadow: none; }
    .pd-doc__btn--ghost:hover i { transform: none; }

    /* Pratinjau Excel */
    .pd-modal { position: fixed; inset: 0; z-index: 90; display: flex; align-items: center; justify-content: center; padding: 1rem; }
    .pd-modal__backdrop { position: absolute; inset: 0; background: rgba(4,20,40,.6); -webkit-backdrop-filter: blur(4px); backdrop-filter: blur(4px); }
    .pd-modal__box { position: relative; width: 100%; max-width: 72rem; height: min(88vh, 54rem); display: flex; flex-direction: column; background: #fff; border-radius: 1.25rem; overflow: hidden; box-shadow: 0 30px 60px -20px rgba(4,20,40,.6); }
    .pd-modal__head { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 1rem 1.25rem; border-bottom: 1px solid #eef0f3; }
    .pd-modal__label { font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94a3b8; }
    .pd-modal__name { font-size: .95rem; font-weight: 700; color: #0f172a; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .pd-modal__actions { display: flex; align-items: center; gap: .5rem; flex-shrink: 0; }
    .pd-modal__close { width: 40px; height: 40px; border-radius: 12px; background: #f1f5f9; color: #334155; display: flex; align-items: center; justify-content: center; font-size: 18px; transition: background-color .2s; }
    .pd-modal__close:hover { background: #fee2e2; color: #dc2626; }
    .pd-modal__close i { display: flex; }
    .pd-modal__tabs { display: flex; gap: .4rem; padding: .65rem 1.25rem; overflow-x: auto; border-bottom: 1px solid #eef0f3; background: #f8fafc; }
    .pd-modal__tab { flex-shrink: 0; padding: .4rem .9rem; border-radius: 9999px; font-size: .8rem; font-weight: 600; color: #475569; background: #fff; border: 1px solid #e2e8f0; }
    .pd-modal__tab.is-active { background: #0A6AC9; border-color: #0A6AC9; color: #fff; }
    .pd-modal__body { flex: 1; overflow: auto; background: #fff; }
    .pd-modal__state { display: flex; align-items: center; justify-content: center; gap: .6rem; height: 100%; font-size: .9rem; color: #64748b; padding: 2rem; text-align: center; }
    .pd-modal__note { padding: .6rem 1.25rem; font-size: .75rem; color: #92400e; background: #fdf6e7; border-top: 1px solid #f5e6c4; }
    .pd-spin { width: 18px; height: 18px; border-radius: 9999px; border: 2px solid #cfe0f3; border-top-color: #0A6AC9; animation: pdSpin .7s linear infinite; }
    @keyframes pdSpin { to { transform: rotate(360deg); } }
    .pd-sheet table { border-collapse: collapse; font-size: .82rem; color: #1e293b; min-width: 100%; }
    .pd-sheet td, .pd-sheet th { border: 1px solid #e5e7eb; padding: .4rem .65rem; min-width: 4rem; max-width: 32rem; white-space: pre-wrap; word-break: break-word; vertical-align: top; }
    .pd-sheet tr:first-child td { position: sticky; top: 0; background: #eef4fc; font-weight: 700; color: #042c57; z-index: 1; }
    .pd-sheet tr:nth-child(even) td { background: #fafbfd; }
    .pd-sheet tr:first-child td { background: #eef4fc; }

    /* Bagikan */
    .pd-share { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; max-width: 46rem; margin: 1.25rem auto .5rem; padding: 1.1rem 1.25rem; border-radius: 1.1rem; background: linear-gradient(135deg, #f8fafc, #eef4fc); border: 1px solid #e5edf7; }
    .pd-share__title { font-size: .95rem; font-weight: 700; color: #0f172a; }
    .pd-share__sub { font-size: .78rem; color: #64748b; margin-top: .1rem; }
    .pd-share__btns { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem; }
    .pd-sh { height: 40px; min-width: 40px; padding: 0 .75rem; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; gap: .4rem; background: #fff; border: 1px solid #e2e8f0; font-size: .8rem; font-weight: 600; color: #475569; transition: transform .2s, background-color .2s, color .2s, border-color .2s, box-shadow .2s; }
    .pd-sh i { display: flex; font-size: 15px; }
    .pd-sh:hover { transform: translateY(-2px); color: #fff; box-shadow: 0 10px 20px -12px rgba(15,23,42,.5); }
    .pd-sh--wa:hover { background: #22c55e; border-color: #22c55e; }
    .pd-sh--fb:hover { background: #1877f2; border-color: #1877f2; }
    .pd-sh--x:hover { background: #0f172a; border-color: #0f172a; }
    .pd-sh--tg:hover { background: #229ed9; border-color: #229ed9; }
    .pd-sh--link:hover { background: #0A6AC9; border-color: #0A6AC9; }
    .pd-sh--link.is-copied { background: #16a34a; border-color: #16a34a; color: #fff; }

    .pd-back { display: inline-flex; align-items: center; gap: .5rem; margin-top: 1.25rem; padding: .7rem 1.1rem; border-radius: 12px; background: #fff; border: 1px solid #e2e8f0; color: #334155; font-size: .85rem; font-weight: 600; transition: border-color .2s, color .2s; }
    .pd-back i { display: flex; font-size: 12px; transition: transform .2s; }
    .pd-back:hover { border-color: #0A6AC9; color: #0A6AC9; }
    .pd-back:hover i { transform: translateX(-3px); }

    /* Sidebar */
    .pd-side { display: flex; flex-direction: column; gap: 1.5rem; }
    @media (min-width: 1024px) { .pd-side { position: sticky; top: 6.5rem; } }
    .pd-related { background: #fff; border: 1px solid #eef0f3; border-radius: 1.5rem; padding: 1.35rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .pd-related__head { display: flex; align-items: center; gap: .7rem; padding-bottom: 1rem; margin-bottom: .5rem; border-bottom: 1px solid #f1f5f9; }
    .pd-related__icon { width: 38px; height: 38px; border-radius: 12px; background: #eef4fc; color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-size: 16px; }
    .pd-related__icon i { display: flex; }
    .pd-related__head h3 { font-size: 1.05rem; font-weight: 700; color: #0f172a; }
    .pd-related__list { display: flex; flex-direction: column; }
    .pd-rel { display: flex; align-items: center; gap: .85rem; padding: .7rem .5rem; margin: 0 -.5rem; border-radius: 14px; transition: background-color .2s; }
    .pd-rel + .pd-rel { border-top: 1px dashed #eef0f3; }
    .pd-rel:hover { background: #f8fafc; }
    .pd-rel__date { width: 58px; height: 58px; flex-shrink: 0; border-radius: 14px; background: linear-gradient(160deg, #042c57, #0A6AC9); color: #fff; display: flex; flex-direction: column; align-items: center; justify-content: center; line-height: 1; border-bottom: 3px solid #d4a73a; transition: transform .25s; }
    .pd-rel__date strong { font-size: 1.25rem; font-weight: 800; }
    .pd-rel__date span { margin-top: .25rem; font-size: .6rem; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; color: rgba(255,255,255,.75); }
    .pd-rel__date i { display: flex; font-size: 18px; }
    .pd-rel:hover .pd-rel__date { transform: scale(1.05); }
    .pd-rel__title { font-size: .86rem; font-weight: 600; line-height: 1.4; color: #0f172a; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; transition: color .2s; }
    .pd-rel:hover .pd-rel__title { color: #0A6AC9; }
    .pd-rel__meta { display: inline-flex; align-items: center; gap: .3rem; margin-top: .3rem; font-size: .72rem; color: #94a3b8; }
    .pd-rel__meta i { display: flex; font-size: 10px; }
    .pd-related__empty { text-align: center; padding: 1.5rem 0; font-size: .85rem; color: #94a3b8; }
    .pd-related__all { display: flex; align-items: center; justify-content: center; gap: .5rem; margin-top: 1rem; padding: .75rem 1rem; border-radius: 12px; background: #0A6AC9; color: #fff; font-size: .85rem; font-weight: 600; transition: background-color .2s, box-shadow .2s; }
    .pd-related__all i { display: flex; font-size: 12px; transition: transform .2s; }
    .pd-related__all:hover { background: #0857a6; box-shadow: 0 12px 24px -12px rgba(10,106,201,.7); }
    .pd-related__all:hover i { transform: translateX(3px); }
</style>
@endpush

@push('scripts')
<script>
    // Pratinjau file Excel/CSV di halaman (browser tidak bisa membuka Excel secara langsung)
    function sheetPreview(url) {
        const MAX_BARIS = 500;
        let workbook = null;
        const loadLib = () => window.XLSX ? Promise.resolve() : new Promise((ok, fail) => {
            const s = document.createElement('script');
            s.src = 'https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js';
            s.onload = ok; s.onerror = fail;
            document.head.appendChild(s);
        });
        return {
            show: false, loading: false, error: '', html: '', sheets: [], active: 0, truncated: false,
            async open() {
                this.show = true;
                if (workbook) return;
                this.loading = true; this.error = '';
                try {
                    await loadLib();
                    const res = await fetch(url);
                    if (!res.ok) throw new Error();
                    workbook = XLSX.read(await res.arrayBuffer(), { type: 'array' });
                    this.sheets = workbook.SheetNames;
                    this.pick(0);
                } catch (e) {
                    this.error = 'Dokumen tidak dapat ditampilkan. Silakan unduh file untuk membukanya.';
                } finally {
                    this.loading = false;
                }
            },
            pick(i) {
                this.active = i;
                const ws = workbook.Sheets[workbook.SheetNames[i]];
                if (!ws || !ws['!ref']) { this.html = '<p class="pd-modal__state">Sheet ini kosong.</p>'; this.truncated = false; return; }
                const range = XLSX.utils.decode_range(ws['!ref']);
                this.truncated = (range.e.r - range.s.r + 1) > MAX_BARIS;
                if (this.truncated) range.e.r = range.s.r + MAX_BARIS - 1;
                const tmp = Object.assign({}, ws, { '!ref': XLSX.utils.encode_range(range) });
                this.html = XLSX.utils.sheet_to_html(tmp, { header: '', footer: '' });
            },
        }
    }

    // Bilah progres membaca
    (function () {
        const bar = document.getElementById('pdProgress');
        const art = document.getElementById('pdArticle');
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
