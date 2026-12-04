@extends('layouts.app')

@section('title', 'Profil Perusahaan - PT PEMA')
@section('meta_description', 'Profil PT Pembangunan Aceh (PEMA) - Sambutan Direktur Utama, Sejarah Perusahaan, Visi dan Misi, serta Informasi Stakeholder.')

@push('styles')
<style>
    html { scroll-behavior: smooth; }
    .pf-section { padding: 4.5rem 0; scroll-margin-top: 90px; }
    @media (min-width: 1024px) { .pf-section { padding: 6rem 0; } }
    .pf-section--soft { background: #f6f8fb; }
    .pf-head { text-align: center; max-width: 46rem; margin: 0 auto 2.75rem; }
    .pf-eyebrow { display: inline-flex; align-items: center; gap: .45rem; padding: .3rem .8rem; border-radius: 9999px; background: #fdf6e7; color: #a7761f; font-size: .72rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
    .pf-eyebrow i { display: flex; font-size: 11px; }
    .pf-title { font-size: clamp(1.6rem, 3vw, 2.25rem); line-height: 1.25; font-weight: 700; color: #0f172a; margin-top: .85rem; }
    .pf-title span { color: #0A6AC9; }
    .pf-line { width: 56px; height: 4px; border-radius: 9999px; margin: 1rem auto 0; background: linear-gradient(90deg, #d4a73a, #e8bf4a); }

    /* Navigasi cepat di header */
    .pf-nav { display: flex; flex-wrap: wrap; gap: .5rem; margin-top: 1.75rem; }
    .pf-nav a { display: inline-flex; align-items: center; gap: .4rem; padding: .5rem .95rem; border-radius: 9999px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.16); color: rgba(255,255,255,.9); font-size: .82rem; font-weight: 600; backdrop-filter: blur(4px); transition: background-color .15s, border-color .15s, color .15s; }
    .pf-nav a i { display: flex; font-size: 12px; color: #e8bf4a; }
    .pf-nav a:hover { background: rgba(255,255,255,.2); border-color: rgba(232,191,74,.6); color: #fff; }

    /* Visi & Misi */
    .vm-wrap { max-width: 44rem; margin: 0 auto; display: flex; flex-direction: column; gap: 1.25rem; }
    .vm-card { border-radius: 1rem; padding: 1.25rem 1.5rem; }
    .vm-card--visi { box-shadow: 0 10px 22px -14px rgba(10,106,201,.55); }
    .vm-card--misi { box-shadow: 0 10px 22px -14px rgba(180,130,50,.6); }
    .vm-card__head { display: flex; align-items: center; gap: .65rem; margin-bottom: .65rem; }
    .vm-card__icon { width: 32px; height: 32px; border-radius: 9px; background: rgba(255,255,255,.2); display: flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0; }
    .vm-card__icon i { display: flex; }
    .vm-card__title { font-size: 1.05rem; font-weight: 700; letter-spacing: .01em; }
    .vm-card__text { font-size: .9rem; line-height: 1.65; color: rgba(255,255,255,.95); }
    .vm-card__list { display: flex; flex-direction: column; gap: .4rem; font-size: .875rem; line-height: 1.6; color: rgba(255,255,255,.92); }
    .vm-card__list li { display: flex; align-items: flex-start; gap: .6rem; }
    .vm-card__dot { width: 5px; height: 5px; border-radius: 9999px; background: #fff; flex-shrink: 0; margin-top: .6em; }
    @media (min-width: 768px) {
        .vm-card { padding: 1.4rem 1.75rem; }
        .vm-card__text { font-size: .95rem; }
        .vm-card__list { font-size: .9rem; }
    }
    #visi-misi .pf-title { font-size: clamp(1.35rem, 2.6vw, 1.85rem); line-height: 1.35; }

    /* Sambutan */
    .sb-grid { display: grid; gap: 2.5rem; align-items: start; max-width: 68rem; margin: 0 auto; }
    @media (min-width: 1024px) { .sb-grid { grid-template-columns: 340px minmax(0, 1fr); gap: 3.5rem; } }
    .sb-quote { position: relative; background: #fff; border: 1px solid #eef0f3; border-radius: 1.5rem; padding: 1.85rem 1.75rem 1.5rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    @media (min-width: 768px) { .sb-quote { padding: 2.1rem 2.25rem 1.6rem; } }
    .sb-quote__mark { position: absolute; top: -22px; left: 1.75rem; width: 48px; height: 48px; border-radius: 14px; background: linear-gradient(135deg, #d4a73a, #e8bf4a); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 20px; box-shadow: 0 10px 20px -10px rgba(180,130,50,.8); }
    .sb-quote__mark i { display: flex; }
    .sb-quote__body { font-size: .98rem; line-height: 1.7; color: #475569; }
    .sb-quote__body.word-content > * + * { margin-top: .6em; }
    /* Trix menyimpan paragraf sebagai <div>teks<br><br></div>: sembunyikan <br> kedua agar tidak ada baris kosong ganda */
    .sb-quote__body br + br:last-child { display: none; }
    .sb-sign { display: flex; align-items: center; gap: .85rem; margin-top: 1.25rem; padding-top: 1rem; border-top: 1px dashed #e2e8f0; }
    .sb-sign__bar { width: 4px; height: 38px; border-radius: 4px; background: linear-gradient(180deg, #0A6AC9, #d4a73a); }
    .sb-sign b { display: block; color: #0f172a; font-size: .98rem; }
    .sb-sign span { display: block; color: #b7862e; font-size: .82rem; font-weight: 600; }

    /* Sejarah (linimasa) */
    .tl { position: relative; max-width: 50rem; margin: 0 auto; padding-left: 2.25rem; }
    .tl::before { content: ''; position: absolute; left: 13px; top: 6px; bottom: 6px; width: 2px; background: linear-gradient(180deg, #0A6AC9, #d4a73a); border-radius: 2px; opacity: .35; }
    .tl-item { position: relative; }
    .tl-item + .tl-item { margin-top: .85rem; }
    .tl-dot { position: absolute; left: -2.25rem; top: .9rem; width: 28px; height: 28px; border-radius: 9999px; background: #fff; border: 2px solid #0A6AC9; color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-size: .72rem; font-weight: 800; box-shadow: 0 0 0 5px #f6f8fb; }
    .tl-item.is-last .tl-dot { border-color: #d4a73a; background: #d4a73a; color: #fff; }
    .tl-card { background: #fff; border: 1px solid #eef0f3; border-radius: 1.1rem; padding: .9rem 1.35rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); transition: box-shadow .25s, transform .25s, border-color .25s; }
    .tl-card:hover { transform: translateX(4px); box-shadow: 0 18px 32px -22px rgba(4,44,87,.35); border-color: #dbe7f6; }
    .tl-year { display: inline-flex; padding: .2rem .65rem; border-radius: 9999px; background: #eef4fc; color: #0A6AC9; font-size: .75rem; font-weight: 700; }
    .tl-title { font-size: 1.05rem; font-weight: 700; color: #0f172a; margin-top: .5rem; }
    .tl-text { font-size: .93rem; line-height: 1.6; color: #475569; }
    .tl-title + .tl-text, .tl-year + .tl-text { margin-top: .4rem; }

    /* Pemegang saham */
    .sh-card { position: relative; max-width: 60rem; margin: 0 auto; display: grid; gap: 2rem; align-items: center; background: #fff; border: 1px solid #eef0f3; border-radius: 1.5rem; padding: 1.75rem; overflow: hidden; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    @media (min-width: 768px) { .sh-card { grid-template-columns: 240px minmax(0, 1fr); padding: 2.25rem 2.5rem; gap: 2.75rem; } }
    .sh-card::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 5px; background: linear-gradient(180deg, #0A6AC9, #d4a73a); }
    .sh-person { text-align: center; }
    .sh-photo { width: 190px; aspect-ratio: 1 / 1; margin: 0 auto; border-radius: 1.25rem; overflow: hidden; background: linear-gradient(160deg, #042c57, #0A6AC9); box-shadow: 0 0 0 6px #fdf6e7, 0 20px 36px -20px rgba(4,44,87,.5); }
    .sh-photo img { width: 100%; height: 100%; object-fit: cover; }
    .sh-photo__empty { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: rgba(255,255,255,.55); font-size: .75rem; padding: 1rem; text-align: center; }
    .sh-person b { display: block; margin-top: 1.1rem; font-size: 1rem; color: #0f172a; }
    .sh-person span { display: block; margin-top: .15rem; font-size: .82rem; color: #b7862e; font-weight: 600; }
    .sh-text { font-size: .95rem; line-height: 1.85; color: #475569; }
    .sh-text > * + * { margin-top: .85em; }

    /* Direksi & Komisaris: animasi panah tombol "Lihat Biografi" */
    @keyframes arrow-slide {
        0%   { transform: translateX(0); }
        50%  { transform: translateX(6px); }
        100% { transform: translateX(0); }
    }
    .group\/link:hover .group-hover\/link\:animate-arrow-slide { animation: arrow-slide 0.8s ease-in-out infinite; }
</style>
@endpush

@section('content')
@php
    // Ubah HTML dari editor Trix menjadi teks per baris
    $keBaris = fn ($html) => trim(html_entity_decode(strip_tags(preg_replace(['#<br\s*/?>#i', '#</(div|p|li|h[1-6])>#i'], "\n", (string) $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    $fotoTim = fn ($m) => $m->photo ? asset('storage/' . $m->photo) : null;

    $menu = collect([
        ['visi-misi',  'Visi & Misi',    'fi-rs-bullseye',  $visiMisi && ($visiMisi->title || $visiMisi->content)],
        ['sambutan',   'Sambutan',       'fi-rs-comment',   $sambutan && $sambutan->title],
        ['sejarah',    'Sejarah',        'fi-rs-time-past', $sejarah && $sejarah->content],
        ['stakeholder','Pemegang Saham', 'fi-rs-shield-check', $stakeholder && $stakeholder->content],
        ['direksi',    'Direksi',        'fi-rs-users',     $direksi && $direksi->count()],
        ['komisaris',  'Komisaris',      'fi-rs-users',     $komisaris && $komisaris->count()],
    ])->filter(fn ($m) => $m[3]);
@endphp

<!-- Page Header -->
<section class="relative pt-20 pb-16 lg:pb-20 bg-pema-800 overflow-hidden">
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-0 right-0 w-96 h-96 bg-gold-500/30 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-pema-400/20 rounded-full blur-3xl"></div>
    </div>
    <div class="absolute inset-0 opacity-[0.03]"
         style="background-image: linear-gradient(rgba(255,255,255,.1) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.1) 1px, transparent 1px); background-size: 60px 60px;">
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12">
        <div class="max-w-3xl">
            <div class="animate-fade-in-up">
                <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-white/10 backdrop-blur-sm rounded-full text-gold-400 text-sm font-medium">
                    Profil Perusahaan
                </span>
            </div>
            <h1 class="animate-fade-in-up delay-100 text-3xl sm:text-4xl lg:text-5xl font-heading font-bold text-white mt-4 mb-4">
                Profil <span class="gradient-gold">PT PEMA</span>
            </h1>
            <p class="animate-fade-in-up delay-200 text-gray-300 text-lg max-w-2xl">
                Mengenal lebih dekat PT Pembangunan Aceh (PEMA) — Badan Usaha Milik Daerah yang berkomitmen memajukan perekonomian Aceh.
            </p>
            @if($menu->count() > 1)
                <nav class="pf-nav animate-fade-in-up delay-300" aria-label="Bagian halaman profil">
                    @foreach($menu as [$id, $label, $icon])
                        <a href="#{{ $id }}"><i class="fi {{ $icon }}"></i> {{ $label }}</a>
                    @endforeach
                </nav>
            @endif
        </div>
    </div>
</section>

<!-- Visi dan Misi -->
@if($visiMisi && ($visiMisi->title || $visiMisi->content))
@php
    $visiText = preg_replace('/\s+/', ' ', $keBaris($visiMisi->title ?? ''));
    $misiItems = array_filter(explode("\n", $keBaris($visiMisi->content ?? '')), fn ($line) => trim($line));
@endphp
<section id="visi-misi" class="pf-section bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="pf-head">
            <span class="pf-eyebrow"><i class="fi fi-rs-bullseye"></i> Visi & Misi</span>
            <h2 class="font-heading pf-title">{{ $visiText ?: 'Visi dan Misi Perusahaan' }}</h2>
            <div class="pf-line"></div>
        </div>

        <div class="vm-wrap">
            @if($visiText)
            <div class="vm-card vm-card--visi bg-gradient-to-br from-pema-500 to-pema-600 text-white animate-slide-in-left">
                <div class="vm-card__head">
                    <span class="vm-card__icon"><i class="fi fi-rs-flag"></i></span>
                    <h3 class="font-heading vm-card__title">Visi</h3>
                </div>
                <p class="vm-card__text">{{ $visiText }}</p>
            </div>
            @endif

            @if(count($misiItems) > 0)
            <div class="vm-card vm-card--misi bg-gradient-to-br from-gold-500 to-gold-600 text-white animate-slide-in-right">
                <div class="vm-card__head">
                    <span class="vm-card__icon"><i class="fi fi-rs-bullseye"></i></span>
                    <h3 class="font-heading vm-card__title">Misi</h3>
                </div>
                <ul class="vm-card__list">
                    @foreach($misiItems as $misi)
                        <li><span class="vm-card__dot"></span><span>{{ trim($misi) }}</span></li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>
    </div>
</section>
@endif

<!-- Sambutan Direktur Utama -->
@if($sambutan && $sambutan->title)
@php $jabatanDirut = $keBaris($sambutan->content) ?: 'Direktur Utama'; @endphp
<section id="sambutan" class="pf-section pf-section--soft">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="pf-head">
            <span class="pf-eyebrow"><i class="fi fi-rs-comment"></i> Sambutan</span>
            <h2 class="font-heading pf-title">Sambutan <span>Direktur Utama</span></h2>
            <div class="pf-line"></div>
        </div>

        <div class="sb-grid">
            <div class="animate-slide-in-left">
                <div class="relative" style="isolation: isolate">
                    <div class="aspect-[3/4] bg-gray-300 rounded-2xl overflow-hidden relative py-4">
                        @if($sambutan->image)
                            <img src="{{ asset('storage/' . $sambutan->image) }}"
                                 alt="{{ $sambutan->title ?? 'Foto Direktur Utama' }}"
                                 class="w-full h-full object-contain rounded-xl bg-gray-50">
                        @else
                            <div class="absolute inset-0 bg-gradient-to-br from-pema-500/10 to-pema-700/20"></div>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <i class="fi fi-rs-user text-gray-300 text-6xl"></i>
                            </div>
                        @endif
                    </div>
                    <!-- Frame decoration -->
                    <div class="absolute -bottom-4 -right-4 w-full h-full border-2 border-gold-500/20 rounded-2xl -z-10"></div>
                </div>
            </div>

            <div class="animate-slide-in-right">
                <div class="sb-quote">
                    <span class="sb-quote__mark"><i class="fi fi-rs-quote-right"></i></span>
                    @if($sambutan->additional_info)
                        <div class="sb-quote__body word-content">{!! $sambutan->additional_info !!}</div>
                    @else
                        <p class="sb-quote__body">Selamat datang di website resmi PT Pembangunan Aceh (Perseroda).</p>
                    @endif
                    <div class="sb-sign">
                        <span class="sb-sign__bar"></span>
                        <div>
                            <b>{{ $sambutan->title }}</b>
                            <span>{{ $jabatanDirut }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- Sejarah -->
@if($sejarah && $sejarah->content)
@php
    // Pisahkan per paragraf (baris kosong). Paragraf yang diawali tahun (mis. "2016") ditampilkan dengan label tahun.
    $teksSejarah = $keBaris($sejarah->content);
    $timelineItems = collect(preg_split('/\n\s*\n/', $teksSejarah))->map(fn ($p) => trim($p))->filter()->values()
        ->map(function ($p) {
            $lines = array_values(array_filter(array_map('trim', explode("\n", $p)), fn ($l) => $l !== ''));
            if (count($lines) >= 2 && preg_match('/^\d{4}([\s\-–\/]+\d{4})?$/u', $lines[0])) {
                return ['year' => $lines[0], 'title' => $lines[1], 'text' => implode("\n", array_slice($lines, 2))];
            }
            return ['year' => null, 'title' => null, 'text' => implode("\n", $lines)];
        });
@endphp
@if($timelineItems->count() > 0)
<section id="sejarah" class="pf-section bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="pf-head">
            <span class="pf-eyebrow"><i class="fi fi-rs-time-past"></i> Sejarah</span>
            <h2 class="font-heading pf-title">{{ $sejarah->title ?: 'Sejarah PT PEMA' }}</h2>
            <div class="pf-line"></div>
        </div>

        <div class="tl">
            @foreach($timelineItems as $item)
                <div class="tl-item {{ $loop->last ? 'is-last' : '' }}">
                    <span class="tl-dot">{{ $loop->iteration }}</span>
                    <div class="tl-card">
                        @if($item['year'])<span class="tl-year">{{ $item['year'] }}</span>@endif
                        @if($item['title'])<h3 class="font-heading tl-title">{{ $item['title'] }}</h3>@endif
                        @if($item['text'])<p class="tl-text">{!! nl2br(e($item['text'])) !!}</p>@endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endif

<!-- Pemegang Saham -->
@if($stakeholder && $stakeholder->content)
<section id="stakeholder" class="pf-section pf-section--soft">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="pf-head">
            <span class="pf-eyebrow"><i class="fi fi-rs-shield-check"></i> Shareholder</span>
            <h2 class="font-heading pf-title">Pemegang Saham <span>PT Pembangunan Aceh (Perseroda)</span></h2>
            <div class="pf-line"></div>
        </div>

        <div class="sh-card">
            <div class="sh-person">
                <div class="sh-photo">
                    @if($stakeholder->image_left)
                        <img src="{{ asset('storage/' . $stakeholder->image_left) }}"
                             alt="{{ $stakeholder->person_name ?: ($stakeholder->title ?? 'Pemegang saham') }}" loading="lazy">
                    @else
                        <div class="sh-photo__empty">Foto belum diunggah</div>
                    @endif
                </div>
                @if($stakeholder->person_name)<b>{{ $stakeholder->person_name }}</b>@endif
                @if($stakeholder->person_position)<span>{{ $stakeholder->person_position }}</span>@endif
            </div>
            <div class="sh-text word-content">{!! $stakeholder->content !!}</div>
        </div>
    </div>
</section>
@endif

<!-- Direksi & Komisaris -->
@foreach([
    ['id' => 'direksi',   'data' => $direksi,   'eyebrow' => 'Manajemen', 'icon' => 'fi-rs-briefcase',    'judul' => 'Dewan <span>Direksi</span>'],
    ['id' => 'komisaris', 'data' => $komisaris, 'eyebrow' => 'Pengawasan', 'icon' => 'fi-rs-shield-check', 'judul' => 'Dewan <span>Komisaris</span>'],
] as $tim)
    @if($tim['data'] && $tim['data']->count() > 0)
    <section id="{{ $tim['id'] }}" class="pf-section {{ $loop->first ? 'bg-white' : 'pf-section--soft' }}">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="pf-head">
                <span class="pf-eyebrow"><i class="fi {{ $tim['icon'] }}"></i> {{ $tim['eyebrow'] }}</span>
                <h2 class="font-heading pf-title">{!! $tim['judul'] !!}</h2>
                <div class="pf-line"></div>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8 max-w-6xl mx-auto">
                @foreach($tim['data'] as $member)
                @php $src = $fotoTim($member); @endphp
                <div class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden flex flex-col">
                    <div class="aspect-[3/4] bg-gray-50 relative overflow-hidden flex-shrink-0">
                        @if($src)
                            <img src="{{ $src }}"
                                 alt="{{ $member->name }}"
                                 loading="lazy"
                                 onerror="this.nextElementSibling.style.display = ''; this.remove()"
                                 class="w-full h-full object-contain bg-gray-50 group-hover:scale-105 transition-transform duration-500">
                        @endif
                        <div @if($src) style="display: none" @endif>
                            <div class="absolute inset-0 bg-gradient-to-br from-pema-500/5 to-pema-700/10"></div>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-20 h-20 bg-pema-100 rounded-full flex items-center justify-center">
                                    <i class="fi fi-rs-user text-pema-300 text-3xl"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="p-5 flex-1 flex flex-col">
                        <h3 class="font-heading font-semibold text-gray-900">{{ $member->name }}</h3>
                        @if($member->position)
                        <p class="text-gold-500 text-sm mt-1">{{ $member->position }}</p>
                        @endif

                        <a href="{{ route('direksi.show', $member) }}"
                           class="group/link mt-auto pt-4 inline-flex items-center gap-2 px-4 py-2 bg-pema-100 text-pema-700 rounded-xl hover:bg-pema-200 transition duration-300">
                            <span class="text-sm font-medium">Lihat Biografi</span>
                            <svg class="w-4 h-4 transition-transform duration-300 group-hover/link:animate-arrow-slide"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
@endforeach

<!-- Belum ada data sama sekali -->
@unless($sambutan || $sejarah || $visiMisi || $stakeholder || ($direksi && $direksi->count() > 0) || ($komisaris && $komisaris->count() > 0))
<section class="pf-section bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-lg mx-auto">
            <div class="w-20 h-20 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                <i class="fi fi-rs-info text-gray-400 text-3xl"></i>
            </div>
            <h2 class="text-2xl font-heading font-bold text-gray-900 mb-2">Belum Ada Data</h2>
            <p class="text-gray-500">Informasi profil perusahaan belum tersedia. Silakan kembali lagi nanti.</p>
        </div>
    </div>
</section>
@endunless
@include('partials.word-content-style')
@endsection
