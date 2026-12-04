@extends('layouts.app')

@section('title', 'Karir - PT PEMA')
@section('meta_description', 'Informasi karir dan lowongan pekerjaan terbaru di PT Pembangunan Aceh (PEMA) — Bergabunglah bersama kami untuk membangun Aceh.')

@php
    $adaLink = $karirLink && $karirLink !== '#';
    $tipeLabel = ['fulltime' => 'Penuh Waktu', 'parttime' => 'Paruh Waktu', 'contract' => 'Kontrak', 'internship' => 'Magang'];
    $jobs = $activeJobs->map(function ($j) use ($tipeLabel, $karirLink, $adaLink) {
        $deadline = $j->deadline;
        $tutup = $deadline && $deadline->endOfDay()->isPast();
        $sisa = $deadline && !$tutup ? (int) today()->diffInDays($deadline) : null;
        $syarat = collect(preg_split('/\r\n|\r|\n/', strip_tags(str_replace(['<br>', '<br/>', '<br />', '</li>', '</p>', '</div>'], "\n", (string) $j->requirements))))
            ->map(fn ($s) => trim(html_entity_decode($s), " \t-•*·"))->filter()->values();
        return [
            'id' => $j->id,
            'title' => $j->title,
            'dept' => $j->department,
            'loc' => $j->location ?: 'Banda Aceh',
            'type' => $j->type,
            'typeLabel' => $tipeLabel[$j->type] ?? ucfirst((string) $j->type),
            'salary' => $j->salary_range,
            'desc' => trim(html_entity_decode(strip_tags((string) $j->description))),
            'req' => $syarat->all(),
            'deadline' => $deadline?->translatedFormat('d F Y'),
            'sisa' => $sisa,
            'tutup' => $tutup,
            'link' => $j->google_form_link ?: ($adaLink ? $karirLink : null),
            'thumb' => $j->thumbnail ? asset('storage/' . $j->thumbnail) : null,
        ];
    })->values();
    $jumlahBuka = $jobs->where('tutup', false)->count();
    $tipeAda = $jobs->pluck('type')->unique()->values();

    $manfaat = [
        ['fi-rs-briefcase', 'Profesional', 'Lingkungan kerja profesional dengan tata kelola perusahaan yang baik (GCG).'],
        ['fi-rs-graduation-cap', 'Terus Berkembang', 'Pelatihan, sertifikasi, dan kesempatan belajar langsung dari para ahli.'],
        ['fi-rs-hand-holding-heart', 'Berdampak', 'Berkontribusi langsung bagi pembangunan dan kesejahteraan masyarakat Aceh.'],
        ['fi-rs-chart-line-up', 'Jenjang Karir', 'Jalur karir yang jelas berdasarkan kinerja dan kompetensi.'],
        ['fi-rs-users-alt', 'Tim Solid', 'Bekerja bersama tim yang kolaboratif, suportif, dan beragam keahlian.'],
        ['fi-rs-shield-check', 'Kesejahteraan', 'Remunerasi yang kompetitif serta jaminan kesehatan dan ketenagakerjaan.'],
    ];
@endphp

