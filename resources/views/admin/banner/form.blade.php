@extends('admin.layouts.master')

@section('title', $banner->exists ? 'Edit Banner' : 'Tambah Banner')
@section('page_title', $banner->exists ? 'Edit Banner' : 'Tambah Banner')

@push('styles')
<style>
    .bf-wrap { max-width: 56rem; }
    .bf-card { background: #fff; border: 1px solid #f1f5f9; border-radius: 1.25rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .bf-card__head { display: flex; align-items: center; gap: .75rem; padding: 1rem 1.25rem; border-bottom: 1px solid #f1f5f9; }
    .bf-card__icon { width: 36px; height: 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .bf-card__body { padding: 1.25rem; }
    .bf-label { display: block; font-size: .8125rem; font-weight: 600; color: #334155; margin-bottom: .4rem; }
    .bf-hint { font-size: .75rem; color: #94a3b8; margin-top: .35rem; }
    .bf-error { font-size: .75rem; color: #dc2626; margin-top: .35rem; }

    .bf-field { position: relative; display: flex; align-items: center; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; transition: border-color .15s, box-shadow .15s, background-color .15s; }
    .bf-field:hover { border-color: #cbd5e1; }
    .bf-field:focus-within { background: #fff; border-color: #0A6AC9; box-shadow: 0 0 0 4px rgba(10,106,201,.12); }
    .bf-field.is-invalid { border-color: #fca5a5; background: #fef2f2; }
    .bf-field__icon { position: absolute; left: 14px; color: #94a3b8; font-size: 15px; display: flex; pointer-events: none; transition: color .15s; }
    .bf-field:focus-within .bf-field__icon { color: #0A6AC9; }
    .bf-field__input { width: 100%; height: 46px; padding: 0 14px 0 42px; border: 0 !important; background: transparent; border-radius: 12px; font-size: .9rem; color: #0f172a; outline: none !important; box-shadow: none !important; }
    .bf-field__input::placeholder { color: #94a3b8; }

    .bf-img { display: flex; flex-wrap: wrap; align-items: center; gap: 1rem; }
    .bf-img__info { flex: 1; min-width: 200px; }
    .bf-drop { position: relative; width: 160px; aspect-ratio: 1 / 1; flex-shrink: 0; border: 2px dashed #cbd5e1; border-radius: 14px; background: #f8fafc; overflow: hidden; cursor: pointer; transition: border-color .15s, background-color .15s; }
    .bf-drop:hover, .bf-drop.is-drag { border-color: #0A6AC9; background: #f0f6fd; }
    .bf-drop.is-invalid { border-color: #fca5a5; background: #fef2f2; }
    .bf-drop img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
    .bf-drop__empty { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .3rem; color: #64748b; text-align: center; padding: .75rem; }
    .bf-drop__overlay { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; gap: .5rem; background: rgba(15,23,42,.45); color: #fff; font-size: .8rem; font-weight: 600; opacity: 0; transition: opacity .15s; }
    .bf-drop:hover .bf-drop__overlay { opacity: 1; }
    .bf-btn-soft { display: inline-flex; align-items: center; gap: .4rem; padding: .45rem .8rem; border-radius: 8px; font-size: .75rem; font-weight: 600; transition: background-color .12s; }

    .bf-switch { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: .85rem 1rem; border-radius: 12px; border: 1px solid #e2e8f0; cursor: pointer; transition: border-color .15s, background-color .15s; }
    .bf-switch.is-on { border-color: #bbf7d0; background: #f0fdf4; }
    .bf-switch__track { position: relative; width: 42px; height: 24px; border-radius: 9999px; background: #cbd5e1; flex-shrink: 0; transition: background-color .15s; }
    .bf-switch.is-on .bf-switch__track { background: #22c55e; }
    .bf-switch__thumb { position: absolute; top: 3px; left: 3px; width: 18px; height: 18px; border-radius: 9999px; background: #fff; box-shadow: 0 1px 2px rgba(0,0,0,.2); transition: transform .15s; }
    .bf-switch.is-on .bf-switch__thumb { transform: translateX(18px); }

    .bf-actions { display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: .75rem; padding: 1rem 1.25rem; border-top: 1px solid #f1f5f9; background: #fcfcfd; border-radius: 0 0 1.25rem 1.25rem; }
</style>
@endpush

@section('content')
@php
    $imageUrl = $banner->image ? asset('storage/' . $banner->image) : null;
@endphp

<form method="POST"
      action="{{ $banner->exists ? route('admin.banner.update', $banner) : route('admin.banner.store') }}"
      enctype="multipart/form-data"
      class="bf-wrap"
      x-data="{
          img: @js($imageUrl), drag: false, error: '', sending: false,
          aktif: @js((bool) old('is_active', $banner->exists ? $banner->is_active : true)),
          wajib: @js(! $banner->exists),
          pilih(list) {
              const f = list && list[0]; this.error = '';
              if (!f) return;
              if (!['image/jpeg', 'image/png', 'image/webp'].includes(f.type)) { this.error = 'Format gambar harus JPG, PNG, atau WebP.'; return; }
              if (f.size > 5 * 1024 * 1024) { this.error = 'Ukuran gambar maksimal 5MB (gambar ini ' + (f.size / 1048576).toFixed(1) + 'MB).'; return; }
              const dt = new DataTransfer(); dt.items.add(f); document.getElementById('image').files = dt.files;
              this.img = URL.createObjectURL(f);
          },
          kirim(e) {
              if (this.wajib && !document.getElementById('image').files.length) { e.preventDefault(); this.error = 'Gambar banner wajib dipilih.'; return; }
              this.sending = true;
          },
      }"
      @submit="kirim($event)">
    @csrf
    @if($banner->exists)
        @method('PUT')
    @endif

    {{-- Judul halaman --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <h2 class="font-heading font-bold text-gray-900 text-lg">{{ $banner->exists ? 'Edit Banner' : 'Tambah Banner Baru' }}</h2>
            <p class="text-sm text-gray-500">Banner aktif tampil bergantian di halaman depan (beranda) website.</p>
        </div>
        <a href="{{ route('admin.banner.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 border border-gray-200 bg-white text-gray-600 text-sm font-medium rounded-xl hover:bg-gray-50 transition-colors">
            <i class="fi fi-rs-arrow-left text-sm"></i>
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-xl px-4 py-3 text-sm" style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c">
            <p class="font-medium">Banner belum tersimpan, periksa kembali isian berikut:</p>
            <ul style="list-style:disc;padding-left:1.25rem;margin-top:.25rem">
                @foreach ($errors->all() as $msg)
                    <li>{{ $msg }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bf-card">
        <div class="bf-card__head">
            <div class="bf-card__icon" style="background:#eef4fc"><i class="fi fi-rs-images" style="color:#0A6AC9"></i></div>
            <div>
                <h3 class="font-heading font-semibold text-gray-900 text-sm">Informasi Banner</h3>
                <p class="text-xs text-gray-400">Gambar, judul, urutan, dan status tampil</p>
            </div>
        </div>

        <div class="bf-card__body space-y-5">
            {{-- Gambar --}}
            <div>
                <label class="bf-label">Gambar Banner @if(! $banner->exists)<span style="color:#ef4444">*</span>@endif</label>
                <div class="bf-img">
                    <div class="bf-drop" :class="{ 'is-drag': drag, 'is-invalid': error }" title="Klik atau tarik gambar ke sini"
                         @click="document.getElementById('image').click()"
                         @dragover.prevent="drag = true" @dragleave.prevent="drag = false"
                         @drop.prevent="drag = false; pilih($event.dataTransfer.files)">
                        <template x-if="img"><img :src="img" alt="Pratinjau banner" x-on:error="img = null"></template>
                        <template x-if="img"><div class="bf-drop__overlay"><i class="fi fi-rs-camera"></i> Ganti</div></template>
                        <div class="bf-drop__empty" x-show="!img">
                            <i class="fi fi-rs-cloud-upload" style="font-size:22px;color:#94a3b8"></i>
                            <p class="text-xs font-medium text-gray-500">Klik / tarik gambar</p>
                        </div>
                    </div>

                    <div class="bf-img__info">
                        <button type="button" class="bf-btn-soft" style="background:#eef4fc;color:#0A6AC9" @click="document.getElementById('image').click()">
                            <i class="fi fi-rs-upload"></i> <span x-text="img ? 'Ganti Gambar' : 'Pilih Gambar'"></span>
                        </button>
                        <p class="bf-hint">JPG, PNG, atau WebP. Maks. 5MB.</p>
                        <p class="bf-hint">Rekomendasi ukuran <b style="color:#64748b">800 × 800 piksel</b> (rasio 1:1 / persegi).</p>
                        <p class="bf-error" x-show="error" x-text="error" x-cloak></p>
                        @error('image') <p class="bf-error">{{ $message }}</p> @enderror
                    </div>
                </div>
                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="hidden"
                       @change="pilih($event.target.files)">
            </div>

            {{-- Judul --}}
            <div>
                <label for="title" class="bf-label">Judul <span class="text-gray-400 font-normal">(opsional)</span></label>
                <div class="bf-field @error('title') is-invalid @enderror">
                    <i class="fi fi-rs-text bf-field__icon"></i>
                    <input type="text" id="title" name="title" maxlength="255" value="{{ old('title', $banner->title) }}"
                           class="bf-field__input" placeholder="Contoh: HUT PT PEMA ke-10">
                </div>
                @error('title') <p class="bf-error">{{ $message }}</p> @else <p class="bf-hint">Tidak ditampilkan di website, hanya untuk penanda di panel admin.</p> @enderror
            </div>

            {{-- Urutan --}}
            <div style="max-width:16rem">
                <label for="sort_order" class="bf-label">Urutan Tampil</label>
                <div class="bf-field @error('sort_order') is-invalid @enderror">
                    <i class="fi fi-rs-sort-amount-down bf-field__icon"></i>
                    <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $banner->sort_order ?? 0) }}"
                           class="bf-field__input" placeholder="0">
                </div>
                @error('sort_order') <p class="bf-error">{{ $message }}</p> @else <p class="bf-hint">Angka lebih kecil tampil lebih dulu.</p> @enderror
            </div>

            {{-- Status --}}
            <label class="bf-switch" :class="aktif && 'is-on'">
                <div class="flex items-center gap-3">
                    <i class="fi fi-rs-eye" :style="aktif ? 'color:#16a34a' : 'color:#94a3b8'" style="font-size:18px;display:flex"></i>
                    <div>
                        <p class="text-sm font-semibold" :style="aktif ? 'color:#15803d' : 'color:#334155'" x-text="aktif ? 'Aktif' : 'Nonaktif'"></p>
                        <p class="text-xs text-gray-400" x-text="aktif ? 'Tampil di halaman depan website' : 'Disimpan, tetapi tidak ditampilkan di website'"></p>
                    </div>
                </div>
                <input type="checkbox" name="is_active" value="1" class="hidden" x-model="aktif">
                <span class="bf-switch__track"><span class="bf-switch__thumb"></span></span>
            </label>
        </div>

        <div class="bf-actions">
            <a href="{{ route('admin.banner.index') }}"
               class="px-5 py-2.5 border border-gray-200 bg-white text-gray-600 text-sm font-medium rounded-xl hover:bg-gray-50 transition-colors">
                Batal
            </a>
            <button type="submit" :disabled="sending" :style="sending ? 'opacity:.65;cursor:wait' : ''"
                    class="inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-pema-500 hover:bg-pema-600 text-white text-sm font-semibold rounded-xl transition-all shadow-sm hover:shadow-md">
                <i class="fi fi-rs-check text-sm"></i>
                <span x-text="sending ? 'Menyimpan...' : @js($banner->exists ? 'Simpan Perubahan' : 'Simpan Banner')"></span>
            </button>
        </div>
    </div>
</form>
@endsection
