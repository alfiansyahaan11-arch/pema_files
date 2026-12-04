@extends('layouts.app')

@section('title', 'Hubungi Kami - PT PEMA')
@section('meta_description', 'Hubungi PT Pembangunan Aceh (PEMA) — Temukan lokasi kantor kami di Banda Aceh dan informasi kontak resmi.')

@section('content')
@php
    $alamat  = $settings['alamat']  ?: 'Rumah Budaya, Jl. Tgk Moh. Daud Beureueh, Kec. Kuta Alam, Kota Banda Aceh 23121';
    $telepon = $settings['telepon'] ?: '0651-47414';
    $email   = $settings['email']   ?: 'contact@pema.co.id';
    $fax     = $settings['fax']     ?: '0651-47414';
    $telLink = 'tel:' . preg_replace('/[^0-9+]/', '', $telepon);
    $petaUrl = 'https://www.google.com/maps/search/?api=1&query=' . urlencode('PT Pembangunan Aceh (Perseroda) Banda Aceh');
    $ppidLink = \App\Models\Setting::getValue('ppid_link', 'https://eppid.pema.co.id/');
    $sosial = array_filter([
        ['Instagram', $settings['instagram'] ?? null, 'fi fi-brands-instagram', '#e1306c'],
        ['YouTube',   $settings['youtube'] ?? null,   'fi fi-brands-youtube',   '#ff0000'],
    ], fn ($s) => ! empty($s[1]));

    $kartu = [
        ['Alamat',  Str::limit($alamat, 48), 'fi fi-rs-marker',      '#ea580c', '#fff7ed', $petaUrl,              'Petunjuk arah', true],
        ['Telepon', $telepon,                'fi fi-rs-phone-call',  '#16a34a', '#ecfdf5', $telLink,              'Telepon sekarang', false],
        ['Email',   $email,                  'fi fi-rs-envelope',    '#0A6AC9', '#eef4fc', 'mailto:' . $email,    'Kirim email', false],
        ['Fax',     $fax,                    'fi fi-rs-fax',         '#7c3aed', '#f5f3ff', null,                  'Nomor faksimili', false],
    ];
@endphp

<!-- Page Header -->
<section class="kt-hero">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="kt-crumb animate-fade-in-up" aria-label="Breadcrumb">
            <a href="{{ route('beranda') }}"><i class="fi fi-rs-home"></i> Beranda</a>
            <i class="fi fi-rs-angle-small-right"></i>
            <span>Kontak</span>
        </nav>
        <span class="kt-chip animate-fade-in-up"><i class="fi fi-rs-headset"></i> Kontak</span>
        <h1 class="font-heading kt-title animate-fade-in-up delay-100"><span>Hubungi</span> Kami</h1>
        <p class="kt-lead animate-fade-in-up delay-200">Silakan hubungi PT Pembangunan Aceh (PEMA) melalui saluran komunikasi yang tersedia di bawah ini.</p>
    </div>
</section>