@section('content')
{{-- ===== HERO ===== --}}
<section class="kr-hero">
    <div class="kr-hero__motif" aria-hidden="true"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="kr-hero__grid">
            <div>
                <span class="kr-chip animate-fade-in-up"><i class="fi fi-rs-rocket-lunch"></i> Karir di PEMA</span>
                <h1 class="kr-hero__title font-heading animate-fade-in-up delay-100">
                    Bangun Karirmu,<br><span class="gradient-gold">Bangun Aceh.</span>
                </h1>
                <p class="kr-hero__lead animate-fade-in-up delay-200">
                    Bergabunglah bersama PT Pembangunan Aceh (PEMA) dan jadilah bagian dari tenaga profesional yang berkomitmen memajukan perekonomian Aceh.
                </p>
                @if($jobs->count())
                    <div class="kr-hero__cta animate-fade-in-up delay-300">
                        <a href="#lowongan" class="kr-btn kr-btn--gold">Lihat Lowongan <i class="fi fi-rs-arrow-down"></i></a>
                    </div>
                @endif
            </div>

            {{-- Visual kartu melayang --}}
            <div class="kr-visual" aria-hidden="true">
                <div class="kr-float kr-float--main">
                    <span class="kr-float__icon"><i class="fi fi-rs-briefcase"></i></span>
                    <p class="kr-float__label">Posisi Terbuka</p>
                    <p class="kr-float__value">{{ $jumlahBuka ?: 'Segera' }}</p>
                    <div class="kr-float__bars"><span></span><span></span><span></span></div>
                </div>
                <div class="kr-float kr-float--a">
                    <i class="fi fi-rs-flame"></i> Migas
                </div>
                <div class="kr-float kr-float--b">
                    <i class="fi fi-rs-leaf"></i> Agroindustri
                </div>
                <div class="kr-float kr-float--c">
                    <i class="fi fi-rs-handshake"></i> Jasa &amp; Perdagangan
                </div>
                <div class="kr-ring"></div>
            </div>
        </div>
    </div>
</section>

{{-- ===== CTA ===== --}}
<section class="kr-sec kr-sec--white kr-sec--cta">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="kr-cta">
            <div class="kr-cta__motif" aria-hidden="true"></div>
            <div class="kr-cta__text">
                <span class="kr-chip"><i class="fi fi-rs-paper-plane"></i> Formulir Pendaftaran</span>
                <h2 class="font-heading">Siap menjadi bagian dari <span class="gradient-gold">PEMA?</span></h2>
                <p>Isi formulir pendaftaran untuk bergabung bersama kami. Pastikan data yang diisi sudah benar dan lengkap.</p>
            </div>
            @if($adaLink)
                <a href="{{ $karirLink }}" target="_blank" rel="noopener" class="kr-btn kr-btn--white">Isi Formulir Pendaftaran <i class="fi fi-rs-arrow-right"></i></a>
            @else
                <p class="kr-cta__na">Link pendaftaran belum tersedia.</p>
            @endif
        </div>
    </div>
</section>

