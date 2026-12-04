@extends('admin.layouts.master')

@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk')
@section('page_title', $product->exists ? 'Edit Produk' : 'Tambah Produk')

@push('styles')
<style>
    .pf-grid { max-width: 56rem; }
    .pf-img { display: flex; flex-wrap: wrap; align-items: center; gap: 1rem; }
    .pf-img__info { flex: 1; min-width: 200px; }
    .pf-card { background: #fff; border: 1px solid #f1f5f9; border-radius: 1.25rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .pf-card__head { display: flex; align-items: center; gap: .75rem; padding: 1rem 1.25rem; border-bottom: 1px solid #f1f5f9; }
    .pf-card__icon { width: 36px; height: 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .pf-card__body { padding: 1.25rem; }
    .pf-row { display: grid; gap: 1rem; grid-template-columns: 1fr; }
    @media (min-width: 640px) { .pf-row { grid-template-columns: 1fr 1fr; } }
    .pf-label { display: block; font-size: .8125rem; font-weight: 600; color: #334155; margin-bottom: .4rem; }
    .pf-hint { font-size: .75rem; color: #94a3b8; margin-top: .35rem; }
    .pf-error { font-size: .75rem; color: #dc2626; margin-top: .35rem; }
    .pf-combo__toggle { position: absolute; right: 6px; top: 50%; transform: translateY(-50%); width: 34px; height: 34px; display: flex; align-items: center; justify-content: center; border-radius: 8px; color: #64748b; font-size: 18px; transition: background-color .12s, transform .15s; }
    .pf-combo__toggle:hover { background: #eef2f7; color: #0f172a; }
    .pf-combo__toggle.is-open i { transform: rotate(180deg); }
    .pf-combo__toggle i { display: flex; transition: transform .15s; }
    .pf-combo__list { position: absolute; z-index: 30; left: 0; right: 0; top: calc(100% + 6px); max-height: 260px; overflow-y: auto; background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: 0 16px 32px -12px rgba(15,23,42,.22); padding: 4px; }
    .pf-combo__item { width: 100%; display: flex; align-items: center; justify-content: space-between; gap: .5rem; padding: .55rem .75rem; border-radius: 8px; font-size: .875rem; color: #334155; text-align: left; }
    .pf-combo__item.is-active { background: #f1f5f9; }
    .pf-combo__item.is-selected { color: #0A6AC9; font-weight: 600; }
    .pf-combo__item i { display: flex; font-size: 13px; }
    .pf-combo__empty { padding: .6rem .75rem; font-size: .8rem; color: #64748b; }

    .pf-field { position: relative; display: flex; align-items: center; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; transition: border-color .15s, box-shadow .15s, background-color .15s; }
    .pf-field:hover { border-color: #cbd5e1; }
    .pf-field:focus-within { background: #fff; border-color: #0A6AC9; box-shadow: 0 0 0 4px rgba(10,106,201,.12); }
    .pf-field.is-invalid { border-color: #fca5a5; background: #fef2f2; }
    .pf-field__icon { position: absolute; left: 14px; color: #94a3b8; font-size: 15px; display: flex; pointer-events: none; transition: color .15s; }
    .pf-field:focus-within .pf-field__icon { color: #0A6AC9; }
    .pf-field__input { width: 100%; height: 46px; padding: 0 14px 0 42px; border: 0 !important; background: transparent; border-radius: 12px; font-size: .9rem; color: #0f172a; outline: none !important; box-shadow: none !important; }
    .pf-field__input::placeholder { color: #94a3b8; }

    .pf-drop { position: relative; width: 176px; aspect-ratio: 4 / 3; flex-shrink: 0; border: 2px dashed #cbd5e1; border-radius: 14px; background: #f8fafc; overflow: hidden; cursor: pointer; transition: border-color .15s, background-color .15s; }
    .pf-drop:hover, .pf-drop.is-drag { border-color: #0A6AC9; background: #f0f6fd; }
    .pf-drop img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
    .pf-drop__empty { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .4rem; color: #64748b; text-align: center; padding: 1rem; }
    .pf-drop__overlay { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; gap: .5rem; background: rgba(15,23,42,.45); color: #fff; font-size: .8rem; font-weight: 600; opacity: 0; transition: opacity .15s; }
    .pf-drop:hover .pf-drop__overlay { opacity: 1; }

    .pf-actions { display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: .75rem; padding: 1rem 1.25rem; border-top: 1px solid #f1f5f9; background: #fcfcfd; border-radius: 0 0 1.25rem 1.25rem; }
</style>
@endpush

@section('content')
@php
    $gambarUrl = $product->gambar ? asset('storage/' . $product->gambar) : null;
@endphp

<form method="POST"
      action="{{ $product->exists ? route('admin.produk.update', $product) : route('admin.produk.store') }}"
      enctype="multipart/form-data"
      x-data="{
          preview: @js($gambarUrl), hapus: false, drag: false, error: '', sending: false,
          pilih(list) {
              const f = list && list[0];
              this.error = '';
              if (!f) return;
              if (!['image/jpeg', 'image/png', 'image/webp'].includes(f.type)) { this.error = 'Format gambar harus JPG, PNG, atau WebP.'; return; }
              if (f.size > 5 * 1024 * 1024) { this.error = 'Ukuran gambar maksimal 5MB (gambar ini ' + (f.size / 1048576).toFixed(1) + 'MB).'; return; }
              const dt = new DataTransfer(); dt.items.add(f);
              document.getElementById('gambar').files = dt.files;
              this.preview = URL.createObjectURL(f);
              this.hapus = false;
          },
          buang() { this.preview = null; this.hapus = true; document.getElementById('gambar').value = ''; },
      }"
      @submit="sending = true">
    @csrf
    @if($product->exists)
        @method('PUT')
    @endif

    {{-- Judul halaman --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <h2 class="font-heading font-bold text-gray-900 text-lg">{{ $product->exists ? 'Edit Produk' : 'Tambah Produk Baru' }}</h2>
            <p class="text-sm text-gray-500">{{ $product->exists ? 'Perbarui informasi produk vendor / UMKM.' : 'Tambahkan produk vendor / UMKM yang tampil di halaman Produk website.' }}</p>
        </div>
        <a href="{{ route('admin.produk.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 border border-gray-200 bg-white text-gray-600 text-sm font-medium rounded-xl hover:bg-gray-50 transition-colors">
            <i class="fi fi-rs-arrow-left text-sm"></i>
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-xl px-4 py-3 text-sm" style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c">
            <p class="font-medium">Produk belum tersimpan, periksa kembali isian berikut:</p>
            <ul style="list-style:disc;padding-left:1.25rem;margin-top:.25rem">
                @foreach ($errors->all() as $msg)
                    <li>{{ $msg }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="pf-grid">
        {{-- Kolom kiri: informasi produk --}}
        <div class="pf-card">
            <div class="pf-card__head">
                <div class="pf-card__icon" style="background:#ecfdf5"><i class="fi fi-rs-shopping-bag" style="color:#10b981"></i></div>
                <div>
                    <h3 class="font-heading font-semibold text-gray-900 text-sm">Informasi Produk</h3>
                    <p class="text-xs text-gray-400">Data yang tampil pada kartu produk di website</p>
                </div>
            </div>

            <div class="pf-card__body space-y-5">
                <div>
                    <label for="nama" class="pf-label">Nama Produk <span style="color:#ef4444">*</span></label>
                    <div class="pf-field @error('nama') is-invalid @enderror">
                        <i class="fi fi-rs-box-open pf-field__icon"></i>
                        <input type="text" id="nama" name="nama" value="{{ old('nama', $product->nama) }}" required maxlength="255"
                               class="pf-field__input" placeholder="Contoh: Kopi Gayo Arabika">
                    </div>
                    @error('nama') <p class="pf-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="vendor" class="pf-label">Nama Vendor / UMKM</label>
                    <div class="pf-field @error('vendor') is-invalid @enderror">
                        <i class="fi fi-rs-shop pf-field__icon"></i>
                        <input type="text" id="vendor" name="vendor" value="{{ old('vendor', $product->vendor) }}" maxlength="255"
                               class="pf-field__input" placeholder="Contoh: UMKM Mitra Tani Aceh Tengah">
                    </div>
                    @error('vendor') <p class="pf-error">{{ $message }}</p> @enderror
                </div>

                {{-- Gambar produk --}}
                <div>
                    <label class="pf-label">Gambar Produk</label>
                    <div class="pf-img">
                        <div class="pf-drop" :class="drag && 'is-drag'" title="Klik atau tarik gambar ke sini"
                             @click="document.getElementById('gambar').click()"
                             @dragover.prevent="drag = true" @dragleave.prevent="drag = false"
                             @drop.prevent="drag = false; pilih($event.dataTransfer.files)">
                            <template x-if="preview">
                                <img :src="preview" alt="Pratinjau gambar produk" x-on:error="preview = null">
                            </template>
                            <template x-if="preview">
                                <div class="pf-drop__overlay"><i class="fi fi-rs-camera"></i> Ganti</div>
                            </template>
                            <div class="pf-drop__empty" x-show="!preview">
                                <i class="fi fi-rs-cloud-upload" style="font-size:22px;color:#94a3b8"></i>
                                <p class="text-xs font-medium text-gray-500">Klik / tarik gambar</p>
                            </div>
                        </div>

                        <div class="pf-img__info">
                            <div class="flex flex-wrap gap-2">
                                <button type="button" @click="document.getElementById('gambar').click()"
                                        class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold rounded-lg transition-colors"
                                        style="background:#eef4fc;color:#0A6AC9">
                                    <i class="fi fi-rs-upload"></i>
                                    <span x-text="preview ? 'Ganti Gambar' : 'Pilih Gambar'"></span>
                                </button>
                                <button type="button" x-show="preview" @click="buang()"
                                        class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition-colors">
                                    <i class="fi fi-rs-trash"></i>
                                    Hapus
                                </button>
                            </div>
                            <p class="pf-hint">JPG, PNG, atau WebP. Maks. 5MB. Disarankan rasio 4:3 (landscape).</p>
                            <p class="pf-error" x-show="error" x-text="error" x-cloak></p>
                            <p class="text-xs mt-1" style="color:#d97706" x-show="hapus" x-cloak>Gambar akan dihapus setelah Anda klik Simpan.</p>
                            @error('gambar') <p class="pf-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <input type="file" id="gambar" name="gambar" accept="image/jpeg,image/png,image/webp" class="hidden"
                           @change="pilih($event.target.files)">
                    <input type="hidden" name="remove_gambar" :value="hapus ? 1 : 0">
                </div>

                <div class="pf-row">
                    <div>
                        <label for="kategori" class="pf-label">Kategori</label>
                        {{-- Dropdown kategori: klik panah untuk melihat semua referensi, atau ketik untuk mencari / kategori baru --}}
                        <div class="relative"
                             x-data="{
                                 open: false,
                                 nilai: @js(old('kategori', $product->kategori) ?? ''),
                                 cari: '',
                                 daftar: @js($kategoriList->values()),
                                 aktif: -1,
                                 get hasil() {
                                     const q = this.cari.trim().toLowerCase();
                                     return q ? this.daftar.filter(k => k.toLowerCase().includes(q)) : this.daftar;
                                 },
                                 buka(semua) { if (semua) this.cari = ''; this.open = true; this.aktif = -1; },
                                 pilih(k) { this.nilai = k; this.cari = ''; this.open = false; },
                                 gerak(d) { if (!this.open) return this.buka(true); const n = this.hasil.length; if (n) this.aktif = (this.aktif + d + n) % n; },
                                 enter(e) { if (this.open && this.aktif >= 0) { e.preventDefault(); this.pilih(this.hasil[this.aktif]); } },
                             }"
                             @click.outside="open = false" @keydown.escape="open = false">
                            <div class="pf-field @error('kategori') is-invalid @enderror">
                                <i class="fi fi-rs-apps pf-field__icon"></i>
                                <input type="text" id="kategori" name="kategori" maxlength="100" autocomplete="off"
                                       class="pf-field__input" style="padding-right:44px" placeholder="Pilih atau ketik kategori"
                                       x-model="nilai"
                                       @input="cari = nilai; buka(false)"
                                       @focus="buka(true)"
                                       @keydown.arrow-down.prevent="gerak(1)" @keydown.arrow-up.prevent="gerak(-1)"
                                       @keydown.enter="enter($event)">
                                <button type="button" tabindex="-1" class="pf-combo__toggle" :class="open && 'is-open'"
                                        @click="open ? open = false : (buka(true), document.getElementById('kategori').focus())" title="Lihat semua kategori">
                                    <i class="fi fi-rs-angle-small-down"></i>
                                </button>
                            </div>

                            <ul class="pf-combo__list" x-show="open" x-cloak x-transition.opacity.duration.100ms>
                                <template x-for="(k, i) in hasil" :key="k">
                                    <li>
                                        <button type="button" class="pf-combo__item" :class="{ 'is-active': i === aktif, 'is-selected': k === nilai }"
                                                @mouseenter="aktif = i" @click="pilih(k)">
                                            <span x-text="k"></span>
                                            <i class="fi fi-rs-check" x-show="k === nilai"></i>
                                        </button>
                                    </li>
                                </template>
                                <li x-show="hasil.length === 0" class="pf-combo__empty">
                                    Kategori baru "<span x-text="cari"></span>" akan dibuat saat disimpan.
                                </li>
                            </ul>
                        </div>
                        @error('kategori') <p class="pf-error">{{ $message }}</p> @else <p class="pf-hint">Klik panah untuk memilih, atau ketik kategori baru.</p> @enderror
                    </div>

                    <div>
                        <label for="harga" class="pf-label">Harga</label>
                        <div class="pf-field @error('harga') is-invalid @enderror">
                            <i class="fi fi-rs-tags pf-field__icon"></i>
                            <input type="text" id="harga" name="harga" value="{{ old('harga', $product->harga) }}" maxlength="100"
                                   class="pf-field__input" placeholder="Contoh: Rp 85.000 / 250gr">
                        </div>
                        @error('harga') <p class="pf-error">{{ $message }}</p> @else <p class="pf-hint">Boleh disertai satuan, mis. "/ 250gr".</p> @enderror
                    </div>
                </div>

                <div style="max-width:16rem">
                    <label for="sort_order" class="pf-label">Urutan Tampil</label>
                    <div class="pf-field @error('sort_order') is-invalid @enderror">
                        <i class="fi fi-rs-sort-amount-down pf-field__icon"></i>
                        <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $product->sort_order) }}"
                               class="pf-field__input" placeholder="0">
                    </div>
                    @error('sort_order') <p class="pf-error">{{ $message }}</p> @else <p class="pf-hint">Angka lebih kecil tampil lebih dulu.</p> @enderror
                </div>
            </div>

            <div class="pf-actions">
                <a href="{{ route('admin.produk.index') }}"
                   class="px-5 py-2.5 border border-gray-200 bg-white text-gray-600 text-sm font-medium rounded-xl hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit" :disabled="sending" :style="sending ? 'opacity:.65;cursor:wait' : ''"
                        class="inline-flex items-center gap-2 px-6 py-2.5 bg-pema-500 hover:bg-pema-600 text-white text-sm font-semibold rounded-xl transition-all duration-200 shadow-sm hover:shadow-md">
                    <i class="fi fi-rs-check text-sm"></i>
                    <span x-text="sending ? 'Menyimpan...' : @js($product->exists ? 'Simpan Perubahan' : 'Simpan Produk')"></span>
                </button>
            </div>
        </div>

    </div>
</form>
@endsection