<section class="kt-wrap">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Kartu kontak cepat --}}
        <div class="kt-quick">
            @foreach($kartu as [$label, $nilai, $icon, $warna, $lembut, $url, $aksi, $luar])
                @php $tag = $url ? 'a' : 'div'; @endphp
                <{{ $tag }} @if($url) href="{{ $url }}" @if($luar) target="_blank" rel="noopener" @endif @endif
                    class="kt-qcard {{ $url ? 'is-link' : '' }}" style="--c: {{ $warna }}; --cs: {{ $lembut }}; --i: {{ $loop->index }}">
                    <span class="kt-qcard__icon"><i class="{{ $icon }}"></i></span>
                    <span class="kt-qcard__label">{{ $label }}</span>
                    <span class="kt-qcard__value">{{ $nilai }}</span>
                    <span class="kt-qcard__action">
                        {{ $aksi }}
                        @if($url)<i class="fi fi-rs-arrow-right"></i>@endif
                    </span>
                </{{ $tag }}>
            @endforeach
        </div>

        {{-- Peta + info kantor --}}
        <div class="kt-head">
            <span class="kt-eyebrow"><i class="fi fi-rs-building"></i> Informasi Kontak</span>
            <h2 class="font-heading kt-h2">Kantor <span>Pusat</span></h2>
        </div>

        <div class="kt-main">
            <div class="kt-map animate-slide-in-left">
                <iframe
                    src="https://maps.google.com/maps?ll=5.556639418601494,95.32456641020168&z=16&t=m&hl=id&gl=ID&q=PT+PEMA+Banda+Aceh+Aceh&output=embed"
                    allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                    title="Lokasi Kantor PT PEMA"></iframe>
                <a href="{{ $petaUrl }}" target="_blank" rel="noopener" class="kt-map__btn">
                    <i class="fi fi-rs-marker"></i> Buka di Google Maps
                </a>
            </div>

            <div class="kt-side animate-slide-in-right">
                <div class="kt-office" x-data="{ copied: false }">
                    <div class="kt-office__top">
                        <span class="kt-office__logo"><img src="{{ asset('logo-pema.webp') }}" alt="PT PEMA"></span>
                        <div>
                            <p class="kt-office__name">PT Pembangunan Aceh (Perseroda)</p>
                            <p class="kt-office__sub">Kantor Pusat · Banda Aceh</p>
                        </div>
                    </div>

                    <ul class="kt-list">
                        <li><span class="kt-list__icon" style="--c:#ea580c;--cs:#fff7ed"><i class="fi fi-rs-marker"></i></span><div><b>Alamat</b><p>{{ $alamat }}</p></div></li>
                        <li><span class="kt-list__icon" style="--c:#16a34a;--cs:#ecfdf5"><i class="fi fi-rs-phone-call"></i></span><div><b>Telepon</b><a href="{{ $telLink }}">{{ $telepon }}</a></div></li>
                        <li><span class="kt-list__icon" style="--c:#0A6AC9;--cs:#eef4fc"><i class="fi fi-rs-envelope"></i></span><div><b>Email</b><a href="mailto:{{ $email }}">{{ $email }}</a></div></li>
                        <li><span class="kt-list__icon" style="--c:#7c3aed;--cs:#f5f3ff"><i class="fi fi-rs-fax"></i></span><div><b>Fax</b><p>{{ $fax }}</p></div></li>
                    </ul>

                    <div class="kt-office__btns">
                        <a href="{{ $petaUrl }}" target="_blank" rel="noopener" class="kt-btn kt-btn--primary"><i class="fi fi-rs-marker"></i> Petunjuk Arah</a>
                        <button type="button" class="kt-btn" :class="copied && 'is-copied'"
                                @click="navigator.clipboard.writeText(@js($alamat)).then(() => { copied = true; setTimeout(() => copied = false, 2000) })">
                            <i class="fi" :class="copied ? 'fi-rs-check' : 'fi-rs-copy'"></i>
                            <span x-text="copied ? 'Alamat tersalin' : 'Salin Alamat'">Salin Alamat</span>
                        </button>
                    </div>

                    @if(count($sosial))
                        <div class="kt-social">
                            <p class="kt-social__title">Ikuti kami</p>
                            <div class="kt-social__row">
                                @foreach($sosial as [$nama, $url, $icon, $warna])
                                    <a href="{{ $url }}" target="_blank" rel="noopener" class="kt-soc" style="--h: {{ $warna }}" aria-label="{{ $nama }}" title="{{ $nama }}"><i class="{{ $icon }}"></i></a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <a href="{{ $ppidLink }}" target="_blank" rel="noopener" class="kt-ppid">
                    <span class="kt-ppid__icon"><i class="fi fi-rs-document"></i></span>
                    <span class="min-w-0">
                        <b>Butuh informasi publik?</b>
                        <span>Ajukan permohonan melalui layanan PPID PT PEMA.</span>
                    </span>
                    <i class="fi fi-rs-arrow-up-right kt-ppid__arrow"></i>
                </a>
            </div>
        </div>
    </div>
</section>

