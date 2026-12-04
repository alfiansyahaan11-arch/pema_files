@extends('admin.layouts.master')

@section('title', isset($report) ? 'Edit Laporan' : 'Tambah Laporan')
@section('page_title', isset($report) ? 'Edit Laporan' : 'Tambah Laporan')

@php
    $edit = isset($report);
    $fileLama = $edit && $report->file ? $report->file : '';
    $fileLamaUrl = $fileLama ? route('admin.laporan.file', $report) : '';
    $judulAwal = old('title', $report->title ?? '');
    $tahunAwal = old('year', $report->year ?? date('Y'));
    $deskAwal = old('description', $report->description ?? '');
    // old('is_published') berupa "0"/"1" -> ubah ke boolean
    $publikAwal = filter_var(old('is_published', $report->is_published ?? true), FILTER_VALIDATE_BOOLEAN);
@endphp

@push('styles')
<style>
    .rf i.fi { display: inline-flex; line-height: 1; }
    .rf { display: flex; flex-direction: column; gap: 1.25rem; max-width: 72rem; margin: 0 auto; }

    /* Header */
    .rf-hero { position: relative; overflow: hidden; isolation: isolate; display: flex; align-items: center; gap: 1rem; padding: 1.4rem 1.6rem; border-radius: 1.4rem; background: linear-gradient(135deg, #053468 0%, #042c57 55%, #031f40 100%); color: #fff; box-shadow: 0 20px 40px -26px rgba(4,44,87,.7); }
    .rf-hero::before { content: ''; position: absolute; z-index: -1; right: -60px; top: 50%; width: 280px; aspect-ratio: 1; transform: translateY(-50%); background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .1; }
    .rf-back { width: 42px; height: 42px; flex-shrink: 0; border-radius: 12px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.16); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 16px; transition: background-color .2s; }
    .rf-back:hover { background: rgba(255,255,255,.2); }
    .rf-hero__icon { width: 48px; height: 48px; flex-shrink: 0; border-radius: 14px; background: rgba(232,191,74,.16); color: #e8bf4a; display: flex; align-items: center; justify-content: center; font-size: 19px; }
    .rf-hero h1 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.3rem; font-weight: 700; }
    .rf-hero__sub { margin-top: .15rem; font-size: .84rem; color: rgba(255,255,255,.7); }
    @media (max-width: 640px) { .rf-hero__icon { display: none; } }

    /* Tata letak */
    .rf-layout { display: grid; gap: 1.25rem; align-items: start; }
    @media (min-width: 1024px) { .rf-layout { grid-template-columns: minmax(0, 1fr) 340px; gap: 1.5rem; } }
    .rf-form { display: flex; flex-direction: column; gap: 1.25rem; min-width: 0; }
    .rf-card { background: #fff; border: 1px solid #eef0f3; border-radius: 1.3rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .rf-card__head { display: flex; align-items: center; gap: .8rem; padding: 1rem 1.3rem; border-bottom: 1px solid #f1f5f9; }
    .rf-card__no { width: 28px; height: 28px; flex-shrink: 0; border-radius: 9px; background: #eef4fc; color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-size: .78rem; font-weight: 700; }
    .rf-card__head h3 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: .95rem; font-weight: 600; color: #0f172a; }
    .rf-card__head p { font-size: .75rem; color: #94a3b8; }
    .rf-card__body { padding: 1.3rem; display: grid; gap: 1.1rem; }
    .rf-grid2 { display: grid; gap: 1.1rem; }
    @media (min-width: 640px) { .rf-grid2 { grid-template-columns: 180px minmax(0, 1fr); } }

    /* Field */
    .rf-label { display: flex; align-items: center; justify-content: space-between; gap: .5rem; margin-bottom: .45rem; font-size: .82rem; font-weight: 600; color: #334155; }
    .rf-label small { font-weight: 500; color: #94a3b8; font-size: .72rem; }
    .rf-req { color: #dc2626; margin-left: .15rem; }
    .rf-field { position: relative; display: flex; align-items: center; }
    .rf-field > i { position: absolute; left: .95rem; color: #94a3b8; font-size: 14px; pointer-events: none; transition: color .2s; }
    .rf-field--top > i { top: .9rem; }
    .rf-field:focus-within > i { color: #0A6AC9; }
    .rf-input { width: 100%; min-height: 46px; padding: .7rem 1rem .7rem 2.65rem; border: 1.5px solid #e2e8f0; border-radius: 12px; background: #f8fafc; font-size: .88rem; color: #0f172a; outline: none; transition: border-color .2s, box-shadow .2s, background-color .2s; }
    .rf-input::placeholder { color: #a0aec0; }
    .rf-input:focus { border-color: #0A6AC9; background: #fff; box-shadow: 0 0 0 4px rgba(10,106,201,.1); }
    .rf-input.is-invalid { border-color: #fca5a5; background: #fffafa; }
    textarea.rf-input { resize: vertical; line-height: 1.6; }
    .rf-hint { margin-top: .4rem; font-size: .74rem; color: #94a3b8; }
    .rf-err { display: flex; align-items: center; gap: .3rem; margin-top: .4rem; font-size: .75rem; color: #dc2626; }

    /* Unggah file */
    .rf-drop { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .35rem; padding: 2rem 1rem; border: 2px dashed #cfdcec; border-radius: 1.1rem; background: #f8fafc; text-align: center; cursor: pointer; transition: border-color .2s, background-color .2s; }
    .rf-drop:hover, .rf-drop.is-over { border-color: #0A6AC9; background: #eef4fc; }
    .rf-drop.is-invalid { border-color: #fca5a5; background: #fffafa; }
    .rf-drop__icon { width: 56px; height: 56px; margin-bottom: .4rem; border-radius: 16px; background: linear-gradient(135deg, #042c57, #0A6AC9); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 22px; box-shadow: 0 12px 24px -14px rgba(4,44,87,.8); transition: transform .3s; }
    .rf-drop:hover .rf-drop__icon, .rf-drop.is-over .rf-drop__icon { transform: translateY(-3px); }
    .rf-drop__title { font-size: .92rem; font-weight: 600; color: #0f172a; }
    .rf-drop__title b { color: #0A6AC9; }
    .rf-drop__sub { font-size: .75rem; color: #94a3b8; }
    .rf-types { display: flex; flex-wrap: wrap; justify-content: center; gap: .3rem; margin-top: .45rem; }
    .rf-types span { padding: .1rem .5rem; border-radius: 6px; background: #fff; border: 1px solid #e2e8f0; color: #64748b; font-size: .66rem; font-weight: 700; }

    .rf-file { display: flex; align-items: center; gap: .9rem; padding: .9rem 1rem; border-radius: 1rem; border: 1.5px solid #e2e8f0; background: #fff; }
    .rf-file.is-new { border-color: #bbf7d0; background: #f0fdf4; }
    .rf-file__icon { position: relative; width: 46px; height: 54px; flex-shrink: 0; border-radius: 9px 13px 9px 9px; display: flex; align-items: center; justify-content: center; font-size: 19px; background: linear-gradient(160deg, #042c57, #0A6AC9); color: #fff; }
    .rf-file__icon em { position: absolute; bottom: -6px; left: 50%; transform: translateX(-50%); padding: .05rem .35rem; border-radius: 5px; background: #d4a73a; color: #fff; font-size: .55rem; font-style: normal; font-weight: 700; }
    .rf-file__info { flex: 1; min-width: 0; }
    .rf-file__name { font-size: .86rem; font-weight: 600; color: #0f172a; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .rf-file__meta { display: flex; flex-wrap: wrap; align-items: center; gap: .3rem .7rem; margin-top: .2rem; font-size: .74rem; color: #64748b; }
    .rf-file__badge { padding: .08rem .45rem; border-radius: 9999px; font-size: .66rem; font-weight: 700; }
    .rf-file__badge.is-new { background: #dcfce7; color: #15803d; }
    .rf-file__badge.is-old { background: #eef4fc; color: #0A6AC9; }
    .rf-file__acts { display: flex; gap: .35rem; flex-shrink: 0; }
    .rf-ibtn { display: inline-flex; align-items: center; gap: .35rem; height: 36px; padding: 0 .8rem; border-radius: 10px; font-size: .76rem; font-weight: 600; transition: background-color .2s, color .2s; }
    .rf-ibtn--blue { background: #eef4fc; color: #0A6AC9; }
    .rf-ibtn--blue:hover { background: #0A6AC9; color: #fff; }
    .rf-ibtn--red { background: #fef2f2; color: #dc2626; }
    .rf-ibtn--red:hover { background: #dc2626; color: #fff; }
    .rf-pdf { width: 100%; height: 380px; margin-top: .75rem; border-radius: 1rem; border: 1px solid #e2e8f0; background: #f8fafc; }
    @media (max-width: 640px) { .rf-file { flex-wrap: wrap; } .rf-file__acts { width: 100%; } .rf-file__acts .rf-ibtn { flex: 1; justify-content: center; } }

    /* Toggle */
    .rf-toggle { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 1rem 1.1rem; border-radius: 14px; border: 1.5px solid #e2e8f0; background: #f8fafc; cursor: pointer; transition: border-color .2s, background-color .2s; }
    .rf-toggle.is-on { border-color: #bbf7d0; background: #f0fdf4; }
    .rf-toggle__title { font-size: .88rem; font-weight: 600; color: #0f172a; }
    .rf-toggle__sub { margin-top: .1rem; font-size: .75rem; color: #64748b; }
    .rf-switch { position: relative; width: 48px; height: 28px; flex-shrink: 0; border-radius: 9999px; background: #cbd5e1; transition: background-color .25s; }
    .rf-switch span { position: absolute; top: 3px; left: 3px; width: 22px; height: 22px; border-radius: 9999px; background: #fff; box-shadow: 0 2px 6px rgba(0,0,0,.2); transition: transform .25s cubic-bezier(.2,.7,.2,1); }
    .rf-toggle.is-on .rf-switch { background: #16a34a; }
    .rf-toggle.is-on .rf-switch span { transform: translateX(20px); }

    /* Aksi */
    .rf-actions { display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: .6rem; }
    .rf-btn { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; height: 46px; padding: 0 1.4rem; border-radius: 12px; font-size: .88rem; font-weight: 600; transition: background-color .2s, filter .2s, color .2s; }
    .rf-btn--ghost { background: #fff; border: 1px solid #e2e8f0; color: #475569; }
    .rf-btn--ghost:hover { background: #f8fafc; color: #0f172a; }
    .rf-btn--primary { background: linear-gradient(135deg, #0A6AC9, #0857a6); color: #fff; box-shadow: 0 12px 24px -12px rgba(10,106,201,.75); }
    .rf-btn--primary:hover { filter: brightness(1.07); }
    @media (max-width: 640px) { .rf-actions .rf-btn { flex: 1; } }

    /* Pratinjau kartu (seperti di halaman Laporan website) */
    .rf-preview { position: sticky; top: 5.5rem; }
    .rf-preview__lbl { display: flex; align-items: center; gap: .45rem; margin-bottom: .7rem; padding: 0 .25rem; font-size: .72rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: #94a3b8; }
    .rf-preview__lbl span { width: 7px; height: 7px; border-radius: 9999px; background: #22c55e; animation: rfPulse 1.6s ease-out infinite; }
    @keyframes rfPulse { 0% { box-shadow: 0 0 0 0 rgba(34,197,94,.55); } 100% { box-shadow: 0 0 0 7px rgba(34,197,94,0); } }
    .rf-pv { background: #fff; border: 1px solid #eef0f3; border-radius: 1.3rem; padding: .5rem; box-shadow: 0 20px 40px -30px rgba(4,44,87,.5); transition: opacity .3s; }
    .rf-pv.is-off { opacity: .55; }
    .rf-pv__cover { position: relative; overflow: hidden; isolation: isolate; aspect-ratio: 4 / 3; padding: 1.1rem; border-radius: 1rem; background: linear-gradient(150deg, #042c57, #0A6AC9); color: #fff; display: flex; flex-direction: column; justify-content: space-between; }
    .rf-pv__cover::before { content: ''; position: absolute; z-index: -1; right: -50px; bottom: -50px; width: 170px; aspect-ratio: 1; background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .12; }
    .rf-pv__cover::after { content: ''; position: absolute; left: 0; right: 0; bottom: 0; height: 4px; background: linear-gradient(90deg, #d4a73a, #e8bf4a); }
    .rf-pv__icon { width: 44px; height: 44px; border-radius: 13px; background: rgba(255,255,255,.14); display: flex; align-items: center; justify-content: center; font-size: 18px; color: #e8bf4a; }
    .rf-pv__year { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 2.6rem; font-weight: 800; line-height: 1; opacity: .9; }
    .rf-pv__brand { font-size: .66rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: rgba(255,255,255,.7); }
    .rf-pv__body { padding: .9rem .6rem .5rem; }
    .rf-pv__title { font-family: 'Plus Jakarta Sans', sans-serif; font-size: .95rem; font-weight: 700; line-height: 1.4; color: #0f172a; word-break: break-word; }
    .rf-pv__desc { margin-top: .3rem; font-size: .78rem; line-height: 1.6; color: #64748b; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .rf-pv__btn { display: flex; align-items: center; justify-content: center; gap: .4rem; margin-top: .8rem; height: 38px; border-radius: 10px; background: #0A6AC9; color: #fff; font-size: .78rem; font-weight: 600; }
    .rf-pv__btn.is-none { background: #f1f5f9; color: #94a3b8; }
    .rf-pv-status { display: flex; align-items: center; justify-content: center; gap: .4rem; margin-top: .75rem; font-size: .75rem; font-weight: 600; }
    .rf-pv-status.is-on { color: #15803d; }
    .rf-pv-status.is-off { color: #94a3b8; }
    .rf-tips { margin-top: 1rem; padding: .9rem 1rem; border-radius: 1rem; background: #fdf6e7; border: 1px solid #f5e6c4; font-size: .76rem; line-height: 1.6; color: #92400e; }
    .rf-tips strong { display: block; margin-bottom: .2rem; }
    @media (max-width: 1023px) { .rf-preview { position: static; } }
</style>
@endpush

@section('content')
<div class="rf" x-data="{
    title: {{ Js::from($judulAwal) }},
    year: {{ Js::from((string) $tahunAwal) }},
    description: {{ Js::from($deskAwal) }},
    isPublished: {{ Js::from($publikAwal) }},
    existingFile: {{ Js::from($fileLama) }},
    existingUrl: {{ Js::from($fileLamaUrl) }},
    fileName: '',
    fileSize: '',
    fileType: '',
    filePreview: '',
    over: false,
    get extLama() { return this.existingFile ? this.existingFile.split('.').pop().toUpperCase() : ''; },
    get adaFile() { return !!(this.fileName || this.existingFile); },
    pilih(file) {
        if (!file) return;
        if (this.filePreview) URL.revokeObjectURL(this.filePreview);
        this.fileName = file.name;
        this.fileType = file.name.split('.').pop().toLowerCase();
        const kb = file.size / 1024;
        this.fileSize = kb > 1024 ? (kb / 1024).toFixed(1) + ' MB' : Math.round(kb) + ' KB';
        this.filePreview = this.fileType === 'pdf' ? URL.createObjectURL(file) : '';
    },
    jatuh(e) {
        this.over = false;
        const file = e.dataTransfer.files[0];
        if (!file) return;
        const dt = new DataTransfer();
        dt.items.add(file);
        this.$refs.fileInput.files = dt.files;
        this.pilih(file);
    },
    batal() {
        if (this.filePreview) URL.revokeObjectURL(this.filePreview);
        this.fileName = ''; this.fileSize = ''; this.fileType = ''; this.filePreview = '';
        this.$refs.fileInput.value = '';
    }
}">

    {{-- Header --}}
    <section class="rf-hero">
        <a href="{{ route('admin.laporan.index') }}" class="rf-back" aria-label="Kembali"><i class="fi fi-rs-arrow-small-left"></i></a>
        <span class="rf-hero__icon"><i class="fi fi-rs-document"></i></span>
        <div>
            <h1>{{ $edit ? 'Edit Laporan' : 'Tambah Laporan' }}</h1>
            <p class="rf-hero__sub">{{ $edit ? 'Perbarui informasi atau ganti file laporan' : 'Unggah laporan perusahaan untuk ditampilkan di website' }}</p>
        </div>
    </section>

    <div class="rf-layout">
        <form action="{{ $edit ? route('admin.laporan.update', $report) : route('admin.laporan.store') }}"
              method="POST" enctype="multipart/form-data" class="rf-form">
            @csrf
            @if($edit) @method('PUT') @endif

            {{-- 1. Informasi --}}
            <section class="rf-card">
                <div class="rf-card__head">
                    <span class="rf-card__no">1</span>
                    <div><h3>Informasi Laporan</h3><p>Judul, tahun, dan penjelasan singkat</p></div>
                </div>
                <div class="rf-card__body">
                    <div>
                        <label for="title" class="rf-label"><span>Judul Laporan<span class="rf-req">*</span></span></label>
                        <div class="rf-field">
                            <i class="fi fi-rs-edit"></i>
                            <input type="text" id="title" name="title" x-model="title" class="rf-input @error('title') is-invalid @enderror" placeholder="Contoh: Laporan Tahunan 2025">
                        </div>
                        @error('title')<p class="rf-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                    </div>

                    <div class="rf-grid2">
                        <div>
                            <label for="year" class="rf-label"><span>Tahun<span class="rf-req">*</span></span></label>
                            <div class="rf-field">
                                <i class="fi fi-rs-calendar"></i>
                                <input type="number" id="year" name="year" x-model="year" min="2000" max="{{ date('Y') + 1 }}" class="rf-input @error('year') is-invalid @enderror" placeholder="{{ date('Y') }}">
                            </div>
                            @error('year')<p class="rf-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="description" class="rf-label"><span>Deskripsi</span><small><span x-text="description.length"></span>/1000 · opsional</small></label>
                            <div class="rf-field rf-field--top">
                                <i class="fi fi-rs-align-left"></i>
                                <textarea id="description" name="description" rows="3" maxlength="1000" x-model="description" class="rf-input @error('description') is-invalid @enderror" placeholder="Ringkasan isi laporan"></textarea>
                            </div>
                            @error('description')<p class="rf-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>
            </section>

            {{-- 2. File --}}
            <section class="rf-card">
                <div class="rf-card__head">
                    <span class="rf-card__no">2</span>
                    <div><h3>File Laporan @unless($edit)<span class="rf-req">*</span>@endunless</h3><p>{{ $edit ? 'Biarkan kosong jika tidak ingin mengganti file' : 'Unggah dokumen laporan' }}</p></div>
                </div>
                <div class="rf-card__body">
                    {{-- File baru yang dipilih --}}
                    <template x-if="fileName">
                        <div>
                            <div class="rf-file is-new">
                                <span class="rf-file__icon"><i class="fi" :class="fileType === 'pdf' ? 'fi-rs-file-pdf' : 'fi-rs-document'"></i><em x-text="fileType.toUpperCase()"></em></span>
                                <div class="rf-file__info">
                                    <p class="rf-file__name" x-text="fileName"></p>
                                    <p class="rf-file__meta"><span class="rf-file__badge is-new">File baru</span> <span x-text="fileSize"></span></p>
                                </div>
                                <div class="rf-file__acts">
                                    <button type="button" class="rf-ibtn rf-ibtn--blue" @click="$refs.fileInput.click()"><i class="fi fi-rs-refresh"></i> Ganti</button>
                                    <button type="button" class="rf-ibtn rf-ibtn--red" @click="batal()"><i class="fi fi-rs-cross-small"></i> Batal</button>
                                </div>
                            </div>
                            <template x-if="filePreview">
                                <iframe :src="filePreview" class="rf-pdf" title="Pratinjau PDF"></iframe>
                            </template>
                        </div>
                    </template>

                    {{-- File lama (mode edit) --}}
                    <template x-if="!fileName && existingFile">
                        <div class="rf-file">
                            <span class="rf-file__icon"><i class="fi fi-rs-file-pdf"></i><em x-text="extLama"></em></span>
                            <div class="rf-file__info">
                                <p class="rf-file__name">File laporan saat ini</p>
                                <p class="rf-file__meta"><span class="rf-file__badge is-old">Tersimpan</span> Pilih file baru untuk mengganti.</p>
                            </div>
                            <div class="rf-file__acts">
                                <a :href="existingUrl" target="_blank" rel="noopener" class="rf-ibtn rf-ibtn--blue"><i class="fi fi-rs-eye"></i> Lihat</a>
                                <button type="button" class="rf-ibtn rf-ibtn--blue" @click="$refs.fileInput.click()"><i class="fi fi-rs-refresh"></i> Ganti</button>
                            </div>
                        </div>
                    </template>

                    {{-- Area unggah --}}
                    <div x-show="!fileName && !existingFile"
                         class="rf-drop @error('file') is-invalid @enderror" :class="over && 'is-over'"
                         @click="$refs.fileInput.click()"
                         @dragover.prevent="over = true" @dragleave.prevent="over = false" @drop.prevent="jatuh($event)">
                        <span class="rf-drop__icon"><i class="fi fi-rs-upload"></i></span>
                        <p class="rf-drop__title"><b>Klik untuk memilih file</b> atau seret file ke sini</p>
                        <p class="rf-drop__sub">Ukuran maksimal 10 MB</p>
                        <div class="rf-types"><span>PDF</span><span>DOC</span><span>DOCX</span><span>XLS</span><span>XLSX</span></div>
                    </div>

                    <input type="file" id="file" name="file" x-ref="fileInput" accept=".pdf,.doc,.docx,.xls,.xlsx" class="hidden" @change="pilih($event.target.files[0])">
                    @error('file')<p class="rf-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                </div>
            </section>

            {{-- 3. Publikasi --}}
            <section class="rf-card">
                <div class="rf-card__head">
                    <span class="rf-card__no">3</span>
                    <div><h3>Publikasi</h3><p>Atur apakah laporan langsung tampil di website</p></div>
                </div>
                <div class="rf-card__body">
                    <div class="rf-toggle" :class="isPublished && 'is-on'" @click="isPublished = !isPublished" role="switch" :aria-checked="isPublished.toString()" tabindex="0" @keydown.space.prevent="isPublished = !isPublished">
                        <div>
                            <p class="rf-toggle__title" x-text="isPublished ? 'Publikasikan di website' : 'Simpan sebagai draf'"></p>
                            <p class="rf-toggle__sub" x-text="isPublished ? 'Pengunjung dapat melihat dan mengunduh laporan ini.' : 'Laporan tersimpan tapi belum tampil di website.'"></p>
                        </div>
                        <span class="rf-switch"><span></span></span>
                    </div>
                    <input type="hidden" name="is_published" :value="isPublished ? 1 : 0">
                </div>
            </section>

            <div class="rf-actions">
                <a href="{{ route('admin.laporan.index') }}" class="rf-btn rf-btn--ghost">Batal</a>
                <button type="submit" class="rf-btn rf-btn--primary"><i class="fi fi-rs-check"></i> {{ $edit ? 'Simpan Perubahan' : 'Simpan Laporan' }}</button>
            </div>
        </form>

        {{-- Pratinjau --}}
        <aside class="rf-preview">
            <p class="rf-preview__lbl"><span></span> Pratinjau di Website</p>
            <div class="rf-pv" :class="!isPublished && 'is-off'">
                <div class="rf-pv__cover">
                    <span class="rf-pv__icon"><i class="fi fi-rs-document"></i></span>
                    <div>
                        <p class="rf-pv__year" x-text="year || '----'"></p>
                        <p class="rf-pv__brand">Laporan · PT PEMA</p>
                    </div>
                </div>
                <div class="rf-pv__body">
                    <p class="rf-pv__title" x-text="title || 'Judul laporan'"></p>
                    <p class="rf-pv__desc" x-show="description" x-text="description"></p>
                    <span class="rf-pv__btn" :class="!adaFile && 'is-none'">
                        <i class="fi" :class="adaFile ? 'fi-rs-download' : 'fi-rs-exclamation'"></i>
                        <span x-text="adaFile ? 'Unduh Laporan' : 'File belum diunggah'"></span>
                    </span>
                </div>
            </div>
            <p class="rf-pv-status" :class="isPublished ? 'is-on' : 'is-off'">
                <i class="fi" :class="isPublished ? 'fi-rs-check-circle' : 'fi-rs-ban'"></i>
                <span x-text="isPublished ? 'Akan tampil di website' : 'Draf — belum tampil'"></span>
            </p>
            <div class="rf-tips">
                <strong>Tips</strong>
                Gunakan format <b>PDF</b> agar laporan bisa langsung dibaca pengunjung tanpa perlu diunduh.
            </div>
        </aside>
    </div>
</div>
@endsection