{{-- ===== MENGAPA PEMA ===== --}}
<section class="kr-sec kr-sec--white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="kr-head">
            <span class="kr-eyebrow">Mengapa PEMA?</span>
            <h2 class="font-heading">Lebih dari sekadar <span>tempat bekerja</span></h2>
            <p>Kami percaya karyawan adalah aset utama. Inilah yang akan Anda dapatkan saat bergabung bersama kami.</p>
        </div>
        <div class="kr-benefits">
            @foreach($manfaat as $i => [$ikon, $judul, $teks])
                <div class="kr-card" style="--d: {{ $i * 70 }}ms">
                    <span class="kr-card__num">0{{ $i + 1 }}</span>
                    <span class="kr-card__icon"><i class="fi {{ $ikon }}"></i></span>
                    <h3 class="font-heading">{{ $judul }}</h3>
                    <p>{{ $teks }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

@if($jobs->count())
{{-- ===== LOWONGAN ===== --}}
<section id="lowongan" class="kr-sec"
         x-data="{
            tipe: 'all', buka: null, cari: '',
            items: @js($jobs->map(fn ($j) => ['type' => $j['type'], 'text' => Str::lower($j['title'] . ' ' . $j['dept'])])),
            cocok(i) { return (this.tipe === 'all' || this.tipe === i.type) && i.text.includes(this.cari.toLowerCase().trim()); }
         }">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="kr-head">
            <span class="kr-eyebrow">Peluang Karir</span>
            <h2 class="font-heading">Lowongan <span>Tersedia</span></h2>
            <p>Temukan posisi yang sesuai dengan keahlian dan minat Anda.</p>
        </div>

            <div class="kr-jobbar">
                <label class="kr-jobsearch">
                    <i class="fi fi-rs-search"></i>
                    <input type="text" x-model="cari" placeholder="Cari posisi atau divisi...">
                </label>
                <div class="kr-pills">
                    <button type="button" class="kr-pill" :class="tipe === 'all' && 'is-active'" @click="tipe = 'all'">Semua</button>
                    @foreach($tipeAda as $t)
                        <button type="button" class="kr-pill" :class="tipe === @js($t) && 'is-active'" @click="tipe = @js($t)">{{ $tipeLabel[$t] ?? ucfirst($t) }}</button>
                    @endforeach
                </div>
            </div>

            <div class="kr-jobs">
                @foreach($jobs as $job)
                    <article class="kr-job {{ $job['tutup'] ? 'is-closed' : '' }}"
                             x-show="cocok(items[{{ $loop->index }}])"
                             x-transition.opacity
                             :class="buka === {{ $job['id'] }} && 'is-open'">
                        <button type="button" class="kr-job__head" @click="buka = buka === {{ $job['id'] }} ? null : {{ $job['id'] }}" :aria-expanded="buka === {{ $job['id'] }}">
                            <span class="kr-job__logo">
                                @if($job['thumb'])<img src="{{ $job['thumb'] }}" alt="" loading="lazy">@else<i class="fi fi-rs-briefcase"></i>@endif
                            </span>
                            <span class="kr-job__main">
                                <span class="kr-job__title font-heading">{{ $job['title'] }}</span>
                                <span class="kr-job__meta">
                                    @if($job['dept'])<span><i class="fi fi-rs-building"></i> {{ $job['dept'] }}</span>@endif
                                    <span><i class="fi fi-rs-marker"></i> {{ $job['loc'] }}</span>
                                    <span class="kr-tag">{{ $job['typeLabel'] }}</span>
                                </span>
                            </span>
                            <span class="kr-job__side">
                                @if($job['tutup'])
                                    <span class="kr-dl kr-dl--closed">Ditutup</span>
                                @elseif($job['sisa'] !== null)
                                    <span class="kr-dl {{ $job['sisa'] <= 7 ? 'kr-dl--soon' : '' }}">
                                        <i class="fi fi-rs-clock"></i> {{ $job['sisa'] === 0 ? 'Hari terakhir' : $job['sisa'] . ' hari lagi' }}
                                    </span>
                                @else
                                    <span class="kr-dl"><i class="fi fi-rs-check"></i> Dibuka</span>
                                @endif
                                <span class="kr-job__toggle"><i class="fi fi-rs-angle-small-down"></i></span>
                            </span>
                        </button>

                        <div class="kr-job__panel">
                            <div class="kr-job__inner">
                                <div class="kr-job__body">
                                    @if($job['desc'])
                                        <h4>Deskripsi Pekerjaan</h4>
                                        <p class="kr-job__desc">{{ $job['desc'] }}</p>
                                    @endif
                                    @if(count($job['req']))
                                        <h4>Kualifikasi</h4>
                                        <ul class="kr-req">
                                            @foreach($job['req'] as $r)<li><i class="fi fi-rs-check"></i> {{ $r }}</li>@endforeach
                                        </ul>
                                    @endif
                                    <div class="kr-job__foot">
                                        <div class="kr-job__info">
                                            @if($job['salary'])<span><i class="fi fi-rs-wallet"></i> {{ $job['salary'] }}</span>@endif
                                            @if($job['deadline'])<span><i class="fi fi-rs-calendar"></i> Batas: {{ $job['deadline'] }}</span>@endif
                                        </div>
                                        @if($job['link'] && !$job['tutup'])
                                            <a href="{{ $job['link'] }}" target="_blank" rel="noopener" class="kr-btn kr-btn--blue">Lamar Sekarang <i class="fi fi-rs-paper-plane"></i></a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
                <p class="kr-nores" x-show="!items.some(i => cocok(i))" x-cloak>
                    Tidak ada lowongan yang cocok dengan pencarian Anda.
                </p>
            </div>
    </div>
</section>
@endif

