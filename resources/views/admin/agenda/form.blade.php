@extends('admin.layouts.master')

@section('title', isset($agendum) ? 'Edit Agenda' : 'Tambah Agenda')
@section('page_title', isset($agendum) ? 'Edit Agenda' : 'Tambah Agenda')

@php
    $lat = old('latitude', isset($agendum) && $agendum->latitude ? $agendum->latitude : null);
    $lng = old('longitude', isset($agendum) && $agendum->longitude ? $agendum->longitude : null);
    $judulAwal = old('title', $agendum->title ?? '');
    $tanggalAwal = old('date', isset($agendum) ? $agendum->date->format('Y-m-d') : '');
    $lokasiAwal = old('location', $agendum->location ?? '');
    $deskAwal = old('description', $agendum->description ?? '');
    // old('is_published') berupa "0"/"1" -> ubah ke boolean
    $publikAwal = filter_var(old('is_published', $agendum->is_published ?? true), FILTER_VALIDATE_BOOLEAN);
@endphp

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .af i.fi { display: inline-flex; line-height: 1; }
    .af { display: flex; flex-direction: column; gap: 1.25rem; max-width: 72rem; margin: 0 auto; }

    /* Header */
    .af-hero { position: relative; overflow: hidden; isolation: isolate; display: flex; align-items: center; gap: 1rem; padding: 1.4rem 1.6rem; border-radius: 1.4rem; background: linear-gradient(135deg, #053468 0%, #042c57 55%, #031f40 100%); color: #fff; box-shadow: 0 20px 40px -26px rgba(4,44,87,.7); }
    .af-hero::before { content: ''; position: absolute; z-index: -1; right: -60px; top: 50%; width: 280px; aspect-ratio: 1; transform: translateY(-50%); background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .1; }
    .af-back { width: 42px; height: 42px; flex-shrink: 0; border-radius: 12px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.16); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 16px; transition: background-color .2s; }
    .af-back:hover { background: rgba(255,255,255,.2); }
    .af-hero__icon { width: 48px; height: 48px; flex-shrink: 0; border-radius: 14px; background: rgba(232,191,74,.16); color: #e8bf4a; display: flex; align-items: center; justify-content: center; font-size: 19px; }
    .af-hero h1 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.3rem; font-weight: 700; }
    .af-hero__sub { margin-top: .15rem; font-size: .84rem; color: rgba(255,255,255,.7); }
    @media (max-width: 640px) { .af-hero__icon { display: none; } }

    /* Tata letak */
    .af-layout { display: grid; gap: 1.25rem; align-items: start; }
    @media (min-width: 1024px) { .af-layout { grid-template-columns: minmax(0, 1fr) 340px; gap: 1.5rem; } }
    .af-form { display: flex; flex-direction: column; gap: 1.25rem; min-width: 0; }
    .af-card { background: #fff; border: 1px solid #eef0f3; border-radius: 1.3rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .af-card__head { display: flex; align-items: center; gap: .8rem; padding: 1rem 1.3rem; border-bottom: 1px solid #f1f5f9; }
    .af-card__no { width: 28px; height: 28px; flex-shrink: 0; border-radius: 9px; background: #eef4fc; color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-size: .78rem; font-weight: 700; }
    .af-card__head h3 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: .95rem; font-weight: 600; color: #0f172a; }
    .af-card__head p { font-size: .75rem; color: #94a3b8; }
    .af-card__body { padding: 1.3rem; display: grid; gap: 1.1rem; }

    /* Field */
    .af-label { display: flex; align-items: center; justify-content: space-between; gap: .5rem; margin-bottom: .45rem; font-size: .82rem; font-weight: 600; color: #334155; }
    .af-label small { font-weight: 500; color: #94a3b8; font-size: .72rem; }
    .af-req { color: #dc2626; margin-left: .15rem; }
    .af-field { position: relative; display: flex; align-items: center; }
    .af-field > i { position: absolute; left: .95rem; color: #94a3b8; font-size: 14px; pointer-events: none; transition: color .2s; }
    .af-field--top > i { top: .9rem; }
    .af-field:focus-within > i { color: #0A6AC9; }
    .af-input { width: 100%; min-height: 46px; padding: .7rem 1rem .7rem 2.65rem; border: 1.5px solid #e2e8f0; border-radius: 12px; background: #f8fafc; font-size: .88rem; color: #0f172a; outline: none; transition: border-color .2s, box-shadow .2s, background-color .2s; }
    .af-input::placeholder { color: #a0aec0; }
    .af-input:focus { border-color: #0A6AC9; background: #fff; box-shadow: 0 0 0 4px rgba(10,106,201,.1); }
    .af-input.is-invalid { border-color: #fca5a5; background: #fffafa; }
    textarea.af-input { resize: vertical; line-height: 1.6; }
    .af-hint { margin-top: .4rem; font-size: .74rem; color: #94a3b8; }
    .af-err { display: flex; align-items: center; gap: .3rem; margin-top: .4rem; font-size: .75rem; color: #dc2626; }

    /* Peta */
    .af-search { position: relative; }
    .af-suggest { position: absolute; z-index: 600; left: 0; right: 0; top: calc(100% + 6px); background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; box-shadow: 0 20px 40px -20px rgba(15,23,42,.35); max-height: 260px; overflow: auto; padding: .35rem; }
    .af-suggest button { width: 100%; display: flex; align-items: flex-start; gap: .65rem; padding: .65rem .75rem; border-radius: 10px; text-align: left; font-size: .84rem; color: #334155; transition: background-color .15s; }
    .af-suggest button:hover { background: #f1f5f9; }
    .af-suggest i { color: #0A6AC9; margin-top: .15rem; }
    .af-spin { position: absolute; right: .95rem; width: 16px; height: 16px; border-radius: 9999px; border: 2px solid #cfe0f3; border-top-color: #0A6AC9; animation: afSpin .7s linear infinite; }
    @keyframes afSpin { to { transform: rotate(360deg); } }
    .map-container { height: 300px; border-radius: 1rem; overflow: hidden; border: 1px solid #e2e8f0; }
    .leaflet-container { height: 100%; width: 100%; font-family: inherit; }
    .af-coord { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .6rem; margin-top: .75rem; padding: .7rem .9rem; border-radius: 12px; background: #f8fafc; border: 1px dashed #dbe3ee; font-size: .78rem; color: #64748b; }
    .af-coord__ok { display: inline-flex; align-items: center; gap: .4rem; color: #15803d; font-weight: 600; }
    .af-coord__val { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; color: #334155; font-weight: 500; }
    .af-coord__del { display: inline-flex; align-items: center; gap: .35rem; padding: .35rem .7rem; border-radius: 9px; color: #dc2626; font-weight: 600; transition: background-color .2s; }
    .af-coord__del:hover { background: #fef2f2; }

    /* Toggle */
    .af-toggle { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 1rem 1.1rem; border-radius: 14px; border: 1.5px solid #e2e8f0; background: #f8fafc; cursor: pointer; transition: border-color .2s, background-color .2s; }
    .af-toggle.is-on { border-color: #bbf7d0; background: #f0fdf4; }
    .af-toggle__title { font-size: .88rem; font-weight: 600; color: #0f172a; }
    .af-toggle__sub { margin-top: .1rem; font-size: .75rem; color: #64748b; }
    .af-switch { position: relative; width: 48px; height: 28px; flex-shrink: 0; border-radius: 9999px; background: #cbd5e1; transition: background-color .25s; }
    .af-switch span { position: absolute; top: 3px; left: 3px; width: 22px; height: 22px; border-radius: 9999px; background: #fff; box-shadow: 0 2px 6px rgba(0,0,0,.2); transition: transform .25s cubic-bezier(.2,.7,.2,1); }
    .af-toggle.is-on .af-switch { background: #16a34a; }
    .af-toggle.is-on .af-switch span { transform: translateX(20px); }

    /* Aksi */
    .af-actions { display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: .6rem; }
    .af-btn { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; height: 46px; padding: 0 1.4rem; border-radius: 12px; font-size: .88rem; font-weight: 600; transition: background-color .2s, filter .2s, color .2s; }
    .af-btn--ghost { background: #fff; border: 1px solid #e2e8f0; color: #475569; }
    .af-btn--ghost:hover { background: #f8fafc; color: #0f172a; }
    .af-btn--primary { background: linear-gradient(135deg, #0A6AC9, #0857a6); color: #fff; box-shadow: 0 12px 24px -12px rgba(10,106,201,.75); }
    .af-btn--primary:hover { filter: brightness(1.07); }
    @media (max-width: 640px) { .af-actions .af-btn { flex: 1; } }

    /* Pratinjau */
    .af-preview { position: sticky; top: 5.5rem; }
    .af-preview__lbl { display: flex; align-items: center; gap: .45rem; margin-bottom: .7rem; padding: 0 .25rem; font-size: .72rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: #94a3b8; }
    .af-preview__lbl span { width: 7px; height: 7px; border-radius: 9999px; background: #22c55e; animation: afPulse 1.6s ease-out infinite; }
    @keyframes afPulse { 0% { box-shadow: 0 0 0 0 rgba(34,197,94,.55); } 100% { box-shadow: 0 0 0 7px rgba(34,197,94,0); } }
    .af-pv { display: flex; gap: 1rem; padding: 1.1rem; background: #fff; border: 1px solid #eef0f3; border-radius: 1.3rem; box-shadow: 0 20px 40px -30px rgba(4,44,87,.5); transition: opacity .3s; }
    .af-pv.is-off { opacity: .55; }
    .af-pv__date { width: 72px; flex-shrink: 0; align-self: flex-start; display: flex; flex-direction: column; align-items: center; padding: .65rem .25rem; border-radius: 14px; line-height: 1; background: linear-gradient(160deg, #042c57, #0A6AC9); color: #fff; border-bottom: 3px solid #d4a73a; }
    .af-pv__date small { font-size: .62rem; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: #e8bf4a; }
    .af-pv__date strong { margin: .3rem 0; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.7rem; font-weight: 800; }
    .af-pv__date span { font-size: .62rem; font-weight: 600; text-transform: uppercase; color: rgba(255,255,255,.75); }
    .af-pv__body { flex: 1; min-width: 0; }
    .af-pv__chip { display: inline-flex; align-items: center; gap: .3rem; padding: .2rem .6rem; border-radius: 9999px; background: #eef4fc; color: #0A6AC9; font-size: .68rem; font-weight: 700; }
    .af-pv__title { margin-top: .5rem; font-family: 'Plus Jakarta Sans', sans-serif; font-size: .98rem; font-weight: 700; line-height: 1.4; color: #0f172a; word-break: break-word; }
    .af-pv__desc { margin-top: .3rem; font-size: .8rem; line-height: 1.6; color: #64748b; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .af-pv__meta { display: flex; flex-direction: column; gap: .3rem; margin-top: .7rem; padding-top: .7rem; border-top: 1px dashed #e8edf3; font-size: .74rem; color: #64748b; }
    .af-pv__meta span { display: flex; align-items: flex-start; gap: .35rem; }
    .af-pv__meta i { color: #0A6AC9; font-size: 11px; margin-top: .15rem; }
    .af-pv-status { display: flex; align-items: center; justify-content: center; gap: .4rem; margin-top: .75rem; font-size: .75rem; font-weight: 600; }
    .af-pv-status.is-on { color: #15803d; }
    .af-pv-status.is-off { color: #94a3b8; }
    .af-tips { margin-top: 1rem; padding: .9rem 1rem; border-radius: 1rem; background: #fdf6e7; border: 1px solid #f5e6c4; font-size: .76rem; line-height: 1.6; color: #92400e; }
    .af-tips strong { display: block; margin-bottom: .2rem; }
    @media (max-width: 1023px) { .af-preview { position: static; } }
</style>
@endpush

@section('content')
<div class="af" x-data="{
    latitude: {{ $lat ? $lat : 'null' }},
    longitude: {{ $lng ? $lng : 'null' }},
    title: {{ Js::from($judulAwal) }},
    date: {{ Js::from($tanggalAwal) }},
    location: {{ Js::from($lokasiAwal) }},
    description: {{ Js::from($deskAwal) }},
    isPublished: {{ Js::from($publikAwal) }},
    map: null,
    marker: null,
    searchQuery: '',
    suggestions: [],
    showSuggestions: false,
    searching: false,
    get tgl() { return this.date ? new Date(this.date + 'T00:00:00') : null; },
    fmt(opts) { return this.tgl ? this.tgl.toLocaleDateString('id-ID', opts) : '–'; },
    initMap() {
        const defaultLat = this.latitude || 5.5535;
        const defaultLng = this.longitude || 95.3205;
        this.map = L.map('map').setView([defaultLat, defaultLng], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap contributors' }).addTo(this.map);
        if (this.latitude && this.longitude) {
            this.marker = L.marker([this.latitude, this.longitude]).addTo(this.map);
        }
        this.map.on('click', (e) => this.setLocation(e.latlng.lat, e.latlng.lng));
        setTimeout(() => this.map.invalidateSize(), 100);
    },
    setLocation(lat, lng) {
        this.latitude = lat;
        this.longitude = lng;
        if (this.marker) { this.marker.setLatLng([lat, lng]); } else { this.marker = L.marker([lat, lng]).addTo(this.map); }
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
            .then(res => res.json())
            .then(data => { if (data.display_name) this.location = data.display_name; });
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
    searchLocation() {
        if (!this.searchQuery) return;
        this.searching = true;
        fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(this.searchQuery)}`)
            .then(res => res.json())
            .then(data => {
                if (data.length > 0) {
                    this.setLocation(parseFloat(data[0].lat), parseFloat(data[0].lon));
                    this.map.setView([data[0].lat, data[0].lon], 15);
                }
                this.searching = false;
                this.showSuggestions = false;
            })
            .catch(() => { this.searching = false; });
    },
    clearLocation() {
        this.latitude = null;
        this.longitude = null;
        if (this.marker) { this.map.removeLayer(this.marker); this.marker = null; }
    }
}" x-init="initMap()">

    {{-- Header --}}
    <section class="af-hero">
        <a href="{{ route('admin.agenda.index') }}" class="af-back" aria-label="Kembali"><i class="fi fi-rs-arrow-small-left"></i></a>
        <span class="af-hero__icon"><i class="fi fi-rs-calendar"></i></span>
        <div>
            <h1>{{ isset($agendum) ? 'Edit Agenda' : 'Tambah Agenda' }}</h1>
            <p class="af-hero__sub">{{ isset($agendum) ? 'Perbarui informasi agenda kegiatan' : 'Buat jadwal kegiatan baru untuk ditampilkan di website' }}</p>
        </div>
    </section>

    <div class="af-layout">
        <form action="{{ isset($agendum) ? route('admin.agenda.update', $agendum) : route('admin.agenda.store') }}" method="POST" class="af-form">
            @csrf
            @if(isset($agendum)) @method('PUT') @endif

            {{-- 1. Informasi --}}
            <section class="af-card">
                <div class="af-card__head">
                    <span class="af-card__no">1</span>
                    <div><h3>Informasi Agenda</h3><p>Nama kegiatan, tanggal, dan penjelasannya</p></div>
                </div>
                <div class="af-card__body">
                    <div>
                        <label for="title" class="af-label"><span>Judul Kegiatan<span class="af-req">*</span></span></label>
                        <div class="af-field">
                            <i class="fi fi-rs-edit"></i>
                            <input type="text" id="title" name="title" x-model="title" class="af-input @error('title') is-invalid @enderror" placeholder="Contoh: Rapat Umum Pemegang Saham 2026">
                        </div>
                        @error('title')<p class="af-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="date" class="af-label"><span>Tanggal<span class="af-req">*</span></span><small x-show="date" x-text="fmt({ weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })"></small></label>
                        <div class="af-field">
                            <i class="fi fi-rs-calendar"></i>
                            <input type="date" id="date" name="date" x-model="date" class="af-input @error('date') is-invalid @enderror">
                        </div>
                        @error('date')<p class="af-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="description" class="af-label"><span>Deskripsi</span><small><span x-text="description.length"></span>/2000 · opsional</small></label>
                        <div class="af-field af-field--top">
                            <i class="fi fi-rs-align-left"></i>
                            <textarea id="description" name="description" rows="4" maxlength="2000" x-model="description" class="af-input @error('description') is-invalid @enderror" placeholder="Jelaskan singkat tentang kegiatan ini"></textarea>
                        </div>
                        @error('description')<p class="af-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                    </div>
                </div>
            </section>

            {{-- 2. Lokasi --}}
            <section class="af-card">
                <div class="af-card__head">
                    <span class="af-card__no">2</span>
                    <div><h3>Lokasi Kegiatan</h3><p>Tulis nama tempat, lalu tandai di peta (opsional)</p></div>
                </div>
                <div class="af-card__body">
                    <div>
                        <label for="location" class="af-label"><span>Nama Lokasi<span class="af-req">*</span></span></label>
                        <div class="af-field">
                            <i class="fi fi-rs-marker"></i>
                            <input type="text" id="location" name="location" x-model="location" class="af-input @error('location') is-invalid @enderror" placeholder="Contoh: Aceh Convention Center">
                        </div>
                        <p class="af-hint">Bisa diketik manual, atau terisi otomatis saat Anda menandai titik di peta.</p>
                        @error('location')<p class="af-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="af-label"><span>Cari Lokasi di Peta</span><small>opsional</small></label>
                        <div class="af-search">
                            <div class="af-field">
                                <i class="fi fi-rs-search"></i>
                                <input type="text" x-model="searchQuery"
                                       @input.debounce.300ms="searchSuggestions()"
                                       @keydown.enter.prevent="searchLocation()"
                                       @keydown.escape="showSuggestions = false"
                                       @click.outside="showSuggestions = false"
                                       class="af-input" placeholder="Ketik alamat, contoh: Banda Aceh">
                                <span x-show="searching" x-cloak class="af-spin"></span>
                            </div>
                            <div x-show="showSuggestions && suggestions.length > 0" x-cloak class="af-suggest">
                                <template x-for="(item, index) in suggestions" :key="index">
                                    <button type="button" @click="selectSuggestion(item)">
                                        <i class="fi fi-rs-marker"></i>
                                        <span x-text="item.display_name"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="map-container"><div id="map"></div></div>
                        <div class="af-coord">
                            <template x-if="latitude && longitude">
                                <span class="af-coord__ok"><i class="fi fi-rs-check-circle"></i> Lokasi ditandai <span class="af-coord__val" x-text="latitude?.toFixed(6) + ', ' + longitude?.toFixed(6)"></span></span>
                            </template>
                            <template x-if="!(latitude && longitude)">
                                <span><i class="fi fi-rs-info"></i> Klik pada peta untuk menandai titik lokasi.</span>
                            </template>
                            <button type="button" x-show="latitude && longitude" @click="clearLocation()" class="af-coord__del"><i class="fi fi-rs-trash"></i> Hapus tanda</button>
                        </div>
                        <input type="hidden" name="latitude" :value="latitude">
                        <input type="hidden" name="longitude" :value="longitude">
                    </div>
                </div>
            </section>

            {{-- 3. Publikasi --}}
            <section class="af-card">
                <div class="af-card__head">
                    <span class="af-card__no">3</span>
                    <div><h3>Publikasi</h3><p>Atur apakah agenda langsung tampil di website</p></div>
                </div>
                <div class="af-card__body">
                    <div class="af-toggle" :class="isPublished && 'is-on'" @click="isPublished = !isPublished" role="switch" :aria-checked="isPublished.toString()" tabindex="0" @keydown.space.prevent="isPublished = !isPublished">
                        <div>
                            <p class="af-toggle__title" x-text="isPublished ? 'Publikasikan di website' : 'Simpan sebagai draft'"></p>
                            <p class="af-toggle__sub" x-text="isPublished ? 'Agenda langsung terlihat oleh pengunjung.' : 'Agenda tersimpan tapi belum tampil di website.'"></p>
                        </div>
                        <span class="af-switch"><span></span></span>
                    </div>
                    <input type="hidden" name="is_published" :value="isPublished ? 1 : 0">
                </div>
            </section>

            <div class="af-actions">
                <a href="{{ route('admin.agenda.index') }}" class="af-btn af-btn--ghost">Batal</a>
                <button type="submit" class="af-btn af-btn--primary"><i class="fi fi-rs-check"></i> {{ isset($agendum) ? 'Simpan Perubahan' : 'Simpan Agenda' }}</button>
            </div>
        </form>

        {{-- Pratinjau --}}
        <aside class="af-preview">
            <p class="af-preview__lbl"><span></span> Pratinjau di Website</p>
            <div class="af-pv" :class="!isPublished && 'is-off'">
                <div class="af-pv__date">
                    <small x-text="fmt({ weekday: 'short' })"></small>
                    <strong x-text="tgl ? String(tgl.getDate()).padStart(2, '0') : '--'"></strong>
                    <span x-text="fmt({ month: 'short', year: 'numeric' })"></span>
                </div>
                <div class="af-pv__body">
                    <span class="af-pv__chip"><i class="fi fi-rs-calendar"></i> Agenda</span>
                    <p class="af-pv__title" x-text="title || 'Judul kegiatan'"></p>
                    <p class="af-pv__desc" x-show="description" x-text="description"></p>
                    <div class="af-pv__meta">
                        <span><i class="fi fi-rs-calendar"></i> <span x-text="date ? fmt({ weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }) : 'Tanggal belum dipilih'"></span></span>
                        <span><i class="fi fi-rs-marker"></i> <span x-text="location || 'Lokasi belum diisi'"></span></span>
                    </div>
                </div>
            </div>
            <p class="af-pv-status" :class="isPublished ? 'is-on' : 'is-off'">
                <i class="fi" :class="isPublished ? 'fi-rs-check-circle' : 'fi-rs-ban'"></i>
                <span x-text="isPublished ? 'Akan tampil di website' : 'Draft — belum tampil'"></span>
            </p>
            <div class="af-tips">
                <strong>Tips</strong>
                Isi kolom bertanda <b>*</b> terlebih dahulu. Menandai titik di peta membantu pengunjung menemukan lokasi lewat tombol “Lihat Peta”.
            </div>
        </aside>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endpush
@endsection