@push('styles')
<style>
    /* Header biru polos */
    .kt-hero { padding: 8rem 0 3.5rem; background: #042c57; }
    @media (min-width: 1024px) { .kt-hero { padding: 9rem 0 4.5rem; } }
    .kt-crumb { display: flex; align-items: center; gap: .4rem; margin-bottom: 1.5rem; font-size: .82rem; color: rgba(255,255,255,.55); }
    .kt-crumb a { display: inline-flex; align-items: center; gap: .35rem; color: rgba(255,255,255,.75); transition: color .15s; }
    .kt-crumb a:hover { color: #e8bf4a; }
    .kt-crumb i { display: flex; font-size: 12px; }
    .kt-chip { display: inline-flex; align-items: center; gap: .45rem; padding: .4rem .85rem; border-radius: 9999px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.18); color: #e8bf4a; font-size: .8rem; font-weight: 600; }
    .kt-chip i { display: flex; font-size: 13px; }
    .kt-title { font-size: clamp(1.8rem, 4vw, 3rem); font-weight: 700; line-height: 1.2; color: #fff; margin-top: 1rem; }
    .kt-title span { background: linear-gradient(90deg, #e8bf4a, #f6d97a); -webkit-background-clip: text; background-clip: text; color: transparent; }
    .kt-lead { font-size: 1.05rem; line-height: 1.7; color: rgba(255,255,255,.78); margin-top: 1rem; max-width: 42rem; }

    .kt-wrap { background: #f6f8fb; padding: 3rem 0 5rem; }
    @media (min-width: 1024px) { .kt-wrap { padding: 3.5rem 0 6rem; } }

    /* Kartu kontak cepat */
    .kt-quick { display: grid; gap: 1.25rem; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); }
    .kt-qcard { position: relative; display: flex; flex-direction: column; padding: 1.4rem; background: #fff; border: 1px solid #eef0f3; border-radius: 1.4rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); transition: transform .45s cubic-bezier(.25,1,.5,1), box-shadow .45s cubic-bezier(.25,1,.5,1), border-color .3s; animation: kt-muncul .7s cubic-bezier(.25,1,.5,1) both; animation-delay: calc(var(--i, 0) * 80ms); will-change: transform; }
    .kt-qcard::after { content: ''; position: absolute; right: 0; top: 0; width: 74px; height: 74px; border-radius: 0 1.4rem 0 100%; background: var(--cs); transition: opacity .4s; pointer-events: none; }
    .kt-qcard.is-link:hover { transform: translateY(-6px); border-color: color-mix(in srgb, var(--c) 30%, #eef0f3); box-shadow: 0 28px 50px -30px color-mix(in srgb, var(--c) 60%, transparent); }
    .kt-qcard.is-link:hover::after { opacity: .7; }
    @keyframes kt-muncul { from { opacity: 0; translate: 0 16px; } to { opacity: 1; translate: 0 0; } }
    .kt-qcard__icon { position: relative; z-index: 1; width: 50px; height: 50px; border-radius: 15px; display: flex; align-items: center; justify-content: center; background: var(--cs); color: var(--c); font-size: 21px; transition: background-color .3s, color .3s; }
    .kt-qcard__icon i { display: flex; }
    .kt-qcard.is-link:hover .kt-qcard__icon { background: var(--c); color: #fff; }
    .kt-qcard__label { position: relative; z-index: 1; margin-top: 1rem; font-size: .75rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #94a3b8; }
    .kt-qcard__value { position: relative; z-index: 1; margin-top: .3rem; font-size: 1.02rem; font-weight: 700; line-height: 1.4; color: #0f172a; word-break: break-word; }
    .kt-qcard__action { position: relative; z-index: 1; display: inline-flex; align-items: center; gap: .4rem; margin-top: auto; padding-top: 1rem; font-size: .82rem; font-weight: 600; color: var(--c); }
    .kt-qcard__action i { display: flex; font-size: 11px; transition: transform .25s cubic-bezier(.25,1,.5,1); }
    .kt-qcard.is-link:hover .kt-qcard__action i { transform: translateX(4px); }
    .kt-qcard:not(.is-link) .kt-qcard__action { color: #94a3b8; }

    .kt-head { margin: 3.5rem 0 1.5rem; }
    .kt-eyebrow { display: inline-flex; align-items: center; gap: .45rem; padding: .35rem .8rem; border-radius: 9999px; background: #fdf6e7; color: #b7862e; font-size: .75rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
    .kt-eyebrow i { display: flex; font-size: 12px; }
    .kt-h2 { font-size: clamp(1.7rem, 3.2vw, 2.4rem); font-weight: 700; color: #0f172a; margin-top: .85rem; line-height: 1.2; }
    .kt-h2 span { color: #0A6AC9; }

    /* Peta + kartu kantor */
    .kt-main { display: grid; gap: 1.75rem; }
    @media (min-width: 1024px) { .kt-main { grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr); align-items: stretch; } }
    .kt-map { position: relative; min-height: 420px; padding: .6rem; background: #fff; border: 1px solid #eef0f3; border-radius: 1.75rem; box-shadow: 0 30px 60px -36px rgba(4,44,87,.45); }
    .kt-map iframe { display: block; width: 100%; height: 100%; min-height: 400px; border: 0; border-radius: 1.3rem; }
    .kt-map__btn { position: absolute; left: 1.5rem; bottom: 1.5rem; display: inline-flex; align-items: center; gap: .5rem; padding: .7rem 1.1rem; border-radius: 12px; background: #fff; color: #0A6AC9; font-size: .85rem; font-weight: 700; box-shadow: 0 14px 30px -12px rgba(15,23,42,.45); transition: background-color .2s, color .2s; }
    .kt-map__btn i { display: flex; }
    .kt-map__btn:hover { background: #0A6AC9; color: #fff; }

    .kt-side { display: flex; flex-direction: column; gap: 1.25rem; }
    .kt-office { padding: 1.5rem; background: #fff; border: 1px solid #eef0f3; border-radius: 1.75rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    @media (min-width: 1024px) { .kt-office { padding: 1.75rem; } }
    .kt-office__top { display: flex; align-items: center; gap: .9rem; padding-bottom: 1.1rem; border-bottom: 1px dashed #e8edf3; }
    .kt-office__logo { width: 52px; height: 52px; flex-shrink: 0; border-radius: 14px; display: flex; align-items: center; justify-content: center; background: #f4f8fd; border: 1px solid #e8eef6; padding: .4rem; }
    .kt-office__logo img { max-width: 100%; max-height: 100%; object-fit: contain; }
    .kt-office__name { font-size: 1rem; font-weight: 700; color: #0f172a; line-height: 1.3; }
    .kt-office__sub { font-size: .8rem; color: #94a3b8; margin-top: .15rem; }
    .kt-list { display: flex; flex-direction: column; gap: 1rem; margin-top: 1.25rem; }
    .kt-list li { display: flex; align-items: flex-start; gap: .85rem; }
    .kt-list__icon { width: 38px; height: 38px; flex-shrink: 0; border-radius: 11px; display: flex; align-items: center; justify-content: center; background: var(--cs); color: var(--c); font-size: 16px; }
    .kt-list__icon i { display: flex; }
    .kt-list b { display: block; font-size: .72rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: #94a3b8; }
    .kt-list p, .kt-list a { display: block; margin-top: .15rem; font-size: .92rem; line-height: 1.6; color: #0f172a; }
    .kt-list a { transition: color .2s; }
    .kt-list a:hover { color: #0A6AC9; }
    .kt-office__btns { display: flex; flex-wrap: wrap; gap: .6rem; margin-top: 1.5rem; }
    .kt-btn { flex: 1; min-width: 150px; display: inline-flex; align-items: center; justify-content: center; gap: .45rem; height: 46px; padding: 0 1rem; border-radius: 12px; background: #fff; border: 1px solid #e2e8f0; color: #334155; font-size: .86rem; font-weight: 600; transition: background-color .2s, color .2s, border-color .2s, box-shadow .2s; }
    .kt-btn i { display: flex; }
    .kt-btn:hover { border-color: #0A6AC9; color: #0A6AC9; }
    .kt-btn--primary { background: #0A6AC9; border-color: #0A6AC9; color: #fff; box-shadow: 0 10px 22px -12px rgba(10,106,201,.8); }
    .kt-btn--primary:hover { background: #0857a6; color: #fff; }
    .kt-btn.is-copied { background: #16a34a; border-color: #16a34a; color: #fff; }

    .kt-social { margin-top: 1.5rem; padding-top: 1.25rem; border-top: 1px dashed #e8edf3; }
    .kt-social__title { font-size: .78rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: #94a3b8; }
    .kt-social__row { display: flex; flex-wrap: wrap; gap: .5rem; margin-top: .75rem; }
    .kt-soc { width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; background: #f4f7fb; border: 1px solid #e8eef6; color: #475569; font-size: 16px; transition: background-color .2s, color .2s, border-color .2s; }
    .kt-soc i { display: flex; }
    .kt-soc:hover { background: var(--h); border-color: var(--h); color: #fff; }

    .kt-ppid { display: flex; align-items: center; gap: .9rem; padding: 1.15rem 1.25rem; border-radius: 1.4rem; background: linear-gradient(135deg, #042c57, #0A6AC9); color: #fff; box-shadow: 0 24px 44px -26px rgba(4,44,87,.8); transition: box-shadow .3s; }
    .kt-ppid:hover { box-shadow: 0 30px 50px -24px rgba(4,44,87,.9); }
    .kt-ppid__icon { width: 46px; height: 46px; flex-shrink: 0; border-radius: 14px; display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,.14); color: #e8bf4a; font-size: 19px; }
    .kt-ppid__icon i { display: flex; }
    .kt-ppid b { display: block; font-size: .95rem; }
    .kt-ppid span span, .kt-ppid > span > span { display: block; font-size: .8rem; color: rgba(255,255,255,.75); margin-top: .15rem; }
    .kt-ppid__arrow { display: flex; margin-left: auto; font-size: 14px; color: #e8bf4a; transition: transform .3s cubic-bezier(.25,1,.5,1); }
    .kt-ppid:hover .kt-ppid__arrow { transform: rotate(45deg); }
    @media (prefers-reduced-motion: reduce) { .kt-qcard { animation: none; } }
</style>
@endpush
@endsection
