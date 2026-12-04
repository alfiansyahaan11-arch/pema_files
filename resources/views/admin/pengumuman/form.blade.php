@extends('admin.layouts.master')

@section('title', isset($news) ? 'Edit Pengumuman' : 'Tambah Pengumuman')
@section('page_title', isset($news) ? 'Edit Pengumuman' : 'Tambah Pengumuman')

@push('styles')
<style>
    .af-grid { display: flex; flex-direction: column; gap: 1.25rem; max-width: 56rem; }
    .af-side { display: flex; flex-direction: column; gap: 1.25rem; }
    .af-side .af-card + .af-card { margin-top: 0; }
    .af-card { background: #fff; border: 1px solid #f1f5f9; border-radius: 1.25rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .af-card + .af-card { margin-top: 1.25rem; }
    .af-card__head { display: flex; align-items: center; gap: .75rem; padding: 1rem 1.25rem; border-bottom: 1px solid #f1f5f9; }
    .af-card__icon { width: 36px; height: 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .af-card__body { padding: 1.25rem; }
    .af-row { display: grid; gap: 1rem; grid-template-columns: 1fr; }
    .af-actions { display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: .75rem; padding: 1rem 1.25rem; border-radius: 1.25rem; }
    .af-label { display: block; font-size: .8125rem; font-weight: 600; color: #334155; margin-bottom: .4rem; }
    .af-hint { font-size: .75rem; color: #94a3b8; margin-top: .35rem; }
    .af-error { font-size: .75rem; color: #dc2626; margin-top: .35rem; }

    .af-field { position: relative; display: flex; align-items: center; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; transition: border-color .15s, box-shadow .15s, background-color .15s; }
    .af-field:hover { border-color: #cbd5e1; }
    .af-field:focus-within { background: #fff; border-color: #0A6AC9; box-shadow: 0 0 0 4px rgba(10,106,201,.12); }
    .af-field.is-invalid { border-color: #fca5a5; background: #fef2f2; }
    .af-field__icon { position: absolute; left: 14px; color: #94a3b8; font-size: 15px; display: flex; pointer-events: none; transition: color .15s; }
    .af-field:focus-within .af-field__icon { color: #0A6AC9; }
    .af-field__input { width: 100%; height: 46px; padding: 0 14px 0 42px; border: 0 !important; background: transparent; border-radius: 12px; font-size: .9rem; color: #0f172a; outline: none !important; box-shadow: none !important; }
    .af-field__input::placeholder { color: #94a3b8; }
    .af-title { height: 50px; font-size: .95rem; font-weight: 400; }

    /* Editor Trix */
    .af-editor trix-toolbar { background: #f8fafc; border: 1px solid #e2e8f0; border-bottom: 0; border-radius: 12px 12px 0 0; padding: 6px 8px; }
    .af-editor trix-toolbar .trix-button-group { border-color: #e2e8f0 !important; border-radius: 8px; background: #fff; margin-bottom: 0; }
    .af-editor trix-editor.trix-content { min-height: 150px; max-height: 360px; border: 1px solid #e2e8f0; border-radius: 0 0 12px 12px; padding: 1rem 1.1rem; font-size: .925rem; line-height: 1.7; background: #fff; }
    .af-editor trix-editor.trix-content:focus { border-color: #0A6AC9; box-shadow: 0 0 0 4px rgba(10,106,201,.12); outline: none; }
    .af-preview { min-height: 150px; padding: 1rem 1.1rem; border: 1px solid #e2e8f0; border-radius: 12px; background: #fff; font-size: .925rem; line-height: 1.7; color: #374151; }

    /* Tombol tab Tulis / Pratinjau */
    .af-tabs { display: inline-flex; padding: 3px; background: #f1f5f9; border-radius: 10px; gap: 2px; }
    .af-tab { padding: .3rem .75rem; border-radius: 8px; font-size: .75rem; font-weight: 600; color: #64748b; display: inline-flex; align-items: center; gap: .35rem; }
    .af-tab.is-active { background: #fff; color: #0A6AC9; box-shadow: 0 1px 2px rgba(16,24,40,.08); }

    /* Saklar publikasi */
    .af-switch { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: .85rem 1rem; border-radius: 12px; border: 1px solid #e2e8f0; cursor: pointer; transition: border-color .15s, background-color .15s; }
    .af-switch.is-on { border-color: #bbf7d0; background: #f0fdf4; }
    .af-switch__track { position: relative; width: 42px; height: 24px; border-radius: 9999px; background: #cbd5e1; flex-shrink: 0; transition: background-color .15s; }
    .af-switch.is-on .af-switch__track { background: #22c55e; }
    .af-switch__thumb { position: absolute; top: 3px; left: 3px; width: 18px; height: 18px; border-radius: 9999px; background: #fff; box-shadow: 0 1px 2px rgba(0,0,0,.2); transition: transform .15s; }
    .af-switch.is-on .af-switch__thumb { transform: translateX(18px); }

    /* Gambar & lampiran */
    .af-img { display: flex; flex-wrap: wrap; align-items: center; gap: 1rem; }
    .af-img__info { flex: 1; min-width: 200px; }
    .af-drop { position: relative; width: 176px; flex-shrink: 0; aspect-ratio: 4 / 3; border: 2px dashed #cbd5e1; border-radius: 14px; background: #f8fafc; overflow: hidden; cursor: pointer; transition: border-color .15s, background-color .15s; }
    .af-drop:hover, .af-drop.is-drag { border-color: #0A6AC9; background: #f0f6fd; }
    .af-drop img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
    .af-drop__empty { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .3rem; color: #64748b; text-align: center; padding: 1rem; }
    .af-drop__overlay { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; gap: .5rem; background: rgba(15,23,42,.45); color: #fff; font-size: .8rem; font-weight: 600; opacity: 0; transition: opacity .15s; }
    .af-drop:hover .af-drop__overlay { opacity: 1; }
    .af-file { display: flex; align-items: center; gap: .75rem; padding: .7rem .85rem; border: 1px solid #e2e8f0; border-radius: 12px; background: #f8fafc; }
    .af-file__icon { width: 36px; height: 36px; border-radius: 10px; background: #fff; border: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: center; color: #0A6AC9; flex-shrink: 0; }
    .af-btn-soft { display: inline-flex; align-items: center; gap: .4rem; padding: .45rem .8rem; border-radius: 8px; font-size: .75rem; font-weight: 600; transition: background-color .12s; }
</style>
@endpush

@section('content')
@include('partials.word-content-style')
@php
    $imageUrl = isset($news) && $news->image ? asset('storage/' . $news->image) : null;
    $docName  = isset($news) && $news->document_path ? ($news->document_name ?: basename($news->document_path)) : null;
    $docUrl   = isset($news) && $news->document_path ? asset('storage/' . $news->document_path) : null;
@endphp

<form action="{{ isset($news) ? route('admin.pengumuman.update', $news) : route('admin.pengumuman.store') }}"
      method="POST"
      enctype="multipart/form-data"
      x-data="{
          preview: false,
          contentHtml: @js(old('content', $news->content ?? '')),
          publish: @js((bool) old('is_published', $news->is_published ?? false)),
          sending: false,
          img: @js($imageUrl), imgRemove: false, imgDrag: false, imgError: '',
          docName: @js($docName), docNew: '', docError: '',
          pilihGambar(list) {
              const f = list && list[0]; this.imgError = '';
              if (!f) return;
              if (!['image/jpeg', 'image/png', 'image/gif', 'image/webp'].includes(f.type)) { this.imgError = 'Format gambar harus JPG, PNG, GIF, atau WebP.'; return; }
              if (f.size > 2 * 1024 * 1024) { this.imgError = 'Ukuran gambar maksimal 2MB (gambar ini ' + (f.size / 1048576).toFixed(1) + 'MB).'; return; }
              const dt = new DataTransfer(); dt.items.add(f); document.getElementById('image').files = dt.files;
              this.img = URL.createObjectURL(f); this.imgRemove = false;
          },
          hapusGambar() { this.img = null; this.imgRemove = true; document.getElementById('image').value = ''; },
          pilihDokumen(e) {
              const f = e.target.files[0]; this.docError = '';
              if (!f) return;
              if (f.size > 10 * 1024 * 1024) { this.docError = 'Ukuran dokumen maksimal 10MB.'; e.target.value = ''; return; }
              this.docNew = f.name;
          },
          batalDokumen() { this.docNew = ''; document.getElementById('document').value = ''; },
      }"
      @submit="sending = true">
    @csrf
    @if(isset($news))
        @method('PUT')
    @endif
    <input type="hidden" name="type" value="pengumuman">

    {{-- Judul halaman --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <h2 class="font-heading font-bold text-gray-900 text-lg">{{ isset($news) ? 'Edit Pengumuman' : 'Tambah Pengumuman Baru' }}</h2>
            <p class="text-sm text-gray-500">Pengumuman yang dipublikasikan tampil di halaman Pengumuman website.</p>
        </div>
        <a href="{{ route('admin.pengumuman.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 border border-gray-200 bg-white text-gray-600 text-sm font-medium rounded-xl hover:bg-gray-50 transition-colors">
            <i class="fi fi-rs-arrow-left text-sm"></i>
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-xl px-4 py-3 text-sm" style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c">
            <p class="font-medium">Pengumuman belum tersimpan, periksa kembali isian berikut:</p>
            <ul style="list-style:disc;padding-left:1.25rem;margin-top:.25rem">
                @foreach ($errors->all() as $msg)
                    <li>{{ $msg }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="af-grid">
        {{-- ===== Isi pengumuman ===== --}}
        <div class="af-card">
            <div class="af-card__head">
                <div class="af-card__icon" style="background:#fff7ed"><i class="fi fi-rs-megaphone" style="color:#f97316"></i></div>
                <div>
                    <h3 class="font-heading font-semibold text-gray-900 text-sm">Isi Pengumuman</h3>
                    <p class="text-xs text-gray-400">Judul dan isi lengkap pengumuman</p>
                </div>
            </div>
            <div class="af-card__body space-y-5">
                <div>
                    <label for="title" class="af-label">Judul <span style="color:#ef4444">*</span></label>
                    <div class="af-field @error('title') is-invalid @enderror">
                        <i class="fi fi-rs-text af-field__icon"></i>
                        <input type="text" id="title" name="title" maxlength="255" required
                               value="{{ old('title', $news->title ?? '') }}"
                               class="af-field__input af-title" placeholder="Contoh: Pengumuman Rekrutmen Pegawai 2026">
                    </div>
                    @error('title') <p class="af-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="content" class="af-label" style="margin-bottom:0">Konten <span style="color:#ef4444">*</span></label>
                        <div class="af-tabs">
                            <button type="button" class="af-tab" :class="!preview && 'is-active'" @click="preview = false"><i class="fi fi-rs-edit"></i> Tulis</button>
                            <button type="button" class="af-tab" :class="preview && 'is-active'" @click="preview = true"><i class="fi fi-rs-eye"></i> Pratinjau</button>
                        </div>
                    </div>
                    <input type="hidden" id="content" name="content" value="{{ old('content', $news->content ?? '') }}">
                    <div class="af-editor" x-show="!preview">
                        <trix-editor input="content" class="trix-content" placeholder="Tulis isi pengumuman di sini..."
                                     @trix-change="contentHtml = $event.target.value"></trix-editor>
                    </div>
                    <div x-show="preview" x-cloak class="af-preview word-content">
                        <div x-html="contentHtml || '<p style=&quot;color:#94a3b8&quot;>Belum ada konten.</p>'"></div>
                    </div>
                    @error('content') <p class="af-error">{{ $message }}</p> @enderror
                </div>

                {{-- Publikasi: tanggal, penulis, status --}}
                <div class="pt-5" style="border-top:1px solid #f1f5f9">
                    <div class="af-row">
                        <div>
                            <label for="date" class="af-label">Tanggal <span style="color:#ef4444">*</span></label>
                            <div class="af-field @error('date') is-invalid @enderror">
                                <i class="fi fi-rs-calendar af-field__icon"></i>
                                <input type="date" id="date" name="date" required
                                       value="{{ old('date', isset($news) && $news->date ? $news->date->format('Y-m-d') : now()->format('Y-m-d')) }}"
                                       class="af-field__input">
                            </div>
                            @error('date') <p class="af-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="author" class="af-label">Penulis <span style="color:#ef4444">*</span></label>
                            <div class="af-field @error('author') is-invalid @enderror">
                                <i class="fi fi-rs-user-pen af-field__icon"></i>
                                <input type="text" id="author" name="author" maxlength="255" required
                                       value="{{ old('author', $news->author ?? auth()->user()->name) }}"
                                       class="af-field__input" placeholder="Nama penulis">
                            </div>
                            @error('author') <p class="af-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- ===== Gambar & lampiran ===== --}}
        <div class="af-side">
            {{-- Gambar --}}
            <div class="af-card">
                <div class="af-card__head">
                    <div class="af-card__icon" style="background:#eef4fc"><i class="fi fi-rs-picture" style="color:#0A6AC9"></i></div>
                    <div>
                        <h3 class="font-heading font-semibold text-gray-900 text-sm">Gambar <span class="text-gray-400 font-normal">(opsional)</span></h3>
                        <p class="text-xs text-gray-400">JPG, PNG, GIF, WebP. Maks. 2MB</p>
                    </div>
                </div>
                <div class="af-card__body">
                    <div class="af-img">
                    <div class="af-drop" :class="imgDrag && 'is-drag'" title="Klik atau tarik gambar ke sini"
                         @click="document.getElementById('image').click()"
                         @dragover.prevent="imgDrag = true" @dragleave.prevent="imgDrag = false"
                         @drop.prevent="imgDrag = false; pilihGambar($event.dataTransfer.files)">
                        <template x-if="img"><img :src="img" alt="Pratinjau gambar" x-on:error="img = null"></template>
                        <template x-if="img"><div class="af-drop__overlay"><i class="fi fi-rs-camera"></i> Ganti</div></template>
                        <div class="af-drop__empty" x-show="!img">
                            <i class="fi fi-rs-cloud-upload" style="font-size:22px;color:#94a3b8"></i>
                            <p class="text-xs font-medium text-gray-500">Klik / tarik gambar</p>
                        </div>
                    </div>

                    <div class="af-img__info">
                        <div class="flex flex-wrap gap-2">
                            <button type="button" class="af-btn-soft" style="background:#eef4fc;color:#0A6AC9" @click="document.getElementById('image').click()">
                                <i class="fi fi-rs-upload"></i> <span x-text="img ? 'Ganti Gambar' : 'Pilih Gambar'"></span>
                            </button>
                            <button type="button" class="af-btn-soft text-red-600 bg-red-50 hover:bg-red-100" x-show="img" @click="hapusGambar()">
                                <i class="fi fi-rs-trash"></i> Hapus
                            </button>
                        </div>
                        <p class="af-hint">JPG, PNG, GIF, atau WebP. Maks. 2MB.</p>
                        <p class="af-error" x-show="imgError" x-text="imgError" x-cloak></p>
                        <p class="text-xs mt-1" style="color:#d97706" x-show="imgRemove" x-cloak>Gambar akan dihapus setelah disimpan.</p>
                        @error('image') <p class="af-error">{{ $message }}</p> @enderror
                    </div>
                    </div>

                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif,image/webp" class="hidden"
                           @change="pilihGambar($event.target.files)">
                    <input type="hidden" name="remove_image" :value="imgRemove ? 1 : 0">
                </div>
            </div>

            {{-- Lampiran --}}
            <div class="af-card">
                <div class="af-card__head">
                    <div class="af-card__icon" style="background:#f5f3ff"><i class="fi fi-rs-clip" style="color:#7c3aed"></i></div>
                    <div>
                        <h3 class="font-heading font-semibold text-gray-900 text-sm">Dokumen Lampiran <span class="text-gray-400 font-normal">(opsional)</span></h3>
                        <p class="text-xs text-gray-400">PDF, Word, Excel, PowerPoint. Maks. 10MB</p>
                    </div>
                </div>
                <div class="af-card__body space-y-3">
                    @if($docUrl)
                        <div class="af-file" x-show="!docNew">
                            <div class="af-file__icon"><i class="fi fi-rs-file"></i></div>
                            <div class="min-w-0 flex-1">
                                <a href="{{ $docUrl }}" target="_blank" class="block text-sm font-medium text-pema-600 hover:underline truncate" title="{{ $docName }}">{{ $docName }}</a>
                                <p class="text-xs text-gray-400">Dokumen saat ini</p>
                            </div>
                        </div>
                    @endif

                    <div class="af-file" x-show="docNew" x-cloak style="border-color:#c7d2fe;background:#eef2ff">
                        <div class="af-file__icon" style="color:#4f46e5"><i class="fi fi-rs-file-upload"></i></div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-gray-800 truncate" x-text="docNew"></p>
                            <p class="text-xs text-gray-500">{{ $docUrl ? 'Akan menggantikan dokumen saat ini' : 'Akan diunggah saat disimpan' }}</p>
                        </div>
                        <button type="button" class="text-gray-400 hover:text-red-500" title="Batal" @click="batalDokumen()"><i class="fi fi-rs-cross-small" style="font-size:18px"></i></button>
                    </div>

                    <input type="file" id="document" name="document" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx" class="hidden" @change="pilihDokumen($event)">
                    <button type="button" class="af-btn-soft" style="background:#f5f3ff;color:#7c3aed" @click="document.getElementById('document').click()">
                        <i class="fi fi-rs-upload"></i> {{ $docUrl ? 'Ganti Dokumen' : 'Pilih Dokumen' }}
                    </button>
                    <p class="af-error" x-show="docError" x-text="docError" x-cloak></p>
                    @error('document') <p class="af-error">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Publikasi --}}
            <div class="af-card">
                <div class="af-card__body">
                    <label class="af-switch" :class="publish && 'is-on'">
                        <div class="flex items-center gap-3">
                            <i class="fi fi-rs-paper-plane" :style="publish ? 'color:#16a34a' : 'color:#94a3b8'" style="font-size:18px;display:flex"></i>
                            <div>
                                <p class="text-sm font-semibold" :style="publish ? 'color:#15803d' : 'color:#334155'" x-text="publish ? 'Dipublikasikan' : 'Draf'"></p>
                                <p class="text-xs text-gray-400" x-text="publish ? 'Tampil di halaman Pengumuman website' : 'Disimpan sebagai draf, belum tampil di website'"></p>
                            </div>
                        </div>
                        <input type="checkbox" name="is_published" value="1" class="hidden" x-model="publish">
                        <span class="af-switch__track"><span class="af-switch__thumb"></span></span>
                    </label>
                </div>
            </div>
        </div>

        {{-- Tombol aksi (paling bawah) --}}
        <div class="af-card">
            <div class="af-actions">
                <a href="{{ route('admin.pengumuman.index') }}"
                   class="px-5 py-2.5 border border-gray-200 bg-white text-gray-600 text-sm font-medium rounded-xl hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit" :disabled="sending" :style="sending ? 'opacity:.65;cursor:wait' : ''"
                        class="inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-pema-500 hover:bg-pema-600 text-white text-sm font-semibold rounded-xl transition-all shadow-sm hover:shadow-md">
                    <i class="fi fi-rs-check text-sm"></i>
                    <span x-text="sending ? 'Menyimpan...' : @js(isset($news) ? 'Simpan Perubahan' : 'Simpan Pengumuman')"></span>
                </button>
            </div>
        </div>
    </div>
</form>
@endsection
