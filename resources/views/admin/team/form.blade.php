@extends('admin.layouts.master')

@section('title', $team->exists ? 'Edit Anggota Tim' : 'Tambah Anggota Tim')
@section('page_title', $team->exists ? 'Edit Anggota Tim' : 'Tambah Anggota Tim')

@include('admin.partials.form-modern-style')

@push('styles')
<style>
    .tf-photo { display: flex; flex-wrap: wrap; align-items: center; gap: 1.25rem; }
    .tf-photo__info { flex: 1; min-width: 200px; }
    .tf-drop { position: relative; width: 120px; height: 150px; flex-shrink: 0; border: 2px dashed #cbd5e1; border-radius: 16px; background: #f8fafc; overflow: hidden; cursor: pointer; transition: border-color .15s, background-color .15s; }
    .tf-drop:hover, .tf-drop.is-drag { border-color: #0A6AC9; background: #f0f6fd; }
    .tf-drop img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: top; }
    /* Ada foto: kotak mengikuti ukuran & rasio foto (tidak dipotong) */
    .tf-drop.has-photo { width: auto; height: auto; border: 1px solid #e2e8f0; border-radius: 12px; background: #fff; box-shadow: 0 1px 3px rgba(16,24,40,.08); }
    .tf-drop.has-photo img { position: static; display: block; width: auto; height: auto; max-width: 220px; max-height: 180px; object-fit: contain; }
    .tf-drop__empty { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .3rem; color: #94a3b8; text-align: center; padding: .5rem; }
    .tf-drop__overlay { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; gap: .4rem; background: rgba(15,23,42,.45); color: #fff; font-size: .78rem; font-weight: 600; opacity: 0; transition: opacity .15s; }
    .tf-drop:hover .tf-drop__overlay { opacity: 1; }
    .tf-btn { display: inline-flex; align-items: center; gap: .4rem; padding: .45rem .8rem; border-radius: 8px; font-size: .75rem; font-weight: 600; transition: background-color .12s; }

    .tf-textarea { width: 100%; padding: .8rem 1rem; border: 1px solid #e2e8f0; border-radius: 12px; background: #f8fafc; font-size: .9rem; line-height: 1.65; color: #0f172a; resize: vertical; outline: none; transition: border-color .15s, box-shadow .15s, background-color .15s; }
    .tf-textarea:focus { background: #fff; border-color: #0A6AC9; box-shadow: 0 0 0 4px rgba(10,106,201,.12); }
    .tf-textarea.is-invalid { border-color: #fca5a5; background: #fef2f2; }

    .tf-stepper { display: inline-flex; align-items: center; border: 1px solid #e2e8f0; border-radius: 12px; background: #f8fafc; overflow: hidden; }
    .tf-stepper button { width: 42px; height: 44px; display: flex; align-items: center; justify-content: center; color: #64748b; font-size: 16px; transition: background-color .12s, color .12s; }
    .tf-stepper button:hover:not(:disabled) { background: #eef2f7; color: #0A6AC9; }
    .tf-stepper button:disabled { opacity: .35; cursor: default; }
    .tf-stepper input { width: 64px; height: 44px; text-align: center; border: 0 !important; border-left: 1px solid #e2e8f0 !important; border-right: 1px solid #e2e8f0 !important; background: #fff; font-size: .95rem; font-weight: 600; color: #0f172a; outline: none !important; box-shadow: none !important; -moz-appearance: textfield; }
    .tf-stepper input::-webkit-outer-spin-button, .tf-stepper input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    .tf-pos { display: flex; flex-direction: column; gap: .35rem; margin-top: .75rem; }
    .tf-pos__row { display: flex; align-items: center; gap: .5rem; font-size: .8rem; color: #475569; padding: .45rem .7rem; border-radius: 10px; background: #f8fafc; border: 1px solid #f1f5f9; }
    .tf-pos__row.is-self { background: #eef4fc; border-color: #bcd6f5; color: #0A6AC9; font-weight: 600; }
    .tf-pos__num { width: 22px; height: 22px; border-radius: 6px; background: #fff; border: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: center; font-size: .7rem; font-weight: 700; flex-shrink: 0; }
</style>
@endpush

@section('content')
@php
    $photoUrl = $team->photo ? asset('storage/' . $team->photo) : null;
    // Anggota lain per kategori (untuk petunjuk posisi urutan)
    $anggota = collect($members ?? [])->sortBy('sort_order')->values()
        ->map(fn ($m) => ['name' => $m->name, 'position' => $m->position, 'category' => $m->category]);
@endphp

<form method="POST"
      action="{{ $team->exists ? route('admin.team.update', $team) : route('admin.team.store') }}"
      enctype="multipart/form-data"
      class="mf-wrap"
      x-data="teamForm({
          kategori: @js(old('category', $team->category) ?? ''),
          urutan: @js((int) old('sort_order', $team->sort_order ?: 1)),
          foto: @js($photoUrl),
          nama: @js(old('name', $team->name) ?? ''),
          bio: @js(old('biography', $team->biography) ?? ''),
          anggota: @js($anggota),
      })"
      @submit="kirim($event)">
    @csrf
    @if($team->exists)
        @method('PUT')
    @endif

    {{-- Judul halaman --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <h2 class="font-heading font-bold text-gray-900 text-lg">{{ $team->exists ? 'Edit Anggota Tim' : 'Tambah Anggota Tim' }}</h2>
            <p class="text-sm text-gray-500">Anggota Direksi & Komisaris tampil di halaman Profil website.</p>
        </div>
        <a href="{{ route('admin.team.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 border border-gray-200 bg-white text-gray-600 text-sm font-medium rounded-xl hover:bg-gray-50 transition-colors">
            <i class="fi fi-rs-arrow-left text-sm"></i>
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="mf-alert mb-5">
            <p class="font-medium">Data anggota belum tersimpan, periksa kembali isian berikut:</p>
            <ul style="list-style:disc;padding-left:1.25rem;margin-top:.25rem">
                @foreach ($errors->all() as $msg)
                    <li>{{ $msg }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="mf-alert mb-5" x-show="error" x-cloak x-text="error"></div>

    <div class="mf-stack">
        {{-- ===== Informasi anggota ===== --}}
        <div class="mf-card">
            <div class="mf-card__head">
                <div class="mf-card__icon" style="background:#eef4fc"><i class="fi fi-rs-users" style="color:#0A6AC9"></i></div>
                <div>
                    <h3 class="font-heading font-semibold text-gray-900 text-sm">Informasi Anggota</h3>
                    <p class="text-xs text-gray-400">Foto, kategori, nama, dan jabatan</p>
                </div>
            </div>
            <div class="mf-card__body space-y-5">
                {{-- Foto --}}
                <div>
                    <label class="mf-label">Foto <span class="text-gray-400 font-normal">(opsional)</span></label>
                    <div class="tf-photo">
                        <div class="tf-drop" :class="{ 'is-drag': drag, 'has-photo': foto }" title="Klik atau tarik foto ke sini"
                             @click="document.getElementById('photo').click()"
                             @dragover.prevent="drag = true" @dragleave.prevent="drag = false"
                             @drop.prevent="drag = false; pilihFoto($event.dataTransfer.files)">
                            <template x-if="foto"><img :src="foto" alt="Foto anggota" x-on:error="foto = null"></template>
                            <template x-if="foto"><div class="tf-drop__overlay"><i class="fi fi-rs-camera"></i> Ganti</div></template>
                            <div class="tf-drop__empty" x-show="!foto">
                                <i class="fi fi-rs-user" style="font-size:30px"></i>
                                <span class="text-xs font-medium">Klik / tarik foto</span>
                            </div>
                        </div>
                        <div class="tf-photo__info">
                            <div class="flex flex-wrap gap-2">
                                <button type="button" class="tf-btn" style="background:#eef4fc;color:#0A6AC9" @click="document.getElementById('photo').click()">
                                    <i class="fi fi-rs-upload"></i> <span x-text="foto ? 'Ganti Foto' : 'Pilih Foto'"></span>
                                </button>
                                <button type="button" class="tf-btn text-red-600 bg-red-50 hover:bg-red-100" x-show="foto" @click="hapusFoto()">
                                    <i class="fi fi-rs-trash"></i> Hapus
                                </button>
                            </div>
                            <p class="mf-hint">JPG, PNG, atau WebP. Maks. 5MB. Disarankan foto potret (tegak) dengan latar polos.</p>
                            <p class="mf-error" x-show="fotoError" x-text="fotoError" x-cloak></p>
                            <p class="text-xs mt-1" style="color:#d97706" x-show="fotoHapus" x-cloak>Foto akan dihapus setelah Anda klik Simpan.</p>
                            @error('photo') <p class="mf-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp" class="hidden" @change="pilihFoto($event.target.files)">
                    <input type="hidden" name="remove_photo" :value="fotoHapus ? 1 : 0">
                </div>

                {{-- Kategori --}}
                <div>
                    <label class="mf-label">Kategori <span style="color:#ef4444">*</span></label>
                    <input type="hidden" name="category" :value="kategori">
                    <div class="mf-options" style="grid-template-columns:repeat(2, minmax(0, 1fr))">
                        <button type="button" class="mf-option" :class="kategori === 'direksi' && 'is-active'" @click="kategori = 'direksi'">
                            <span class="mf-option__icon" style="background:#eef4fc"><i class="fi fi-rs-briefcase" style="color:#0A6AC9"></i></span>
                            Direksi
                            <i class="fi fi-rs-check ml-auto" x-show="kategori === 'direksi'" x-cloak></i>
                        </button>
                        <button type="button" class="mf-option" :class="kategori === 'komisaris' && 'is-active'" @click="kategori = 'komisaris'">
                            <span class="mf-option__icon" style="background:#fdf6e7"><i class="fi fi-rs-shield-check" style="color:#b7862e"></i></span>
                            Komisaris
                            <i class="fi fi-rs-check ml-auto" x-show="kategori === 'komisaris'" x-cloak></i>
                        </button>
                    </div>
                    @error('category') <p class="mf-error">{{ $message }}</p> @enderror
                </div>

                {{-- Nama --}}
                <div>
                    <label for="name" class="mf-label">Nama Lengkap <span style="color:#ef4444">*</span></label>
                    <div class="mf-field @error('name') is-invalid @enderror">
                        <i class="fi fi-rs-user mf-field__icon"></i>
                        <input type="text" id="name" name="name" maxlength="255" x-model="nama" value="{{ old('name', $team->name) }}"
                               class="mf-field__input" placeholder="Contoh: Faisal Ilyas, S.E., M.M.">
                    </div>
                    @error('name') <p class="mf-error">{{ $message }}</p> @else <p class="mf-hint">Tulis lengkap dengan gelar.</p> @enderror
                </div>

                {{-- Jabatan --}}
                <div>
                    <label for="position" class="mf-label">Jabatan <span style="color:#ef4444">*</span></label>
                    <div class="mf-field @error('position') is-invalid @enderror">
                        <i class="fi fi-rs-id-badge mf-field__icon"></i>
                        <input type="text" id="position" name="position" maxlength="255" value="{{ old('position', $team->position) }}"
                               class="mf-field__input" placeholder="Contoh: Direktur Utama">
                    </div>
                    @error('position') <p class="mf-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- ===== Biografi ===== --}}
        <div class="mf-card">
            <div class="mf-card__head">
                <div class="mf-card__icon" style="background:#f5f3ff"><i class="fi fi-rs-document" style="color:#7c3aed"></i></div>
                <div>
                    <h3 class="font-heading font-semibold text-gray-900 text-sm">Biografi <span class="text-gray-400 font-normal">(opsional)</span></h3>
                    <p class="text-xs text-gray-400">Tampil di halaman detail anggota di website</p>
                </div>
            </div>
            <div class="mf-card__body">
                <textarea id="biography" name="biography" rows="8" x-model="bio"
                          class="tf-textarea @error('biography') is-invalid @enderror"
                          placeholder="Tuliskan riwayat pendidikan, pengalaman kerja, dan profil singkat...">{{ old('biography', $team->biography) }}</textarea>
                <div class="flex justify-between gap-3 mt-1">
                    @error('biography') <p class="mf-error">{{ $message }}</p> @else <p class="mf-hint">Tekan Enter untuk membuat paragraf / baris baru.</p> @enderror
                    <p class="mf-hint" style="white-space:nowrap"><span x-text="bio.trim() ? bio.trim().split(/\s+/).length : 0"></span> kata</p>
                </div>
            </div>
        </div>

        {{-- ===== Urutan tampil ===== --}}
        <div class="mf-card">
            <div class="mf-card__head">
                <div class="mf-card__icon" style="background:#ecfdf5"><i class="fi fi-rs-sort-amount-down" style="color:#10b981"></i></div>
                <div>
                    <h3 class="font-heading font-semibold text-gray-900 text-sm">Urutan Tampil</h3>
                    <p class="text-xs text-gray-400">Posisi di antara anggota <span x-text="kategori ? (kategori === 'direksi' ? 'Direksi' : 'Komisaris') : 'sekategori'"></span></p>
                </div>
            </div>
            <div class="mf-card__body">
                <div class="flex flex-wrap items-center gap-3">
                    <div class="tf-stepper">
                        <button type="button" :disabled="urutan <= 1" @click="urutan = Math.max(1, urutan - 1)" title="Naikkan"><i class="fi fi-rs-minus-small"></i></button>
                        <input type="number" id="sort_order" name="sort_order" min="1" :max="slot" x-model.number="urutan"
                               @change="urutan = Math.min(slot, Math.max(1, urutan || 1))">
                        <button type="button" :disabled="urutan >= slot" @click="urutan = Math.min(slot, urutan + 1)" title="Turunkan"><i class="fi fi-rs-plus-small"></i></button>
                    </div>
                    <span class="text-sm text-gray-500">dari <b x-text="slot"></b> posisi</span>
                </div>
                @error('sort_order') <p class="mf-error">{{ $message }}</p> @enderror

                {{-- Pratinjau posisi --}}
                <div class="tf-pos" x-show="kategori">
                    <template x-for="(row, i) in daftarUrutan" :key="i">
                        <div class="tf-pos__row" :class="row.self && 'is-self'">
                            <span class="tf-pos__num" x-text="i + 1"></span>
                            <span class="truncate" x-text="row.name"></span>
                            <span class="text-gray-400 truncate" style="font-weight:400" x-show="row.position" x-text="'· ' + row.position"></span>
                            <span class="ml-auto text-xs" x-show="row.self">posisi ini</span>
                        </div>
                    </template>
                </div>
                <p class="mf-hint" x-show="!kategori">Pilih kategori dulu untuk melihat posisi urutan.</p>
            </div>
        </div>

        {{-- ===== Tombol ===== --}}
        <div class="mf-card">
            <div class="mf-actions">
                <a href="{{ route('admin.team.index') }}"
                   class="px-5 py-2.5 border border-gray-200 bg-white text-gray-600 text-sm font-medium rounded-xl hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit" :disabled="sending" :style="sending ? 'opacity:.65;cursor:wait' : ''"
                        class="inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-pema-500 hover:bg-pema-600 text-white text-sm font-semibold rounded-xl transition-all shadow-sm hover:shadow-md">
                    <i class="fi fi-rs-check text-sm"></i>
                    <span x-text="sending ? 'Menyimpan...' : @js($team->exists ? 'Simpan Perubahan' : 'Simpan Anggota')"></span>
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    function teamForm(awal) {
        return {
            kategori: awal.kategori,
            urutan: awal.urutan || 1,
            foto: awal.foto,
            nama: awal.nama,
            bio: awal.bio,
            anggota: awal.anggota,
            drag: false, fotoHapus: false, fotoError: '', sending: false, error: '',

            get lain() { return this.anggota.filter(a => a.category === this.kategori); },
            get slot() { return this.lain.length + 1; },
            get daftarUrutan() {
                const rows = this.lain.map(a => ({ name: a.name, position: a.position, self: false }));
                const pos = Math.min(Math.max(1, this.urutan || 1), rows.length + 1) - 1;
                rows.splice(pos, 0, { name: this.nama.trim() || '(anggota ini)', position: '', self: true });
                return rows;
            },

            init() { this.$watch('kategori', () => { if (this.urutan > this.slot) this.urutan = this.slot; }); },

            pilihFoto(list) {
                const f = list && list[0]; this.fotoError = '';
                if (!f) return;
                if (!['image/jpeg', 'image/png', 'image/webp'].includes(f.type)) { this.fotoError = 'Format foto harus JPG, PNG, atau WebP.'; return; }
                if (f.size > 5 * 1024 * 1024) { this.fotoError = 'Ukuran foto maksimal 5MB (foto ini ' + (f.size / 1048576).toFixed(1) + 'MB).'; return; }
                const dt = new DataTransfer(); dt.items.add(f); document.getElementById('photo').files = dt.files;
                this.foto = URL.createObjectURL(f); this.fotoHapus = false;
            },
            hapusFoto() { this.foto = null; this.fotoHapus = true; document.getElementById('photo').value = ''; },

            kirim(e) {
                this.error = '';
                const salah = !this.kategori ? 'Pilih kategori (Direksi atau Komisaris).'
                    : !this.nama.trim() ? 'Nama lengkap wajib diisi.'
                    : !document.getElementById('position').value.trim() ? 'Jabatan wajib diisi.' : '';
                if (salah) { e.preventDefault(); this.error = salah; window.scrollTo({ top: 0, behavior: 'smooth' }); return; }
                this.sending = true;
            },
        };
    }
</script>
@endpush
