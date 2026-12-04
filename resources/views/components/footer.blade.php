<footer class="ft">
    @php
        $footerSettings = \App\Models\Setting::all()->pluck('value', 'key')->toArray();
        $tautan = [
            ['Beranda', route('beranda')],
            ['Artikel', route('berita.index')],
            ['Berita', route('berita.index')],
            ['Pengumuman', route('pengumuman.index')],
            ['Karir', route('karir')],
        ];
        $bidang = [
            ['Migas', route('bisnis.category', 'migas')],
            ['Agroindustri', route('bisnis.category', 'agroindustri')],
            ['Jasa & Perdagangan', route('bisnis.category', 'jasa')],
        ];
    @endphp

    <!-- Main Footer -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="ft-grid">

            <!-- Profil singkat -->
            <div>
                {{-- Baris kepala: tinggi sama dengan judul kolom lain agar isi sejajar --}}
                <div class="ft-head">
                    <a href="{{ route('beranda') }}" class="inline-flex">
                        <img src="{{ asset('logo-pema.webp') }}" alt="PT PEMA" class="ft-logo">
                    </a>
                </div>
                <p class="ft-text">
                    Badan Usaha Milik Daerah Aceh yang bergerak di bidang Migas, Agroindustri, serta Jasa &amp; Perdagangan untuk meningkatkan pembangunan dan perekonomian Aceh.
                </p>
                <div class="ft-icons">
                    <a href="{{ $footerSettings['instagram'] ?? '#' }}" target="_blank" rel="noopener" class="ft-ibtn" aria-label="Instagram">
                        <i class="fi fi-brands-instagram"></i>
                    </a>
                    <a href="https://www.tiktok.com/@ptpema" target="_blank" rel="noopener" class="ft-ibtn" aria-label="TikTok">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M16.6 5.82c-.9-.88-1.44-2.06-1.5-3.32V2h-3.4v13.4a2.59 2.59 0 1 1-1.83-2.47V9.4a5.99 5.99 0 0 0-1.17-.12A6.02 6.02 0 1 0 14.7 15.4V9.68a7.87 7.87 0 0 0 4.6 1.47V7.75c-1.01 0-2-.31-2.83-.89-.28-.2-.55-.42-.87-.85z"/></svg>
                    </a>
                    <a href="{{ $footerSettings['youtube'] ?? '#' }}" target="_blank" rel="noopener" class="ft-ibtn" aria-label="YouTube">
                        <i class="fi fi-brands-youtube"></i>
                    </a>
                </div>
            </div>

            <!-- Link umum -->
            <div>
                <div class="ft-head"><h4 class="ft-title">Link Umum</h4></div>
                <ul class="ft-list">
                    @foreach($tautan as [$label, $url])
                        <li><a href="{{ $url }}" class="ft-link">{{ $label }}</a></li>
                    @endforeach
                </ul>

                <h4 class="ft-title ft-title--sub">Sertifikasi</h4>
                <div class="ft-icons">
                    <a href="{{ asset('files/sertifikat-iso-9001-2015.pdf') }}" target="_blank" rel="noopener" class="ft-cert" aria-label="Sertifikat ISO 9001:2015" title="Lihat Sertifikat ISO 9001:2015">
                        <span class="ft-ibtn"><i class="fi fi-rs-badge-check"></i></span>
                        <span class="ft-cert__text">
                            <b>ISO 9001</b>
                            <small>Sistem Manajemen Mutu</small>
                        </span>
                    </a>
                </div>
            </div>

            <!-- Bidang usaha + aplikasi -->
            <div>
                <div class="ft-head"><h4 class="ft-title">Bidang Usaha</h4></div>
                <ul class="ft-list">
                    @foreach($bidang as [$label, $url])
                        <li><a href="{{ $url }}" class="ft-link">{{ $label }}</a></li>
                    @endforeach
                </ul>

                <h4 class="ft-title ft-title--sub">Download Aplikasi PPID</h4>
                <div class="ft-icons">
                    <a href="https://apps.apple.com/id/app/harmoni/id6754546755?l=id" target="_blank" rel="noopener" class="ft-ibtn" aria-label="App Store">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.8-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/></svg>
                    </a>
                    <a href="https://play.google.com/store/apps/details?id=com.pema.attendance_app_2&hl=id" target="_blank" rel="noopener" class="ft-ibtn" aria-label="Google Play">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M3.18 23.76c.3.17.65.19.97.07l.1-.06 11.05-6.37-2.38-2.38-9.74 8.74zM.75 1.93C.44 2.3.25 2.83.25 3.49v17.02c0 .66.19 1.19.5 1.56l.08.08 9.54-9.54v-.22L.83 1.85l-.08.08zM20.12 9.84l-2.55-1.47-2.69 2.69 2.69 2.68 2.57-1.48c.73-.42.73-1.1-.02-1.42zM3.18.24L13.92 6.6l-2.38 2.38L2.25.31c.28-.18.63-.2.93-.07z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Kontak -->
            <div>
                <div class="ft-head"><h4 class="ft-title">Kontak</h4></div>
                <ul class="ft-contact">
                    <li>
                        <span class="ft-cicon"><i class="fi fi-rs-marker"></i></span>
                        <span class="ft-ctext">{{ $footerSettings['alamat'] ?? 'Rumah Budaya, Jl. Tgk Moh. Daud Beureueh, Kec. Kuta Alam, Kota Banda Aceh 23121' }}</span>
                    </li>
                    <li>
                        <span class="ft-cicon"><i class="fi fi-rs-phone-call"></i></span>
                        <a href="tel:{{ $footerSettings['telepon'] ?? '+6265147414' }}" class="ft-ctext ft-ctext--link">{{ $footerSettings['telepon'] ?? '0651-47414' }}</a>
                    </li>
                    <li>
                        <span class="ft-cicon"><i class="fi fi-rs-envelope"></i></span>
                        <a href="mailto:{{ $footerSettings['email'] ?? 'contact@pema.co.id' }}" class="ft-ctext ft-ctext--link">{{ $footerSettings['email'] ?? 'contact@pema.co.id' }}</a>
                    </li>
                    <li>
                        <span class="ft-cicon"><i class="fi fi-rs-fax"></i></span>
                        <span class="ft-ctext">{{ $footerSettings['fax'] ?? '0651-47414' }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Bottom Bar -->
    <div class="ft-bottom">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <p class="ft-copy">&copy; {{ date('Y') }} PT Pembangunan Aceh (PEMA). All rights reserved.</p>
                <div class="ft-legal">
                    <a href="{{ route('privacy') }}">Kebijakan Privasi</a>
                    <a href="{{ route('policy') }}">Kebijakan Privasi Aplikasi</a>
                    <a href="{{ route('terms') }}">Syarat &amp; Ketentuan</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
    .ft { background: #042c57; color: #fff; }
    .ft-grid { display: grid; gap: 2.5rem; grid-template-columns: 1fr; }
    @media (min-width: 768px) { .ft-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (min-width: 1024px) { .ft-grid { grid-template-columns: 1.2fr .9fr 1fr 1.2fr; gap: 3rem; } }

    /* Baris kepala setiap kolom: tinggi seragam -> baris pertama isi sejajar */
    .ft-head { height: 52px; display: flex; align-items: center; margin-bottom: 1.1rem; }
    .ft-logo { height: 52px; width: auto; filter: brightness(0) invert(1); opacity: .92; transition: opacity .2s; }
    .ft-logo:hover { opacity: 1; }
    .ft-title { font-size: .85rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #fff; position: relative; padding-bottom: .6rem; }
    .ft-title::after { content: ''; position: absolute; left: 0; bottom: 0; width: 28px; height: 3px; border-radius: 9999px; background: linear-gradient(90deg, #d4a73a, #e8bf4a); }
    .ft-head .ft-title { margin-top: auto; }
    .ft-title--sub { margin: 2rem 0 1.1rem; }

    .ft-text { padding-top: .3rem; font-size: .9rem; line-height: 1.75; color: rgba(255,255,255,.72); }

    /* Daftar tautan: jarak antarbaris seragam */
    .ft-list { display: flex; flex-direction: column; gap: .2rem; }
    .ft-link { display: inline-flex; align-items: center; gap: .6rem; padding: .3rem 0; font-size: .9rem; line-height: 1.6; color: rgba(255,255,255,.72); transition: color .2s, transform .2s; }
    .ft-link::before { content: ''; width: 5px; height: 5px; flex-shrink: 0; border-radius: 9999px; background: #e8bf4a; transition: width .25s; }
    .ft-link:hover { color: #e8bf4a; }
    .ft-link:hover::before { width: 12px; }

    /* Ikon sosial & aplikasi: ukuran sama */
    .ft-icons { display: flex; flex-wrap: wrap; gap: .6rem; margin-top: 1.5rem; }
    .ft-title--sub + .ft-icons { margin-top: 0; }
    .ft-ibtn { width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.1); color: rgba(255,255,255,.85); transition: background-color .2s, color .2s, border-color .2s; }
    .ft-ibtn i { display: flex; font-size: 17px; }
    .ft-ibtn svg { width: 18px; height: 18px; }
    .ft-ibtn:hover { background: #e8bf4a; border-color: #e8bf4a; color: #042c57; }

    /* Sertifikasi: ikon kotak sama seperti ikon sosial + keterangan */
    .ft-cert { display: inline-flex; align-items: center; gap: .75rem; }
    .ft-cert .ft-ibtn { flex-shrink: 0; }
    .ft-cert:hover .ft-ibtn { background: #e8bf4a; border-color: #e8bf4a; color: #042c57; }
    .ft-cert__text { display: flex; flex-direction: column; line-height: 1.3; }
    .ft-cert__text b { font-size: .88rem; font-weight: 600; color: #fff; transition: color .2s; }
    .ft-cert__text small { font-size: .74rem; color: rgba(255,255,255,.6); }
    .ft-cert:hover .ft-cert__text b { color: #e8bf4a; }

    /* Kontak: ikon dalam kotak seragam, teks sejajar baris pertama */
    .ft-contact { display: flex; flex-direction: column; gap: .9rem; }
    .ft-contact li { display: flex; align-items: flex-start; gap: .8rem; }
    .ft-cicon { width: 34px; height: 34px; flex-shrink: 0; border-radius: 10px; display: flex; align-items: center; justify-content: center; background: rgba(232,191,74,.12); color: #e8bf4a; font-size: 15px; }
    .ft-cicon i { display: flex; }
    .ft-ctext { padding-top: .38rem; font-size: .9rem; line-height: 1.6; color: rgba(255,255,255,.72); }
    .ft-ctext--link { transition: color .2s; }
    .ft-ctext--link:hover { color: #e8bf4a; }

    .ft-bottom { border-top: 1px solid rgba(255,255,255,.1); }
    .ft-copy { font-size: .85rem; color: rgba(255,255,255,.55); text-align: center; }
    .ft-legal { display: flex; flex-wrap: wrap; justify-content: center; gap: .5rem 1.5rem; }
    .ft-legal a { font-size: .85rem; color: rgba(255,255,255,.55); transition: color .2s; }
    .ft-legal a:hover { color: #e8bf4a; }
</style>
