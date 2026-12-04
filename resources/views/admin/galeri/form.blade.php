@extends('admin.layouts.master')

@section('title', isset($gallery) ? 'Edit Galeri' : 'Tambah Galeri')
@section('page_title', isset($gallery) ? 'Edit Galeri' : 'Tambah Galeri')

@php
    $edit = isset($gallery);
    $gambarLama = $edit ? array_values(array_filter(array_map('trim', explode(',', (string) $gallery->image)))) : [];
    $gambarLamaData = collect($gambarLama)->map(fn ($p) => ['path' => $p, 'url' => \App\Helpers\ThumbHelper::url($p, 480)])->all();
@endphp

@push('styles')
<style>
    .gf i.fi { display: inline-flex; line-height: 1; }
    .gf { display: flex; flex-direction: column; gap: 1.25rem; max-width: 72rem; margin: 0 auto; }

    /* Header */
    .gf-hero { position: relative; overflow: hidden; isolation: isolate; display: flex; align-items: center; gap: 1rem; padding: 1.4rem 1.6rem; border-radius: 1.4rem; background: linear-gradient(135deg, #053468 0%, #042c57 55%, #031f40 100%); color: #fff; box-shadow: 0 20px 40px -26px rgba(4,44,87,.7); }
    .gf-hero::before { content: ''; position: absolute; z-index: -1; right: -60px; top: 50%; width: 280px; aspect-ratio: 1; transform: translateY(-50%); background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .1; }
    .gf-back { width: 42px; height: 42px; flex-shrink: 0; border-radius: 12px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.16); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 16px; transition: background-color .2s; }
    .gf-back:hover { background: rgba(255,255,255,.2); }
    .gf-hero__icon { width: 48px; height: 48px; flex-shrink: 0; border-radius: 14px; background: rgba(232,191,74,.16); color: #e8bf4a; display: flex; align-items: center; justify-content: center; font-size: 19px; }
    .gf-hero h1 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.3rem; font-weight: 700; }
    .gf-hero__sub { margin-top: .15rem; font-size: .84rem; color: rgba(255,255,255,.7); }
    @media (max-width: 640px) { .gf-hero__icon { display: none; } }

    /* Tata letak */
    .gf-layout { display: grid; gap: 1.25rem; align-items: start; }
    @media (min-width: 1024px) { .gf-layout { grid-template-columns: minmax(0, 1fr) 320px; gap: 1.5rem; } }
    .gf-form { display: flex; flex-direction: column; gap: 1.25rem; min-width: 0; }
    .gf-card { background: #fff; border: 1px solid #eef0f3; border-radius: 1.3rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .gf-card__head { display: flex; align-items: center; gap: .8rem; padding: 1rem 1.3rem; border-bottom: 1px solid #f1f5f9; }
    .gf-card__no { width: 28px; height: 28px; flex-shrink: 0; border-radius: 9px; background: #eef4fc; color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-size: .78rem; font-weight: 700; }
    .gf-card__head h3 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: .95rem; font-weight: 600; color: #0f172a; }
    .gf-card__head p { font-size: .75rem; color: #94a3b8; }
    .gf-card__head .gf-count { margin-left: auto; padding: .2rem .65rem; border-radius: 9999px; background: #eef4fc; color: #0A6AC9; font-size: .72rem; font-weight: 700; white-space: nowrap; }
    .gf-card__body { padding: 1.3rem; display: grid; gap: 1.1rem; }
    .gf-grid2 { display: grid; gap: 1.1rem; }
    @media (min-width: 640px) { .gf-grid2 { grid-template-columns: minmax(0, 1fr) 180px; } }

    /* Field */
    .gf-label { display: flex; align-items: center; justify-content: space-between; gap: .5rem; margin-bottom: .45rem; font-size: .82rem; font-weight: 600; color: #334155; }
    .gf-label small { font-weight: 500; color: #94a3b8; font-size: .72rem; }
    .gf-req { color: #dc2626; margin-left: .15rem; }
    .gf-field { position: relative; display: flex; align-items: center; }
    .gf-field > i { position: absolute; left: .95rem; color: #94a3b8; font-size: 14px; pointer-events: none; transition: color .2s; }
    .gf-field--top > i { top: .9rem; }
    .gf-field:focus-within > i { color: #0A6AC9; }
    .gf-input { width: 100%; min-height: 46px; padding: .7rem 1rem .7rem 2.65rem; border: 1.5px solid #e2e8f0; border-radius: 12px; background: #f8fafc; font-size: .88rem; color: #0f172a; outline: none; transition: border-color .2s, box-shadow .2s, background-color .2s; }
    .gf-input::placeholder { color: #a0aec0; }
    .gf-input:focus { border-color: #0A6AC9; background: #fff; box-shadow: 0 0 0 4px rgba(10,106,201,.1); }
    .gf-input.is-invalid { border-color: #fca5a5; background: #fffafa; }
    textarea.gf-input { resize: vertical; line-height: 1.6; }
    .gf-hint { margin-top: .4rem; font-size: .74rem; color: #94a3b8; }
    .gf-err { display: flex; align-items: center; gap: .3rem; margin-top: .4rem; font-size: .75rem; color: #dc2626; }
    .gf-alert { padding: .85rem 1rem; border-radius: 12px; background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; font-size: .82rem; line-height: 1.55; }
    .gf-alert ul { list-style: disc; padding-left: 1.2rem; margin-top: .2rem; }

    /* Unggah */
    .gf-drop { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .3rem; padding: 1.75rem 1rem; border: 2px dashed #cfdcec; border-radius: 1.1rem; background: #f8fafc; text-align: center; cursor: pointer; transition: border-color .2s, background-color .2s; }
    .gf-drop:hover, .gf-drop.is-over { border-color: #0A6AC9; background: #eef4fc; }
    .gf-drop__icon { width: 54px; height: 54px; margin-bottom: .35rem; border-radius: 16px; background: linear-gradient(135deg, #042c57, #0A6AC9); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 21px; box-shadow: 0 12px 24px -14px rgba(4,44,87,.8); transition: transform .3s; }
    .gf-drop:hover .gf-drop__icon, .gf-drop.is-over .gf-drop__icon { transform: translateY(-3px); }
    .gf-drop__title { font-size: .9rem; font-weight: 600; color: #0f172a; }
    .gf-drop__title b { color: #0A6AC9; }
    .gf-drop__sub { font-size: .74rem; color: #94a3b8; }

    .gf-sub { display: flex; align-items: center; justify-content: space-between; gap: .5rem; font-size: .78rem; font-weight: 600; color: #475569; }
    .gf-sub button { display: inline-flex; align-items: center; gap: .3rem; font-size: .74rem; font-weight: 600; color: #dc2626; }
    .gf-thumbs { display: grid; grid-template-columns: repeat(auto-fill, minmax(110px, 1fr)); gap: .65rem; margin-top: .6rem; }
    .gf-thumb { position: relative; aspect-ratio: 4 / 3; border-radius: 12px; overflow: hidden; background: #f1f5f9; border: 1px solid #e8edf3; }
    .gf-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .gf-thumb__tag { position: absolute; left: .4rem; bottom: .4rem; padding: .08rem .45rem; border-radius: 6px; font-size: .6rem; font-weight: 700; color: #fff; background: rgba(4,28,56,.6); -webkit-backdrop-filter: blur(4px); backdrop-filter: blur(4px); }
    .gf-thumb__tag.is-new { background: #16a34a; }
    .gf-thumb__tag.is-cover { background: #d4a73a; }
    .gf-thumb__del { position: absolute; top: .35rem; right: .35rem; width: 26px; height: 26px; border-radius: 8px; background: rgba(255,255,255,.92); color: #dc2626; display: flex; align-items: center; justify-content: center; font-size: 13px; opacity: 0; transition: opacity .2s, background-color .2s, color .2s; box-shadow: 0 4px 10px -4px rgba(0,0,0,.3); }
    .gf-thumb:hover .gf-thumb__del { opacity: 1; }
    .gf-thumb__del:hover { background: #dc2626; color: #fff; }
    @media (hover: none) { .gf-thumb__del { opacity: 1; } }
    .gf-removed { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .5rem; padding: .75rem 1rem; border-radius: 12px; background: #fef2f2; border: 1px solid #fecaca; font-size: .8rem; color: #b91c1c; }
    .gf-removed button { font-weight: 600; text-decoration: underline; text-underline-offset: 3px; }

    /* Aksi */
    .gf-actions { display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: .6rem; }
    .gf-btn { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; height: 46px; padding: 0 1.4rem; border-radius: 12px; font-size: .88rem; font-weight: 600; transition: background-color .2s, filter .2s, color .2s; }
    .gf-btn--ghost { background: #fff; border: 1px solid #e2e8f0; color: #475569; }
    .gf-btn--ghost:hover { background: #f8fafc; color: #0f172a; }
    .gf-btn--primary { background: linear-gradient(135deg, #0A6AC9, #0857a6); color: #fff; box-shadow: 0 12px 24px -12px rgba(10,106,201,.75); }
    .gf-btn--primary:hover { filter: brightness(1.07); }
    .gf-btn--primary:disabled { cursor: progress; filter: saturate(.7); }
    .gf-spin { width: 16px; height: 16px; border-radius: 9999px; border: 2px solid rgba(255,255,255,.4); border-top-color: #fff; animation: gfSpin .7s linear infinite; }
    @keyframes gfSpin { to { transform: rotate(360deg); } }
    @media (max-width: 640px) { .gf-actions .gf-btn { flex: 1; } }

    /* Pratinjau kartu galeri */
    .gf-preview { position: sticky; top: 5.5rem; }
    .gf-preview__lbl { display: flex; align-items: center; gap: .45rem; margin-bottom: .7rem; padding: 0 .25rem; font-size: .72rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: #94a3b8; }
    .gf-preview__lbl span { width: 7px; height: 7px; border-radius: 9999px; background: #22c55e; animation: gfPulse 1.6s ease-out infinite; }
    @keyframes gfPulse { 0% { box-shadow: 0 0 0 0 rgba(34,197,94,.55); } 100% { box-shadow: 0 0 0 7px rgba(34,197,94,0); } }
    .gf-pv { background: #fff; border: 1px solid #eef0f3; border-radius: 1.3rem; padding: .5rem; box-shadow: 0 20px 40px -30px rgba(4,44,87,.5); }
    .gf-pv__media { position: relative; aspect-ratio: 4 / 3; border-radius: 1rem; overflow: hidden; background: #e8eef6; display: flex; align-items: center; justify-content: center; color: #b6c4d6; font-size: 2rem; }
    .gf-pv__media img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
    .gf-pv__chip { position: absolute; top: .6rem; left: .6rem; display: inline-flex; align-items: center; gap: .3rem; padding: .25rem .6rem; border-radius: 9999px; background: rgba(4,28,56,.55); color: #fff; font-size: .68rem; font-weight: 600; -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px); }
    .gf-pv__chip i { color: #e8bf4a; font-size: 10px; }
    .gf-pv__body { padding: .85rem .6rem .5rem; }
    .gf-pv__title { font-family: 'Plus Jakarta Sans', sans-serif; font-size: .95rem; font-weight: 700; line-height: 1.4; color: #0f172a; word-break: break-word; }
    .gf-pv__cap { margin-top: .3rem; font-size: .78rem; line-height: 1.6; color: #64748b; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .gf-tips { margin-top: 1rem; padding: .9rem 1rem; border-radius: 1rem; background: #fdf6e7; border: 1px solid #f5e6c4; font-size: .76rem; line-height: 1.6; color: #92400e; }
    .gf-tips strong { display: block; margin-bottom: .2rem; }
    @media (max-width: 1023px) { .gf-preview { position: static; } }
</style>
@endpush

@section('content')
<div class="gf">
    {{-- Header --}}
    <section class="gf-hero">
        <a href="{{ route('admin.galeri.index') }}" class="gf-back" aria-label="Kembali"><i class="fi fi-rs-arrow-small-left"></i></a>
        <span class="gf-hero__icon"><i class="fi fi-rs-images"></i></span>
        <div>
            <h1>{{ $edit ? 'Edit Galeri' : 'Tambah Galeri' }}</h1>
            <p class="gf-hero__sub">{{ $edit ? 'Perbarui album atau tambahkan foto baru' : 'Buat album dokumentasi kegiatan baru' }}</p>
        </div>
    </section>

    <div class="gf-layout" x-data="galleryForm(@js($gambarLamaData), @js(old('title', $gallery->title ?? '')), @js(old('caption', $gallery->caption ?? '')))">
        <form action="{{ $edit ? route('admin.galeri.update', $gallery) : route('admin.galeri.store') }}"
              method="POST" enctype="multipart/form-data" class="gf-form"
              @submit.prevent="submit($el)">
            @csrf
            @if($edit) @method('PUT') @endif

            @if ($errors->any())
                <div class="gf-alert">
                    <strong>Galeri belum tersimpan:</strong>
                    <ul>@foreach ($errors->all() as $msg)<li>{{ $msg }}</li>@endforeach</ul>
                </div>
            @endif
            <div x-show="clientError" x-cloak class="gf-alert" x-text="clientError"></div>

            {{-- 1. Informasi --}}
            <section class="gf-card">
                <div class="gf-card__head">
                    <span class="gf-card__no">1</span>
                    <div><h3>Informasi Album</h3><p>Judul, keterangan, dan urutan tampil</p></div>
                </div>
                <div class="gf-card__body">
                    <div class="gf-grid2">
                        <div>
                            <label for="title" class="gf-label"><span>Judul Album<span class="gf-req">*</span></span></label>
                            <div class="gf-field">
                                <i class="fi fi-rs-edit"></i>
                                <input type="text" id="title" name="title" x-model="title" class="gf-input @error('title') is-invalid @enderror" placeholder="Contoh: Halalbihalal PEMA 2026">
                            </div>
                            @error('title')<p class="gf-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="sort_order" class="gf-label"><span>Urutan</span><small>opsional</small></label>
                            <div class="gf-field">
                                <i class="fi fi-rs-sort-amount-down-alt"></i>
                                <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $gallery->sort_order ?? '') }}" class="gf-input @error('sort_order') is-invalid @enderror" placeholder="0">
                            </div>
                            @error('sort_order')<p class="gf-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                        </div>
                    </div>
                    <p class="gf-hint" style="margin-top:-.6rem">Urutan: angka kecil tampil lebih dulu. Kosongkan agar album tampil paling depan.</p>
                    <div>
                        <label for="caption" class="gf-label"><span>Keterangan</span><small><span x-text="caption.length"></span>/500 · opsional</small></label>
                        <div class="gf-field gf-field--top">
                            <i class="fi fi-rs-align-left"></i>
                            <textarea id="caption" name="caption" rows="3" maxlength="500" x-model="caption" class="gf-input @error('caption') is-invalid @enderror" placeholder="Ceritakan singkat tentang kegiatan ini"></textarea>
                        </div>
                        @error('caption')<p class="gf-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                    </div>
                </div>
            </section>

            {{-- 2. Foto --}}
            <section class="gf-card">
                <div class="gf-card__head">
                    <span class="gf-card__no">2</span>
                    <div><h3>Foto Album @unless($edit)<span class="gf-req">*</span>@endunless</h3><p>JPG, PNG, atau WebP · maks. 5 MB per foto</p></div>
                    <span class="gf-count" x-text="(existing.length + previews.length) + ' foto'"></span>
                </div>
                <div class="gf-card__body">
                    <div class="gf-drop" :class="dragging && 'is-over'"
                         @click="$refs.input.click()"
                         @dragover.prevent="dragging = true" @dragleave.prevent="dragging = false"
                         @drop.prevent="dragging = false; add($event.dataTransfer.files)">
                        <span class="gf-drop__icon"><i class="fi fi-rs-upload"></i></span>
                        <p class="gf-drop__title"><b>Klik untuk memilih foto</b> atau seret ke sini</p>
                        <p class="gf-drop__sub">Bisa memilih banyak foto sekaligus atau bertahap</p>
                    </div>
                    <input type="file" id="images" name="images[]" multiple x-ref="input" accept="image/jpeg,image/png,image/jpg,image/webp" class="hidden"
                           @change="add($event.target.files); $event.target.value = ''">

                    @if($edit && count($gambarLama))
                        <input type="hidden" name="existing_images" :value="existing.map(i => i.path).join(',')">
                        <div x-show="existing.length">
                            <div class="gf-sub">
                                <span>Foto tersimpan (<span x-text="existing.length"></span>)</span>
                                <button type="button" @click="hapusSemua()"><i class="fi fi-rs-trash"></i> Hapus semua</button>
                            </div>
                            <div class="gf-thumbs">
                                <template x-for="(item, i) in existing" :key="item.path">
                                    <div class="gf-thumb">
                                        <img :src="item.url" alt="" loading="lazy">
                                        <span class="gf-thumb__tag" :class="i === 0 && 'is-cover'" x-text="i === 0 ? 'Sampul' : 'Tersimpan'"></span>
                                        <button type="button" class="gf-thumb__del" @click="hapusLama(i)" title="Hapus foto" aria-label="Hapus foto"><i class="fi fi-rs-cross-small"></i></button>
                                    </div>
                                </template>
                            </div>
                        </div>
                        <div x-show="dihapus.length" x-cloak class="gf-removed">
                            <span><i class="fi fi-rs-trash"></i> <span x-text="dihapus.length"></span> foto lama akan dihapus saat disimpan.</span>
                            <button type="button" @click="batalHapus()">Batalkan</button>
                        </div>
                    @endif

                    <div x-show="previews.length" x-cloak>
                        <div class="gf-sub"><span>Foto baru (<span x-text="previews.length"></span>)</span></div>
                        <div class="gf-thumbs">
                            <template x-for="(src, i) in previews" :key="src">
                                <div class="gf-thumb">
                                    <img :src="src" alt="">
                                    <span class="gf-thumb__tag is-new">Baru</span>
                                    <button type="button" class="gf-thumb__del" @click="remove(i)" title="Batalkan foto" aria-label="Batalkan foto"><i class="fi fi-rs-cross-small"></i></button>
                                </div>
                            </template>
                        </div>
                    </div>

                    @error('images')<p class="gf-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                    @error('images.*')<p class="gf-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                </div>
            </section>

            <div class="gf-actions">
                <a href="{{ route('admin.galeri.index') }}" class="gf-btn gf-btn--ghost">Batal</a>
                <button type="submit" class="gf-btn gf-btn--primary" :disabled="sending">
                    <span x-show="!sending" style="display:inline-flex;align-items:center;gap:.5rem"><i class="fi fi-rs-check"></i> {{ $edit ? 'Simpan Perubahan' : 'Simpan Galeri' }}</span>
                    <span x-show="sending" x-cloak style="display:inline-flex;align-items:center;gap:.5rem"><span class="gf-spin"></span> Mengunggah...</span>
                </button>
            </div>
        </form>

        {{-- Pratinjau --}}
        <aside class="gf-preview">
            <p class="gf-preview__lbl"><span></span> Pratinjau di Website</p>
            <div class="gf-pv">
                <div class="gf-pv__media">
                    <i class="fi fi-rs-picture"></i>
                    <template x-if="sampul"><img :src="sampul" alt=""></template>
                    <span class="gf-pv__chip"><i class="fi fi-rs-images"></i> <span x-text="(existing.length + previews.length) + ' foto'"></span></span>
                </div>
                <div class="gf-pv__body">
                    <p class="gf-pv__title" x-text="title || 'Judul album'"></p>
                    <p class="gf-pv__cap" x-show="caption" x-text="caption"></p>
                </div>
            </div>
            <div class="gf-tips">
                <strong>Tips</strong>
                Foto pertama menjadi <b>sampul album</b>. Maksimal total 38 MB sekali simpan — jika fotonya banyak, unggah bertahap lewat Edit.
            </div>
        </aside>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function galleryForm(lama, judul, keterangan) {
        const MAX_FILE = 5 * 1024 * 1024;   // sama dengan validasi server (5120 KB)
        const MAX_TOTAL = 38 * 1024 * 1024; // di bawah batas post_max_size PHP (40M)
        const TYPES = ['image/jpeg', 'image/png', 'image/webp'];

        return {
            title: judul || '', caption: keterangan || '',
            existing: [...lama], dihapus: [],
            files: [], previews: [], dragging: false, sending: false, clientError: '',

            get sampul() { return this.existing[0]?.url || this.previews[0] || ''; },

            add(list) {
                this.clientError = '';
                const ditolak = [];
                Array.from(list || []).forEach(f => {
                    if (!TYPES.includes(f.type)) { ditolak.push(f.name + ' (bukan JPG/PNG/WebP)'); return; }
                    if (f.size > MAX_FILE) { ditolak.push(f.name + ' (' + (f.size / 1048576).toFixed(1) + 'MB, maks. 5MB)'); return; }
                    this.files.push(f);
                    this.previews.push(URL.createObjectURL(f));
                });
                if (ditolak.length) this.clientError = 'Foto tidak ditambahkan: ' + ditolak.join(', ') + '.';
            },
            remove(i) {
                URL.revokeObjectURL(this.previews[i]);
                this.previews.splice(i, 1);
                this.files.splice(i, 1);
            },
            hapusLama(i) { this.dihapus.push(...this.existing.splice(i, 1)); },
            hapusSemua() { this.dihapus.push(...this.existing); this.existing = []; },
            batalHapus() { this.existing = [...lama]; this.dihapus = []; },

            submit(form) {
                this.clientError = '';
                if (!this.title.trim()) {
                    this.clientError = 'Judul wajib diisi.';
                    const t = form.querySelector('#title');
                    t.focus();
                    t.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return;
                }
                if (this.files.length === 0 && this.existing.length === 0) {
                    this.clientError = 'Pilih minimal satu foto.';
                    return;
                }
                const total = this.files.reduce((n, f) => n + f.size, 0);
                if (total > MAX_TOTAL) {
                    this.clientError = 'Total ukuran foto ' + (total / 1048576).toFixed(1) + 'MB terlalu besar (maks. 38MB sekali simpan). Kurangi jumlah foto, lalu tambahkan sisanya lewat Edit.';
                    return;
                }
                // Masukkan foto yang dipilih ke input file, lalu kirim form
                const dt = new DataTransfer();
                this.files.forEach(f => dt.items.add(f));
                this.$refs.input.files = dt.files;
                this.sending = true;
                this.$nextTick(() => form.submit());
            },
        };
    }
</script>
@endpush
