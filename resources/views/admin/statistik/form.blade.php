@extends('admin.layouts.master')

@section('title', $item->exists ? 'Edit Statistik' : 'Tambah Statistik')
@section('page_title', $item->exists ? 'Edit Statistik' : 'Tambah Statistik')

@php
    // old('is_active') berupa string "0"/"1" -> ubah ke boolean agar "0" tidak dianggap true di JS
    $aktifAwal = filter_var(old('is_active', $item->is_active ?? true), FILTER_VALIDATE_BOOLEAN);
@endphp

@push('styles')
<style>
    .sf i.fi { display: inline-flex; line-height: 1; }
    .sf { display: flex; flex-direction: column; gap: 1.25rem; max-width: 72rem; margin: 0 auto; }

    /* Header */
    .sf-hero { position: relative; overflow: hidden; isolation: isolate; display: flex; align-items: center; gap: 1rem; padding: 1.4rem 1.6rem; border-radius: 1.4rem; background: linear-gradient(135deg, #053468 0%, #042c57 55%, #031f40 100%); color: #fff; box-shadow: 0 20px 40px -26px rgba(4,44,87,.7); }
    .sf-hero::before { content: ''; position: absolute; z-index: -1; right: -60px; top: 50%; width: 280px; aspect-ratio: 1; transform: translateY(-50%); background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .1; }
    .sf-back { width: 42px; height: 42px; flex-shrink: 0; border-radius: 12px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.16); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 16px; transition: background-color .2s; }
    .sf-back:hover { background: rgba(255,255,255,.2); }
    .sf-hero__icon { width: 48px; height: 48px; flex-shrink: 0; border-radius: 14px; background: rgba(232,191,74,.16); color: #e8bf4a; display: flex; align-items: center; justify-content: center; font-size: 19px; }
    .sf-hero h1 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.3rem; font-weight: 700; }
    .sf-hero__sub { margin-top: .15rem; font-size: .84rem; color: rgba(255,255,255,.7); }
    @media (max-width: 640px) { .sf-hero__icon { display: none; } }

    /* Tata letak */
    .sf-layout { display: grid; gap: 1.25rem; align-items: start; }
    @media (min-width: 1024px) { .sf-layout { grid-template-columns: minmax(0, 1fr) 360px; gap: 1.5rem; } }
    .sf-form { display: flex; flex-direction: column; gap: 1.25rem; min-width: 0; }

    .sf-card { background: #fff; border: 1px solid #eef0f3; border-radius: 1.3rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .sf-card__head { display: flex; align-items: center; gap: .8rem; padding: 1rem 1.3rem; border-bottom: 1px solid #f1f5f9; }
    .sf-card__no { width: 28px; height: 28px; flex-shrink: 0; border-radius: 9px; background: #eef4fc; color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-size: .78rem; font-weight: 700; }
    .sf-card__head h3 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: .95rem; font-weight: 600; color: #0f172a; }
    .sf-card__head p { font-size: .75rem; color: #94a3b8; }
    .sf-card__body { padding: 1.3rem; display: grid; gap: 1.1rem; }
    .sf-grid2 { display: grid; gap: 1.1rem; }
    @media (min-width: 640px) { .sf-grid2 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }

    /* Field */
    .sf-label { display: flex; align-items: center; justify-content: space-between; gap: .5rem; margin-bottom: .45rem; font-size: .82rem; font-weight: 600; color: #334155; }
    .sf-label small { font-weight: 500; color: #94a3b8; font-size: .72rem; }
    .sf-req { color: #dc2626; margin-left: .15rem; }
    .sf-input { width: 100%; min-height: 46px; padding: .7rem 1rem; border: 1.5px solid #e2e8f0; border-radius: 12px; background: #f8fafc; font-size: .88rem; color: #0f172a; outline: none; transition: border-color .2s, box-shadow .2s, background-color .2s; }
    .sf-input::placeholder { color: #a0aec0; }
    .sf-input:focus { border-color: #0A6AC9; background: #fff; box-shadow: 0 0 0 4px rgba(10,106,201,.1); }
    .sf-input.is-invalid { border-color: #fca5a5; background: #fffafa; }
    textarea.sf-input { resize: vertical; line-height: 1.6; }
    .sf-hint { margin-top: .4rem; font-size: .74rem; color: #94a3b8; }
    .sf-err { display: flex; align-items: center; gap: .3rem; margin-top: .4rem; font-size: .75rem; color: #dc2626; }

    /* Grup nilai: prefix | nilai | suffix */
    .sf-num { display: flex; align-items: stretch; border: 1.5px solid #e2e8f0; border-radius: 14px; background: #f8fafc; overflow: hidden; transition: border-color .2s, box-shadow .2s, background-color .2s; }
    .sf-num:focus-within { border-color: #0A6AC9; background: #fff; box-shadow: 0 0 0 4px rgba(10,106,201,.1); }
    .sf-num.is-invalid { border-color: #fca5a5; }
    .sf-num input { border: 0; background: transparent; outline: none; min-height: 54px; font-size: .9rem; color: #0f172a; }
    .sf-num input:focus { box-shadow: none; }
    .sf-num__side { width: 96px; padding: 0 .85rem; text-align: center; background: #f1f5f9 !important; color: #475569; font-weight: 600; }
    .sf-num__side::placeholder { color: #a0aec0; font-weight: 500; }
    .sf-num__main { flex: 1; min-width: 0; padding: 0 1rem; text-align: center; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.3rem !important; font-weight: 700; }
    .sf-num__lbls { display: flex; margin-top: .4rem; font-size: .7rem; color: #94a3b8; }
    .sf-num__lbls span { text-align: center; }
    .sf-num__lbls span:first-child, .sf-num__lbls span:last-child { width: 96px; }
    .sf-num__lbls span:nth-child(2) { flex: 1; }

    /* Pilihan desimal */
    .sf-seg { display: inline-flex; width: 100%; padding: .25rem; gap: .25rem; border-radius: 12px; background: #f1f5f9; }
    .sf-seg button { flex: 1; height: 38px; border-radius: 9px; font-size: .85rem; font-weight: 600; color: #64748b; transition: background-color .2s, color .2s, box-shadow .2s; }
    .sf-seg button:hover { color: #0f172a; }
    .sf-seg button.is-active { background: #fff; color: #0A6AC9; box-shadow: 0 2px 8px -2px rgba(15,23,42,.18); }

    /* Bantuan pengisian angka */
    .sf-quick { padding: .95rem 1rem; border-radius: 14px; background: #f8fafc; border: 1px dashed #d7e1ec; }
    .sf-quick__title { display: flex; align-items: center; gap: .4rem; font-size: .8rem; font-weight: 600; color: #475569; }
    .sf-quick__title i { color: #d4a73a; }
    .sf-quick__list { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .5rem; margin-top: .7rem; }
    @media (min-width: 768px) { .sf-quick__list { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
    .sf-quick__list button { display: flex; flex-direction: column; align-items: center; padding: .6rem .5rem; border-radius: 12px; background: #fff; border: 1px solid #e2e8f0; transition: border-color .2s, box-shadow .2s, background-color .2s; }
    .sf-quick__list button:hover { border-color: #0A6AC9; background: #eef4fc; box-shadow: 0 8px 18px -12px rgba(10,106,201,.6); }
    .sf-quick__list b { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1rem; font-weight: 700; color: #042c57; }
    .sf-quick__list span { font-size: .7rem; color: #94a3b8; margin-top: .1rem; }
    .sf-ico-field { position: relative; display: flex; align-items: center; }
    .sf-ico-field > i { position: absolute; left: .95rem; color: #94a3b8; font-size: 15px; pointer-events: none; transition: color .2s; }
    .sf-ico-field:focus-within > i { color: #0A6AC9; }
    .sf-ico-field .sf-input { padding-left: 2.65rem; }
    .sf-input--big { min-height: 52px; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.15rem !important; font-weight: 700; }
    .sf-hint b { color: #475569; font-weight: 600; }
    .sf-chip { display: inline-block; padding: 0 .4rem; border-radius: 6px; background: #eef4fc; color: #0A6AC9; font-weight: 600; }
    .sf-result { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .5rem; padding: .9rem 1.1rem; border-radius: 14px; background: linear-gradient(135deg, #eef4fc, #f8fafc); border: 1px solid #dbe7f5; }
    .sf-result__lbl { font-size: .8rem; font-weight: 600; color: #475569; }
    .sf-result__val { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.6rem; font-weight: 800; color: #042c57; line-height: 1.1; }
    .sf-result__suf { color: #c99a3e; }
    .sf-seg button { display: flex; flex-direction: column; align-items: center; justify-content: center; height: auto !important; padding: .4rem .2rem; line-height: 1.2; }
    .sf-seg button small { font-size: .66rem; font-weight: 500; color: #94a3b8; }
    .sf-seg button.is-active small { color: #0A6AC9; }

    /* Toggle */
    .sf-toggle { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 1rem 1.1rem; border-radius: 14px; border: 1.5px solid #e2e8f0; background: #f8fafc; cursor: pointer; transition: border-color .2s, background-color .2s; }
    .sf-toggle.is-on { border-color: #bbf7d0; background: #f0fdf4; }
    .sf-toggle__title { font-size: .88rem; font-weight: 600; color: #0f172a; }
    .sf-toggle__sub { margin-top: .1rem; font-size: .75rem; color: #64748b; }
    .sf-switch { position: relative; width: 48px; height: 28px; flex-shrink: 0; border-radius: 9999px; background: #cbd5e1; transition: background-color .25s; }
    .sf-switch span { position: absolute; top: 3px; left: 3px; width: 22px; height: 22px; border-radius: 9999px; background: #fff; box-shadow: 0 2px 6px rgba(0,0,0,.2); transition: transform .25s cubic-bezier(.2,.7,.2,1); }
    .sf-toggle.is-on .sf-switch { background: #16a34a; }
    .sf-toggle.is-on .sf-switch span { transform: translateX(20px); }

    /* Aksi */
    .sf-actions { display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: .6rem; }
    .sf-btn { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; height: 46px; padding: 0 1.4rem; border-radius: 12px; font-size: .88rem; font-weight: 600; transition: background-color .2s, box-shadow .2s, filter .2s, color .2s; }
    .sf-btn--ghost { background: #fff; border: 1px solid #e2e8f0; color: #475569; }
    .sf-btn--ghost:hover { background: #f8fafc; color: #0f172a; }
    .sf-btn--primary { background: linear-gradient(135deg, #0A6AC9, #0857a6); color: #fff; box-shadow: 0 12px 24px -12px rgba(10,106,201,.75); }
    .sf-btn--primary:hover { filter: brightness(1.07); }
    @media (max-width: 640px) { .sf-actions .sf-btn { flex: 1; } }

    /* Pratinjau */
    .sf-preview { position: sticky; top: 5.5rem; }
    .sf-preview__lbl { display: flex; align-items: center; gap: .45rem; margin-bottom: .7rem; padding: 0 .25rem; font-size: .72rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: #94a3b8; }
    .sf-preview__lbl span { width: 7px; height: 7px; border-radius: 9999px; background: #22c55e; animation: sfPulse 1.6s ease-out infinite; }
    @keyframes sfPulse { 0% { box-shadow: 0 0 0 0 rgba(34,197,94,.55); } 100% { box-shadow: 0 0 0 7px rgba(34,197,94,0); } }
    .sf-stage { position: relative; overflow: hidden; isolation: isolate; padding: 1.5rem; border-radius: 1.4rem; background: #042c57; box-shadow: 0 24px 48px -28px rgba(4,44,87,.8); }
    .sf-stage::before { content: ''; position: absolute; z-index: -1; right: -70px; bottom: -70px; width: 220px; aspect-ratio: 1; background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .08; }
    .sf-stat { padding: 1.5rem 1.4rem; border-radius: 1.2rem; background: linear-gradient(145deg, rgba(255,255,255,.14), rgba(255,255,255,.05)); border: 1px solid rgba(255,255,255,.16); color: #fff; transition: opacity .3s, filter .3s; }
    .sf-stat.is-off { opacity: .45; filter: grayscale(1); }
    .sf-stat__value { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 2.6rem; font-weight: 800; line-height: 1.05; letter-spacing: -.01em; word-break: break-word; }
    .sf-stat__value .sx-suf { color: #e8bf4a; }
    .sf-stat__bar { width: 36px; height: 3px; margin: .9rem 0 .75rem; border-radius: 9999px; background: #e8bf4a; }
    .sf-stat__label { font-size: .95rem; font-weight: 600; }
    .sf-stat__desc { margin-top: .35rem; font-size: .8rem; line-height: 1.6; color: rgba(255,255,255,.65); }
    .sf-stage__status { display: flex; align-items: center; justify-content: center; gap: .4rem; margin-top: 1rem; font-size: .75rem; font-weight: 600; }
    .sf-stage__status.is-on { color: #4ade80; }
    .sf-stage__status.is-off { color: rgba(255,255,255,.55); }
    .sf-tips { margin-top: 1rem; padding: .9rem 1rem; border-radius: 1rem; background: #fdf6e7; border: 1px solid #f5e6c4; font-size: .76rem; line-height: 1.6; color: #92400e; }
    .sf-tips strong { display: block; margin-bottom: .2rem; }
    @media (max-width: 1023px) { .sf-preview { position: static; order: -1; } }
</style>
@endpush

@section('content')
<div class="sf"
     x-data="{
        label: {{ Js::from(old('label', $item->label ?? '')) }},
        value: {{ Js::from(old('value', $item->value ?? '')) }},
        prefix: {{ Js::from(old('prefix', $item->prefix ?? '')) }},
        suffix: {{ Js::from(old('suffix', $item->suffix ?? '')) }},
        decimals: {{ Js::from((int) old('decimals', $item->decimals ?? 0)) }},
        deskripsi: {{ Js::from(old('deskripsi', $item->deskripsi ?? '')) }},
        isActive: {{ Js::from($aktifAwal) }},
        get formatted() {
            const n = parseFloat(this.value);
            if (isNaN(n)) return '0';
            return n.toLocaleString('id-ID', {
                minimumFractionDigits: parseInt(this.decimals) || 0,
                maximumFractionDigits: parseInt(this.decimals) || 0,
            });
        }
     }">

    {{-- Header --}}
    <section class="sf-hero">
        <a href="{{ route('admin.statistik.index') }}" class="sf-back" aria-label="Kembali"><i class="fi fi-rs-arrow-small-left"></i></a>
        <span class="sf-hero__icon"><i class="fi fi-rs-stats"></i></span>
        <div>
            <h1>{{ $item->exists ? 'Edit Statistik' : 'Tambah Statistik' }}</h1>
            <p class="sf-hero__sub">{{ $item->exists ? 'Perbarui angka pencapaian yang tampil di beranda' : 'Tambahkan angka pencapaian baru ke halaman beranda' }}</p>
        </div>
    </section>

    <div class="sf-layout">
        <form action="{{ $item->exists ? route('admin.statistik.update', $item) : route('admin.statistik.store') }}"
              method="POST" class="sf-form">
            @csrf
            @if ($item->exists) @method('PUT') @endif

            {{-- 1. Informasi --}}
            <section class="sf-card">
                <div class="sf-card__head">
                    <span class="sf-card__no">1</span>
                    <div><h3>Informasi Statistik</h3><p>Judul dan penjelasan yang tampil di beranda</p></div>
                </div>
                <div class="sf-card__body">
                    <div>
                        <label for="label" class="sf-label"><span>Label<span class="sf-req">*</span></span></label>
                        <input type="text" id="label" name="label" x-model="label" class="sf-input @error('label') is-invalid @enderror" placeholder="Contoh: Mitra Kerja Sama">
                        <p class="sf-hint">Judul singkat yang tampil di bawah angka.</p>
                        @error('label')<p class="sf-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="deskripsi" class="sf-label"><span>Deskripsi Singkat</span><small><span x-text="deskripsi.length"></span>/255</small></label>
                        <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="255" x-model="deskripsi" class="sf-input @error('deskripsi') is-invalid @enderror" placeholder="Contoh: Mitra dari kalangan pemerintah, BUMN, dan swasta."></textarea>
                        <p class="sf-hint">Kalimat penjelas singkat di bawah judul. Boleh dikosongkan.</p>
                        @error('deskripsi')<p class="sf-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                    </div>
                </div>
            </section>

            {{-- 2. Angka --}}
            <section class="sf-card">
                <div class="sf-card__head">
                    <span class="sf-card__no">2</span>
                    <div><h3>Angka yang Ditampilkan</h3><p>Isi angkanya, lalu tambahkan tanda di depan/belakang bila perlu</p></div>
                </div>
                <div class="sf-card__body">
                    {{-- Contoh cepat --}}
                    <div class="sf-quick">
                        <p class="sf-quick__title"><i class="fi fi-rs-bulb"></i> Tidak yakin? Klik salah satu contoh:</p>
                        <div class="sf-quick__list">
                            <button type="button" @click="prefix = ''; suffix = '+'; decimals = 0; if (!value) value = 40"><b>40+</b><span>jumlah lebih dari</span></button>
                            <button type="button" @click="prefix = ''; suffix = '%'; decimals = 0; if (!value) value = 95"><b>95%</b><span>persentase</span></button>
                            <button type="button" @click="prefix = 'Rp '; suffix = ' T'; decimals = 1; if (!value) value = 2.5"><b>Rp 2,5 T</b><span>nilai rupiah</span></button>
                            <button type="button" @click="prefix = ''; suffix = ''; decimals = 0; if (!value) value = 12"><b>12</b><span>angka biasa</span></button>
                        </div>
                    </div>

                    {{-- Angka utama --}}
                    <div>
                        <label for="value" class="sf-label"><span>Angka<span class="sf-req">*</span></span></label>
                        <div class="sf-ico-field">
                            <i class="fi fi-rs-calculator"></i>
                            <input type="number" step="0.01" id="value" name="value" x-model="value" class="sf-input sf-input--big @error('value') is-invalid @enderror" placeholder="Contoh: 40">
                        </div>
                        <p class="sf-hint">Tulis angkanya saja, tanpa titik ribuan atau tanda lain. Untuk desimal pakai titik, misalnya <b>2.5</b>.</p>
                        @error('value')<p class="sf-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                    </div>

                    {{-- Tanda depan & belakang --}}
                    <div class="sf-grid2">
                        <div>
                            <label for="prefix" class="sf-label"><span>Tanda di Depan Angka</span><small>opsional</small></label>
                            <input type="text" id="prefix" name="prefix" x-model="prefix" class="sf-input" placeholder="Contoh: Rp">
                            <p class="sf-hint">Muncul <b>sebelum</b> angka. Contoh: <b>Rp</b> → <span class="sf-chip">Rp 500</span></p>
                        </div>
                        <div>
                            <label for="suffix" class="sf-label"><span>Tanda di Belakang Angka</span><small>opsional</small></label>
                            <input type="text" id="suffix" name="suffix" x-model="suffix" class="sf-input" placeholder="Contoh: +  atau  %">
                            <p class="sf-hint">Muncul <b>setelah</b> angka. Contoh: <b>+</b> → <span class="sf-chip">40+</span>, <b>%</b> → <span class="sf-chip">95%</span></p>
                        </div>
                    </div>

                    {{-- Hasil gabungan --}}
                    <div class="sf-result">
                        <span class="sf-result__lbl">Hasilnya akan tampil:</span>
                        <span class="sf-result__val"><span x-text="prefix"></span><span x-text="formatted"></span><span class="sf-result__suf" x-text="suffix"></span></span>
                    </div>

                    <div class="sf-grid2">
                        <div>
                            <label class="sf-label"><span>Angka di Belakang Koma</span></label>
                            <div class="sf-seg">
                                @foreach([0 => '40', 1 => '40,5', 2 => '40,50', 3 => '40,500'] as $d => $contoh)
                                    <button type="button" :class="parseInt(decimals) === {{ $d }} && 'is-active'" @click="decimals = {{ $d }}">
                                        <b>{{ $d }}</b><small>{{ $contoh }}</small>
                                    </button>
                                @endforeach
                            </div>
                            <input type="hidden" name="decimals" :value="decimals">
                            <p class="sf-hint">Pilih <b>0</b> untuk angka bulat (paling sering dipakai).</p>
                        </div>
                        <div>
                            <label for="urutan" class="sf-label"><span>Urutan Tampil</span></label>
                            <div class="sf-ico-field">
                                <i class="fi fi-rs-sort-amount-down-alt"></i>
                                <input type="number" min="0" id="urutan" name="urutan" value="{{ old('urutan', $item->urutan ?? 0) }}" class="sf-input @error('urutan') is-invalid @enderror">
                            </div>
                            <p class="sf-hint">Posisi di beranda dari kiri. <b>1</b> = paling kiri / pertama.</p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- 3. Tampilan --}}
            <section class="sf-card">
                <div class="sf-card__head">
                    <span class="sf-card__no">3</span>
                    <div><h3>Status Tampil</h3><p>Atur apakah statistik ini muncul di beranda</p></div>
                </div>
                <div class="sf-card__body">
                    <div class="sf-toggle" :class="isActive && 'is-on'" @click="isActive = !isActive" role="switch" :aria-checked="isActive.toString()" tabindex="0" @keydown.space.prevent="isActive = !isActive">
                        <div>
                            <p class="sf-toggle__title" x-text="isActive ? 'Tampilkan di Beranda' : 'Disembunyikan'"></p>
                            <p class="sf-toggle__sub">Nonaktifkan untuk menyembunyikan tanpa menghapus data.</p>
                        </div>
                        <span class="sf-switch"><span></span></span>
                    </div>
                    <input type="hidden" name="is_active" :value="isActive ? 1 : 0">
                </div>
            </section>

            <div class="sf-actions">
                <a href="{{ route('admin.statistik.index') }}" class="sf-btn sf-btn--ghost">Batal</a>
                <button type="submit" class="sf-btn sf-btn--primary"><i class="fi fi-rs-check"></i> {{ $item->exists ? 'Simpan Perubahan' : 'Simpan Statistik' }}</button>
            </div>
        </form>

        {{-- Pratinjau --}}
        <aside class="sf-preview">
            <p class="sf-preview__lbl"><span></span> Pratinjau di Beranda</p>
            <div class="sf-stage">
                <div class="sf-stat" :class="!isActive && 'is-off'">
                    <p class="sf-stat__value"><span x-text="prefix"></span><span x-text="formatted"></span><span class="sx-suf" x-text="suffix"></span></p>
                    <div class="sf-stat__bar"></div>
                    <p class="sf-stat__label" x-text="label || 'Label statistik'"></p>
                    <p class="sf-stat__desc" x-text="deskripsi || 'Deskripsi singkat akan tampil di sini.'"></p>
                </div>
                <p class="sf-stage__status" :class="isActive ? 'is-on' : 'is-off'">
                    <i class="fi" :class="isActive ? 'fi-rs-check-circle' : 'fi-rs-ban'"></i>
                    <span x-text="isActive ? 'Akan tampil di beranda' : 'Tidak tampil di beranda'"></span>
                </p>
            </div>
            <div class="sf-tips">
                <strong>Tips pengisian</strong>
                Kotak biru di atas akan berubah otomatis saat Anda mengetik, sehingga Anda bisa langsung melihat hasilnya sebelum disimpan.
            </div>
        </aside>
    </div>
</div>
@endsection
