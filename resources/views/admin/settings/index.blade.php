@extends('admin.layouts.master')

@section('title', 'Pengaturan')
@section('page_title', 'Pengaturan')

@php
    $lat = old('latitude', $settings['latitude'] ?: null);
    $lng = old('longitude', $settings['longitude'] ?: null);

    $sosmed = [
        ['instagram', 'Instagram', 'fi-brands-instagram', 'https://instagram.com/pema', '#e1306c'],
        ['facebook', 'Facebook', 'fi-brands-facebook', 'https://facebook.com/pema', '#1877f2'],
        ['twitter', 'Twitter / X', 'fi-brands-twitter-alt', 'https://twitter.com/pema', '#0f172a'],
        ['youtube', 'YouTube', 'fi-brands-youtube', 'https://youtube.com/@pema', '#ff0000'],
    ];
@endphp

@push('styles')
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/3.0.0/uicons-brands/css/uicons-brands.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .st i.fi { display: inline-flex; line-height: 1; }

    /* Header */
    .st-hero { position: relative; overflow: hidden; isolation: isolate; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; padding: 1.5rem 1.75rem; border-radius: 1.4rem; background: linear-gradient(135deg, #053468 0%, #042c57 55%, #031f40 100%); color: #fff; box-shadow: 0 20px 40px -26px rgba(4,44,87,.7); }
    .st-hero::before { content: ''; position: absolute; z-index: -1; right: -50px; top: 50%; width: 260px; aspect-ratio: 1; transform: translateY(-50%); background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .1; }
    .st-hero__icon { width: 50px; height: 50px; border-radius: 15px; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.16); display: flex; align-items: center; justify-content: center; font-size: 20px; color: #e8bf4a; flex-shrink: 0; }
    .st-hero h1 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 700; }
    .st-hero p { font-size: .85rem; color: rgba(255,255,255,.7); margin-top: .15rem; }

    /* Tata letak */
    .st-layout { display: grid; gap: 1.25rem; margin-top: 1.25rem; }
    @media (min-width: 1024px) { .st-layout { grid-template-columns: 230px minmax(0, 1fr); gap: 1.5rem; align-items: start; } }
    .st-menu { display: none; }
    @media (min-width: 1024px) { .st-menu { display: block; position: sticky; top: 5.5rem; } }
    .st-menu__box { background: #fff; border: 1px solid #eef0f3; border-radius: 1.2rem; padding: .6rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .st-menu a { display: flex; align-items: center; gap: .65rem; padding: .6rem .7rem; border-radius: 11px; font-size: .84rem; font-weight: 500; color: #475569; transition: background-color .2s, color .2s; }
    .st-menu a span { width: 30px; height: 30px; border-radius: 9px; background: #f1f5f9; color: #64748b; display: flex; align-items: center; justify-content: center; font-size: 13px; transition: background-color .2s, color .2s; }
    .st-menu a:hover { background: #f8fafc; color: #0f172a; }
    .st-menu a.is-active { background: #eef4fc; color: #0A6AC9; font-weight: 600; }
    .st-menu a.is-active span { background: #0A6AC9; color: #fff; }
    .st-menu__tip { margin-top: .75rem; padding: .85rem 1rem; border-radius: 1rem; background: #fdf6e7; border: 1px solid #f5e6c4; font-size: .75rem; line-height: 1.55; color: #92400e; }

    /* Kartu bagian */
    .st-cards { display: flex; flex-direction: column; gap: 1.25rem; min-width: 0; }
    .st-card { background: #fff; border: 1px solid #eef0f3; border-radius: 1.3rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); scroll-margin-top: 5.5rem; }
    .st-card__head { display: flex; align-items: center; gap: .85rem; padding: 1.1rem 1.35rem; border-bottom: 1px solid #f1f5f9; }
    .st-card__icon { --c: #0A6AC9; --cs: #eef4fc; width: 40px; height: 40px; border-radius: 12px; background: var(--cs); color: var(--c); display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
    .st-card__head h3 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: .98rem; font-weight: 600; color: #0f172a; }
    .st-card__head p { font-size: .76rem; color: #94a3b8; margin-top: .1rem; }
    .st-card__body { padding: 1.35rem; display: grid; gap: 1.1rem; }
    .st-grid2 { display: grid; gap: 1.1rem; }
    @media (min-width: 640px) { .st-grid2 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }

    /* Field */
    .st-label { display: flex; align-items: center; gap: .4rem; margin-bottom: .45rem; font-size: .82rem; font-weight: 600; color: #334155; }
    .st-label i { color: var(--ic, #94a3b8); font-size: 13px; }
    .st-field { position: relative; display: flex; align-items: center; }
    .st-field > i { position: absolute; left: .95rem; color: #94a3b8; font-size: 14px; pointer-events: none; transition: color .2s; }
    .st-field--top > i { top: .85rem; }
    .st-input { width: 100%; min-height: 46px; padding: .7rem 1rem .7rem 2.6rem; border: 1.5px solid #e2e8f0; border-radius: 12px; background: #f8fafc; font-size: .88rem; color: #0f172a; outline: none; transition: border-color .2s, box-shadow .2s, background-color .2s; }
    .st-input::placeholder { color: #a0aec0; }
    .st-input:focus { border-color: #0A6AC9; background: #fff; box-shadow: 0 0 0 4px rgba(10,106,201,.1); }
    .st-field:focus-within > i { color: #0A6AC9; }
    .st-input.is-invalid { border-color: #fca5a5; background: #fffafa; }
    textarea.st-input { resize: vertical; line-height: 1.6; }
    .st-hint { margin-top: .4rem; font-size: .74rem; color: #94a3b8; }
    .st-err { margin-top: .4rem; font-size: .75rem; color: #dc2626; }
    .st-check { flex-shrink: 0; margin-left: .5rem; display: inline-flex; align-items: center; gap: .35rem; height: 46px; padding: 0 .9rem; border-radius: 12px; background: #eef4fc; color: #0A6AC9; font-size: .78rem; font-weight: 600; transition: background-color .2s, color .2s; }
    .st-check:hover { background: #0A6AC9; color: #fff; }

    /* Peta */
    .st-search { position: relative; }
    .st-suggest { position: absolute; z-index: 600; left: 0; right: 0; top: calc(100% + 6px); background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; box-shadow: 0 20px 40px -20px rgba(15,23,42,.35); max-height: 260px; overflow: auto; padding: .35rem; }
    .st-suggest button { width: 100%; display: flex; align-items: flex-start; gap: .65rem; padding: .65rem .75rem; border-radius: 10px; text-align: left; font-size: .84rem; color: #334155; transition: background-color .15s; }
    .st-suggest button:hover { background: #f1f5f9; }
    .st-suggest i { color: #0A6AC9; margin-top: .15rem; }
    .st-spin { position: absolute; right: .95rem; width: 16px; height: 16px; border-radius: 9999px; border: 2px solid #cfe0f3; border-top-color: #0A6AC9; animation: stSpin .7s linear infinite; }
    @keyframes stSpin { to { transform: rotate(360deg); } }
    .map-container { height: 320px; border-radius: 1rem; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: inset 0 0 0 1px rgba(255,255,255,.5); }
    .leaflet-container { height: 100%; width: 100%; font-family: inherit; }
    .st-coord { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .6rem; margin-top: .75rem; padding: .7rem .9rem; border-radius: 12px; background: #f8fafc; border: 1px dashed #dbe3ee; font-size: .78rem; color: #64748b; }
    .st-coord__ok { display: inline-flex; align-items: center; gap: .4rem; color: #15803d; font-weight: 600; }
    .st-coord__val { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; color: #334155; }
    .st-coord__del { display: inline-flex; align-items: center; gap: .35rem; padding: .35rem .7rem; border-radius: 9px; color: #dc2626; font-weight: 600; transition: background-color .2s; }
    .st-coord__del:hover { background: #fef2f2; }

    /* Sosial media */
    .st-soc .st-field > i { color: var(--ic); }

    /* Bilah simpan */
    .st-save { position: sticky; bottom: 1rem; z-index: 20; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem; padding: .85rem 1rem .85rem 1.25rem; border-radius: 1.1rem; background: rgba(255,255,255,.92); border: 1px solid #e8edf3; -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); box-shadow: 0 20px 40px -24px rgba(15,23,42,.35); }
    .st-save p { display: flex; align-items: center; gap: .45rem; font-size: .8rem; color: #64748b; }
    .st-save p i { color: #0A6AC9; }
    .st-save button { display: inline-flex; align-items: center; gap: .5rem; height: 44px; padding: 0 1.4rem; border-radius: 12px; background: linear-gradient(135deg, #0A6AC9, #0857a6); color: #fff; font-size: .86rem; font-weight: 600; box-shadow: 0 12px 24px -12px rgba(10,106,201,.75); transition: filter .2s, box-shadow .2s; }
    .st-save button:hover { filter: brightness(1.07); box-shadow: 0 16px 28px -12px rgba(10,106,201,.85); }
    @media (max-width: 640px) { .st-save p { display: none; } .st-save button { width: 100%; justify-content: center; } }
</style>
@endpush

@section('content')
<div class="st" x-data="{
    latitude: {{ $lat ? $lat : 'null' }},
    longitude: {{ $lng ? $lng : 'null' }},
    map: null,
    marker: null,
    searchQuery: '',
    suggestions: [],
    showSuggestions: false,
    searching: false,
    section: 'kontak',
    initMap() {
        const defaultLat = this.latitude || 5.5535;
        const defaultLng = this.longitude || 95.3205;
        this.map = L.map('settings-map').setView([defaultLat, defaultLng], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap contributors' }).addTo(this.map);
        if (this.latitude && this.longitude) {
            this.marker = L.marker([this.latitude, this.longitude]).addTo(this.map);
        }
        this.map.on('click', (e) => this.setLocation(e.latlng.lat, e.latlng.lng));
        setTimeout(() => this.map.invalidateSize(), 100);

        // Tandai menu aktif sesuai bagian yang sedang terlihat
        const io = new IntersectionObserver((entries) => {
            entries.forEach(en => { if (en.isIntersecting) this.section = en.target.id; });
        }, { rootMargin: '-30% 0px -60% 0px' });
        document.querySelectorAll('.st-card[id]').forEach(el => io.observe(el));
    },
    setLocation(lat, lng) {
        this.latitude = lat;
        this.longitude = lng;
        if (this.marker) { this.marker.setLatLng([lat, lng]); } else { this.marker = L.marker([lat, lng]).addTo(this.map); }
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
            .then(res => res.json())
            .then(data => { if (data.display_name) document.getElementById('alamat').value = data.display_name; });
    },
    searchSuggestions() {
        if (!this.searchQuery || this.searchQuery.length < 3) { this.suggestions = []; this.showSuggestions = false; return; }
        this.searching = true;
        fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(this.searchQuery)}&limit=5&addressdetails=1`)
            .then(res => res.json())
            .then(data => { this.suggestions = data; this.showSuggestions = data.length > 0; this.searching = false; })
            .catch(() => { this.searching = false; });
    },
    selectSuggestion(item) {
        this.setLocation(parseFloat(item.lat), parseFloat(item.lon));
        this.searchQuery = item.display_name;
        this.showSuggestions = false;
        this.suggestions = [];
        this.map.setView([item.lat, item.lon], 15);
    },
    clearLocation() {
        this.latitude = null;
        this.longitude = null;
        if (this.marker) { this.map.removeLayer(this.marker); this.marker = null; }
    }
}" x-init="initMap()">

    <section class="st-hero">
        <div class="flex items-center gap-4">
            <span class="st-hero__icon"><i class="fi fi-rs-settings"></i></span>
            <div>
                <h1>Pengaturan Website</h1>
                <p>Kelola informasi kontak, lokasi, link karir, dan sosial media yang tampil di website.</p>
            </div>
        </div>
    </section>

    <div class="st-layout">
        {{-- Menu bagian --}}
        <aside class="st-menu">
            <nav class="st-menu__box">
                <a href="#kontak" :class="section === 'kontak' && 'is-active'"><span><i class="fi fi-rs-info"></i></span> Informasi Kontak</a>
                <a href="#lokasi" :class="section === 'lokasi' && 'is-active'"><span><i class="fi fi-rs-marker"></i></span> Lokasi Perusahaan</a>
                <a href="#karir" :class="section === 'karir' && 'is-active'"><span><i class="fi fi-rs-briefcase"></i></span> Link Karir</a>
                <a href="#sosmed" :class="section === 'sosmed' && 'is-active'"><span><i class="fi fi-rs-share"></i></span> Sosial Media</a>
            </nav>
            <p class="st-menu__tip"><strong>Tips:</strong> perubahan baru tampil di website setelah Anda menekan tombol <em>Simpan Pengaturan</em>.</p>
        </aside>

        <form method="POST" action="{{ route('admin.settings.update') }}" class="st-cards">
            @csrf

            {{-- Informasi Kontak --}}
            <section id="kontak" class="st-card">
                <div class="st-card__head">
                    <span class="st-card__icon"><i class="fi fi-rs-info"></i></span>
                    <div><h3>Informasi Kontak</h3><p>Ditampilkan di halaman Kontak dan footer website</p></div>
                </div>
                <div class="st-card__body">
                    <div>
                        <label for="alamat" class="st-label">Alamat</label>
                        <div class="st-field st-field--top">
                            <i class="fi fi-rs-building"></i>
                            <textarea id="alamat" name="alamat" rows="3" class="st-input @error('alamat') is-invalid @enderror" placeholder="Alamat lengkap perusahaan">{{ old('alamat', $settings['alamat']) }}</textarea>
                        </div>
                        @error('alamat')<p class="st-err">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="email" class="st-label">Email</label>
                        <div class="st-field">
                            <i class="fi fi-rs-envelope"></i>
                            <input type="email" id="email" name="email" value="{{ old('email', $settings['email']) }}" class="st-input @error('email') is-invalid @enderror" placeholder="info@pema.co.id">
                        </div>
                        @error('email')<p class="st-err">{{ $message }}</p>@enderror
                    </div>

                    <div class="st-grid2">
                        <div>
                            <label for="telepon" class="st-label">Telepon</label>
                            <div class="st-field">
                                <i class="fi fi-rs-phone-call"></i>
                                <input type="text" id="telepon" name="telepon" value="{{ old('telepon', $settings['telepon']) }}" class="st-input @error('telepon') is-invalid @enderror" placeholder="(0651) 12345678">
                            </div>
                            @error('telepon')<p class="st-err">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="fax" class="st-label">Fax</label>
                            <div class="st-field">
                                <i class="fi fi-rs-fax"></i>
                                <input type="text" id="fax" name="fax" value="{{ old('fax', $settings['fax']) }}" class="st-input @error('fax') is-invalid @enderror" placeholder="(0651) 12345679">
                            </div>
                            @error('fax')<p class="st-err">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>
            </section>

            {{-- Lokasi --}}
            <section id="lokasi" class="st-card">
                <div class="st-card__head">
                    <span class="st-card__icon" style="--c:#16a34a; --cs:#ecfdf5"><i class="fi fi-rs-marker"></i></span>
                    <div><h3>Lokasi Perusahaan</h3><p>Titik lokasi untuk peta di halaman Kontak</p></div>
                </div>
                <div class="st-card__body">
                    <div>
                        <label class="st-label">Cari Lokasi di Peta</label>
                        <div class="st-search">
                            <div class="st-field">
                                <i class="fi fi-rs-search"></i>
                                <input type="text" x-model="searchQuery"
                                       @input.debounce.300ms="searchSuggestions()"
                                       @keydown.enter.prevent=""
                                       @keydown.escape="showSuggestions = false"
                                       @click.outside="showSuggestions = false"
                                       class="st-input" placeholder="Cari alamat (contoh: Banda Aceh)">
                                <span x-show="searching" x-cloak class="st-spin"></span>
                            </div>
                            <div x-show="showSuggestions && suggestions.length > 0" x-cloak class="st-suggest">
                                <template x-for="(item, index) in suggestions" :key="index">
                                    <button type="button" @click="selectSuggestion(item)">
                                        <i class="fi fi-rs-marker"></i>
                                        <span x-text="item.display_name"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                        <p class="st-hint">Ketik alamat untuk rekomendasi, atau klik langsung pada peta untuk menandai lokasi.</p>
                    </div>

                    <div>
                        <div class="map-container"><div id="settings-map"></div></div>
                        <div class="st-coord">
                            <template x-if="latitude && longitude">
                                <span class="st-coord__ok"><i class="fi fi-rs-check-circle"></i> Lokasi ditandai <span class="st-coord__val" x-text="latitude?.toFixed(6) + ', ' + longitude?.toFixed(6)"></span></span>
                            </template>
                            <template x-if="!(latitude && longitude)">
                                <span><i class="fi fi-rs-info"></i> Belum ada lokasi yang ditandai.</span>
                            </template>
                            <button type="button" x-show="latitude && longitude" @click="clearLocation()" class="st-coord__del">
                                <i class="fi fi-rs-trash"></i> Hapus tanda
                            </button>
                        </div>
                        <input type="hidden" name="latitude" :value="latitude">
                        <input type="hidden" name="longitude" :value="longitude">
                    </div>
                </div>
            </section>

            {{-- Karir --}}
            <section id="karir" class="st-card">
                <div class="st-card__head">
                    <span class="st-card__icon" style="--c:#c99a3e; --cs:#fdf6e7"><i class="fi fi-rs-briefcase"></i></span>
                    <div><h3>Link Pendaftaran Karir</h3><p>Dipakai tombol "Isi Formulir Pendaftaran" di halaman Karir</p></div>
                </div>
                <div class="st-card__body">
                    <div>
                        <label for="karir_link" class="st-label">Link Google Form</label>
                        <div class="st-field">
                            <i class="fi fi-rs-link"></i>
                            <input type="url" id="karir_link" name="karir_link" value="{{ old('karir_link', $settings['karir_link']) }}" class="st-input @error('karir_link') is-invalid @enderror" placeholder="https://docs.google.com/forms/d/...">
                            @if(!empty($settings['karir_link']) && $settings['karir_link'] !== '#')
                                <a href="{{ $settings['karir_link'] }}" target="_blank" rel="noopener" class="st-check"><i class="fi fi-rs-arrow-up-right"></i> Cek</a>
                            @endif
                        </div>
                        @error('karir_link')<p class="st-err">{{ $message }}</p>@enderror
                    </div>
                </div>
            </section>

            {{-- Sosial media --}}
            <section id="sosmed" class="st-card">
                <div class="st-card__head">
                    <span class="st-card__icon" style="--c:#7c3aed; --cs:#f5f3ff"><i class="fi fi-rs-share"></i></span>
                    <div><h3>Sosial Media &amp; Link</h3><p>Link sosial media dan halaman produk</p></div>
                </div>
                <div class="st-card__body">
                    <div>
                        <label for="produk_link" class="st-label"><i class="fi fi-rs-shopping-cart"></i> Link Produk (Navbar)</label>
                        <div class="st-field">
                            <i class="fi fi-rs-link"></i>
                            <input type="url" id="produk_link" name="produk_link" value="{{ old('produk_link', $settings['produk_link']) }}" class="st-input @error('produk_link') is-invalid @enderror" placeholder="https://example.com">
                            @if(!empty($settings['produk_link']) && $settings['produk_link'] !== '#')
                                <a href="{{ $settings['produk_link'] }}" target="_blank" rel="noopener" class="st-check"><i class="fi fi-rs-arrow-up-right"></i> Cek</a>
                            @endif
                        </div>
                        <p class="st-hint">Link halaman produk di navbar (dibuka di tab baru).</p>
                        @error('produk_link')<p class="st-err">{{ $message }}</p>@enderror
                    </div>

                    <div class="st-grid2 st-soc">
                        @foreach($sosmed as [$key, $label, $ikon, $contoh, $warna])
                            @php $nilai = old($key, $settings[$key]); @endphp
                            <div>
                                <label for="{{ $key }}" class="st-label" style="--ic: {{ $warna }}"><i class="fi {{ $ikon }}"></i> {{ $label }}</label>
                                <div class="st-field" style="--ic: {{ $warna }}">
                                    <i class="fi {{ $ikon }}"></i>
                                    <input type="text" id="{{ $key }}" name="{{ $key }}" value="{{ $nilai }}" class="st-input @error($key) is-invalid @enderror" placeholder="{{ $contoh }}">
                                    @if($nilai)
                                        <a href="{{ $nilai }}" target="_blank" rel="noopener" class="st-check"><i class="fi fi-rs-arrow-up-right"></i> Cek</a>
                                    @endif
                                </div>
                                @error($key)<p class="st-err">{{ $message }}</p>@enderror
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Simpan --}}
            <div class="st-save">
                <p><i class="fi fi-rs-info"></i> Pastikan data sudah benar sebelum disimpan.</p>
                <button type="submit"><i class="fi fi-rs-disk"></i> Simpan Pengaturan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endpush
@endsection