@push('styles')
<style>
    /* Tombol */
    .kr-btn { display: inline-flex; align-items: center; justify-content: center; gap: .55rem; height: 50px; padding: 0 1.5rem; border-radius: 14px; font-size: .9rem; font-weight: 700; transition: background-color .25s, color .25s, box-shadow .25s, border-color .25s; }
    .kr-btn i { display: flex; font-size: 13px; transition: transform .25s; }
    .kr-btn:hover i { transform: translateX(3px); }
    .kr-btn--gold { background: linear-gradient(135deg, #d4a73a, #e8bf4a); color: #042c57; box-shadow: 0 14px 30px -14px rgba(232,191,74,.8); }
    .kr-btn--gold:hover { box-shadow: 0 18px 34px -12px rgba(232,191,74,.9); }
    .kr-btn--gold:hover i { transform: translateY(3px); }
    .kr-btn--ghost { color: #fff; border: 1px solid rgba(255,255,255,.3); background: rgba(255,255,255,.06); }
    .kr-btn--ghost:hover { background: rgba(255,255,255,.14); border-color: rgba(255,255,255,.5); }
    .kr-btn--blue { background: #0A6AC9; color: #fff; height: 44px; font-size: .85rem; }
    .kr-btn--blue:hover { background: #0857a6; box-shadow: 0 12px 24px -12px rgba(10,106,201,.75); }
    .kr-btn--white { background: #fff; color: #042c57; flex-shrink: 0; box-shadow: 0 14px 30px -16px rgba(0,0,0,.6); }
    .kr-btn--white:hover { background: #fdf6e7; }
    .kr-chip { display: inline-flex; align-items: center; gap: .45rem; padding: .4rem .85rem; border-radius: 9999px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.16); color: #e8bf4a; font-size: .8rem; font-weight: 600; }
    .kr-chip i { display: flex; font-size: 12px; }

    /* Hero */
    .kr-hero { position: relative; overflow: hidden; background: #042c57; padding: 8rem 0 5rem; }
    @media (min-width: 1024px) { .kr-hero { padding: 9rem 0 6rem; } }
    .kr-hero__motif { position: absolute; right: -10%; top: 0; bottom: 0; width: 60%; background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .07; pointer-events: none; }
    .kr-hero__grid { display: grid; gap: 3rem; align-items: center; }
    @media (min-width: 1024px) { .kr-hero__grid { grid-template-columns: 1.1fr .9fr; } }
    .kr-hero__title { margin-top: 1.1rem; font-size: clamp(2.2rem, 5vw, 3.6rem); font-weight: 800; line-height: 1.1; color: #fff; }
    .kr-hero__lead { margin-top: 1.25rem; max-width: 36rem; font-size: 1.05rem; line-height: 1.75; color: rgba(255,255,255,.75); }
    .kr-hero__cta { display: flex; flex-wrap: wrap; gap: .75rem; margin-top: 2rem; }

    .kr-visual { position: relative; height: 380px; display: none; }
    @media (min-width: 1024px) { .kr-visual { display: block; } }
    .kr-ring { position: absolute; left: 50%; top: 50%; width: 340px; height: 340px; margin: -170px 0 0 -170px; border-radius: 9999px; border: 1px dashed rgba(232,191,74,.35); animation: krSpin 40s linear infinite; }
    .kr-ring::before { content: ''; position: absolute; top: -6px; left: 50%; width: 12px; height: 12px; border-radius: 9999px; background: #e8bf4a; box-shadow: 0 0 16px #e8bf4a; }
    @keyframes krSpin { to { transform: rotate(360deg); } }
    .kr-float { position: absolute; z-index: 1; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.16); -webkit-backdrop-filter: blur(12px); backdrop-filter: blur(12px); color: #fff; border-radius: 1.1rem; box-shadow: 0 24px 48px -24px rgba(0,0,0,.6); animation: krFloat 6s ease-in-out infinite; }
    .kr-float--main { left: 50%; top: 50%; width: 230px; margin: -105px 0 0 -115px; padding: 1.4rem; background: #fff; color: #0f172a; border: 0; }
    .kr-float__icon { width: 46px; height: 46px; border-radius: 14px; background: linear-gradient(135deg, #042c57, #0A6AC9); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 18px; }
    .kr-float__icon i { display: flex; }
    .kr-float__label { margin-top: 1rem; font-size: .78rem; font-weight: 600; color: #64748b; }
    .kr-float__value { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 2.2rem; font-weight: 800; color: #042c57; line-height: 1.1; }
    .kr-float__bars { display: flex; gap: .35rem; margin-top: .9rem; }
    .kr-float__bars span { height: 6px; border-radius: 9999px; background: #e2e8f0; flex: 1; }
    .kr-float__bars span:first-child { background: #0A6AC9; flex: 2; }
    .kr-float__bars span:nth-child(2) { background: #e8bf4a; }
    .kr-float--a, .kr-float--b, .kr-float--c { display: inline-flex; align-items: center; gap: .5rem; padding: .7rem 1rem; font-size: .82rem; font-weight: 600; }
    .kr-float--a i, .kr-float--b i, .kr-float--c i { display: flex; color: #e8bf4a; }
    .kr-float--a { top: 6%; left: 8%; animation-delay: -1.5s; }
    .kr-float--b { top: 18%; right: 0; animation-delay: -3s; }
    .kr-float--c { bottom: 6%; left: 18%; animation-delay: -4.5s; }
    @keyframes krFloat { 0%, 100% { translate: 0 0; } 50% { translate: 0 -12px; } }

    /* Section */
    .kr-sec { background: #f6f8fb; padding: 4.5rem 0; }
    @media (min-width: 1024px) { .kr-sec { padding: 5.5rem 0; } }
    .kr-sec--white { background: #fff; }
    .kr-head { text-align: center; max-width: 40rem; margin: 0 auto 2.75rem; }
    .kr-eyebrow { display: inline-block; font-size: .78rem; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: #c99a3e; }
    .kr-head h2 { margin-top: .6rem; font-size: clamp(1.7rem, 3.2vw, 2.4rem); font-weight: 800; line-height: 1.2; color: #0f172a; }
    .kr-head h2 span { color: #0A6AC9; }
    .kr-head p { margin-top: .75rem; color: #64748b; line-height: 1.7; }

    /* Manfaat */
    .kr-benefits { display: grid; gap: 1.25rem; }
    @media (min-width: 640px) { .kr-benefits { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (min-width: 1024px) { .kr-benefits { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1.5rem; } }
    .kr-card { position: relative; padding: 1.75rem; border-radius: 1.4rem; background: #fff; border: 1px solid #eef0f3; box-shadow: 0 1px 2px rgba(16,24,40,.04); transition: transform .35s cubic-bezier(.2,.7,.2,1), box-shadow .35s, border-color .35s, background-color .35s; }
    .kr-card:hover { transform: translateY(-6px); border-color: #042c57; background: #042c57; box-shadow: 0 28px 48px -26px rgba(4,44,87,.7); }
    .kr-card__num { position: absolute; top: 1.25rem; right: 1.5rem; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 2.2rem; font-weight: 800; color: #f1f5f9; line-height: 1; transition: color .35s; }
    .kr-card:hover .kr-card__num { color: rgba(255,255,255,.08); }
    .kr-card__icon { width: 54px; height: 54px; border-radius: 16px; background: #eef4fc; color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-size: 22px; transition: background-color .35s, color .35s, transform .5s cubic-bezier(.2,.7,.2,1); }
    .kr-card__icon i { display: flex; }
    .kr-card:hover .kr-card__icon { background: #e8bf4a; color: #042c57; transform: rotate(-8deg) scale(1.06); }
    .kr-card h3 { margin-top: 1.2rem; font-size: 1.1rem; font-weight: 700; color: #0f172a; transition: color .35s; }
    .kr-card p { margin-top: .45rem; font-size: .9rem; line-height: 1.65; color: #64748b; transition: color .35s; }
    .kr-card:hover h3 { color: #fff; }
    .kr-card:hover p { color: rgba(255,255,255,.72); }

    /* Lowongan */
    .kr-jobbar { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem; margin-bottom: 1.25rem; }
    .kr-jobsearch { flex: 1; min-width: 14rem; display: flex; align-items: center; gap: .6rem; height: 48px; padding: 0 1rem; background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; transition: border-color .2s, box-shadow .2s; }
    .kr-jobsearch:focus-within { border-color: #0A6AC9; box-shadow: 0 0 0 4px rgba(10,106,201,.1); }
    .kr-jobsearch i { display: flex; color: #94a3b8; }
    .kr-jobsearch input { flex: 1; min-width: 0; border: 0; outline: none; background: transparent; font-size: .9rem; }
    .kr-jobsearch input:focus { box-shadow: none; }
    .kr-pills { display: flex; flex-wrap: wrap; gap: .4rem; }
    .kr-pill { padding: .55rem 1rem; border-radius: 9999px; background: #fff; border: 1px solid #e2e8f0; color: #475569; font-size: .82rem; font-weight: 600; transition: all .2s; }
    .kr-pill:hover { border-color: #0A6AC9; color: #0A6AC9; }
    .kr-pill.is-active { background: #042c57; border-color: #042c57; color: #fff; }

    .kr-jobs { display: flex; flex-direction: column; gap: .85rem; }
    .kr-job { background: #fff; border: 1px solid #eef0f3; border-radius: 1.25rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); transition: border-color .3s, box-shadow .3s; }
    .kr-job:hover, .kr-job.is-open { border-color: #cfe0f3; box-shadow: 0 20px 40px -28px rgba(4,44,87,.45); }
    .kr-job.is-closed { opacity: .7; }
    .kr-job__head { width: 100%; display: flex; align-items: center; gap: 1rem; padding: 1.1rem 1.25rem; text-align: left; }
    .kr-job__logo { width: 52px; height: 52px; flex-shrink: 0; border-radius: 14px; overflow: hidden; background: #eef4fc; color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .kr-job__logo img { width: 100%; height: 100%; object-fit: cover; }
    .kr-job__logo i { display: flex; }
    .kr-job__main { flex: 1; min-width: 0; }
    .kr-job__title { display: block; font-size: 1.05rem; font-weight: 700; color: #0f172a; transition: color .2s; }
    .kr-job__head:hover .kr-job__title { color: #0A6AC9; }
    .kr-job__meta { display: flex; flex-wrap: wrap; align-items: center; gap: .35rem .9rem; margin-top: .35rem; font-size: .78rem; color: #64748b; }
    .kr-job__meta > span { display: inline-flex; align-items: center; gap: .3rem; }
    .kr-job__meta i { display: flex; font-size: 11px; }
    .kr-tag { padding: .15rem .55rem; border-radius: 6px; background: #fdf6e7; color: #a16207; font-weight: 700; font-size: .7rem; }
    .kr-job__side { display: flex; align-items: center; gap: .75rem; flex-shrink: 0; }
    .kr-dl { display: inline-flex; align-items: center; gap: .3rem; padding: .3rem .7rem; border-radius: 9999px; background: #ecfdf5; color: #15803d; font-size: .72rem; font-weight: 700; }
    .kr-dl i { display: flex; font-size: 11px; }
    .kr-dl--soon { background: #fef2f2; color: #dc2626; }
    .kr-dl--closed { background: #f1f5f9; color: #64748b; }
    .kr-job__toggle { width: 36px; height: 36px; border-radius: 9999px; background: #f1f5f9; color: #334155; display: flex; align-items: center; justify-content: center; font-size: 16px; transition: transform .35s, background-color .25s, color .25s; }
    .kr-job__toggle i { display: flex; }
    .kr-job.is-open .kr-job__toggle { transform: rotate(180deg); background: #0A6AC9; color: #fff; }
    @media (max-width: 640px) { .kr-job__head { flex-wrap: wrap; } .kr-job__side { width: 100%; justify-content: space-between; padding-left: 68px; } }
    .kr-job__panel { display: grid; grid-template-rows: 0fr; transition: grid-template-rows .4s cubic-bezier(.2,.7,.2,1); }
    .kr-job.is-open .kr-job__panel { grid-template-rows: 1fr; }
    .kr-job__inner { overflow: hidden; }
    .kr-job__body { margin: 0 1.25rem 1.25rem; padding-top: 1.1rem; border-top: 1px dashed #e8edf3; }
    .kr-job__body h4 { font-size: .8rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #042c57; margin: .25rem 0 .5rem; }
    .kr-job__body h4 + * { margin-bottom: 1.1rem; }
    .kr-job__desc { font-size: .9rem; line-height: 1.75; color: #475569; white-space: pre-line; }
    .kr-req { display: grid; gap: .45rem; }
    .kr-req li { display: flex; gap: .55rem; font-size: .88rem; line-height: 1.6; color: #475569; }
    .kr-req i { display: flex; flex-shrink: 0; margin-top: .3rem; width: 18px; height: 18px; border-radius: 9999px; background: #ecfdf5; color: #16a34a; font-size: 9px; align-items: center; justify-content: center; }
    .kr-job__foot { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem; padding: 1rem; border-radius: 1rem; background: #f8fafc; }
    .kr-job__info { display: flex; flex-wrap: wrap; gap: .4rem 1.1rem; font-size: .8rem; color: #475569; font-weight: 600; }
    .kr-job__info span { display: inline-flex; align-items: center; gap: .35rem; }
    .kr-job__info i { display: flex; color: #0A6AC9; font-size: 12px; }
    .kr-nores { text-align: center; padding: 2rem; color: #94a3b8; font-size: .9rem; }

    .kr-empty { text-align: center; padding: 3.5rem 1.5rem; background: #fff; border: 1px dashed #d7e1ec; border-radius: 1.5rem; }
    .kr-empty__art { display: flex; justify-content: center; margin-bottom: 1.5rem; }
    .kr-empty__art span { position: relative; width: 84px; height: 84px; border-radius: 1.5rem; background: linear-gradient(135deg, #042c57, #0A6AC9); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 32px; animation: krFloat 5s ease-in-out infinite; box-shadow: 0 20px 40px -20px rgba(4,44,87,.7); }
    .kr-empty__art span::after { content: ''; position: absolute; inset: -10px; border-radius: 1.9rem; border: 2px dashed rgba(10,106,201,.25); }
    .kr-empty__art i { display: flex; }
    .kr-empty h3 { font-size: 1.2rem; font-weight: 700; color: #0f172a; }
    .kr-empty p { margin: .55rem auto 1.5rem; max-width: 32rem; font-size: .92rem; line-height: 1.7; color: #64748b; }

    /* CTA */
    .kr-sec--cta { padding-bottom: 0; }
    .kr-cta { position: relative; overflow: hidden; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1.5rem; padding: 2.5rem; border-radius: 1.75rem; background: #042c57; }
    @media (min-width: 1024px) { .kr-cta { padding: 3rem 3.5rem; } }
    .kr-cta__motif { position: absolute; right: -6%; top: -30%; bottom: -30%; width: 45%; background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .1; pointer-events: none; }
    .kr-cta__text { position: relative; max-width: 36rem; }
    .kr-cta h2 { margin-top: .9rem; font-size: clamp(1.5rem, 3vw, 2.1rem); font-weight: 800; line-height: 1.25; color: #fff; }
    .kr-cta p { margin-top: .6rem; color: rgba(255,255,255,.72); line-height: 1.7; }
    .kr-cta .kr-btn { position: relative; }
    .kr-cta__na { position: relative; color: rgba(255,255,255,.6); font-style: italic; font-size: .9rem; }
</style>
@endpush
@endsection
