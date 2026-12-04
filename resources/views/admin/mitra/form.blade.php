@extends('admin.layouts.master')

@section('title', $partner->exists ? 'Edit Mitra Kerja' : 'Tambah Mitra Kerja')
@section('page_title', $partner->exists ? 'Edit Mitra Kerja' : 'Tambah Mitra Kerja')

@include('admin.partials.form-modern-style')

@section('content')
@php
    $logoUrl = $partner->logo ? asset('storage/' . $partner->logo) : null;
    $mitraLain = collect($partners ?? [])->sortBy('sort_order')->values()->map(fn ($p) => ['name' => $p->name]);
@endphp

<form method="POST"
      action="{{ $partner->exists ? route('admin.mitra.update', $partner) : route('admin.mitra.store') }}"
      enctype="multipart/form-data"
      class="mf-wrap"
      x-data="mitraForm({
          logo: @js($logoUrl),
          nama: @js(old('name', $partner->name) ?? ''),
          caption: @js(old('caption', $partner->caption) ?? ''),
          website: @js(old('website', $partner->website) ?? ''),
          urutan: @js((int) old('sort_order', $partner->sort_order ?: ($mitraLain->count() + 1))),
          lain: @js($mitraLain),
      })"
      @submit="kirim($event)">
    @csrf
    @if($partner->exists)
        @method('PUT')
    @endif

    {{-- Judul halaman --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <h2 class="font-heading font-bold text-gray-900 text-lg">{{ $partner->exists ? 'Edit Mitra Kerja' : 'Tambah Mitra Kerja' }}</h2>
            <p class="text-sm text-gray-500">Logo mitra kerja tampil di bagian Mitra Kerja halaman depan website.</p>
        </div>
        <a href="{{ route('admin.mitra.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 border border-gray-200 bg-white text-gray-600 text-sm font-medium rounded-xl hover:bg-gray-50 transition-colors">
            <i class="fi fi-rs-arrow-left text-sm"></i>
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="mf-alert mb-5">
            <p class="font-medium">Mitra kerja belum tersimpan, periksa kembali isian berikut:</p>
            <ul style="list-style:disc;padding-left:1.25rem;margin-top:.25rem">
                @foreach ($errors->all() as $msg)
                    <li>{{ $msg }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="mf-alert mb-5" x-show="error" x-cloak x-text="error"></div>

    <div class="mf-stack">
        {{-- ===== Informasi mitra ===== --}}
        <div class="mf-card">
            <div class="mf-card__head">
                <div class="mf-card__icon" style="background:#ecfdf5"><i class="fi fi-rs-handshake" style="color:#10b981"></i></div>
                <div>
                    <h3 class="font-heading font-semibold text-gray-900 text-sm">Informasi Mitra</h3>
                    <p class="text-xs text-gray-400">Logo, nama, keterangan, dan website mitra</p>
                </div>
            </div>
            <div class="mf-card__body space-y-5">
                {{-- Logo --}}
                <div>
                    <label class="mf-label">Logo <span class="text-gray-400 font-normal">(opsional)</span></label>
                    <div class="mf-media">
                        <div class="mf-media__box" :class="{ 'is-drag': drag, 'has-img': logo }" title="Klik atau tarik logo ke sini"
                             @click="document.getElementById('logo').click()"
                             @dragover.prevent="drag = true" @dragleave.prevent="drag = false"
                             @drop.prevent="drag = false; pilihLogo($event.dataTransfer.files)">
                            <template x-if="logo"><img :src="logo" alt="Logo mitra" x-on:error="logo = null"></template>
                            <template x-if="logo"><div class="mf-media__overlay"><i class="fi fi-rs-camera"></i> Ganti</div></template>
                            <div class="mf-media__empty" x-show="!logo">
                                <i class="fi fi-rs-picture" style="font-size:24px"></i>
                                Klik / tarik logo
                            </div>
                        </div>
                        <div class="mf-media__info">
                            <div class="flex flex-wrap gap-2">
                                <button type="button" class="mf-btn-soft" style="background:#eef4fc;color:#0A6AC9" @click="document.getElementById('logo').click()">
                                    <i class="fi fi-rs-upload"></i> <span x-text="logo ? 'Ganti Logo' : 'Pilih Logo'"></span>
                                </button>
                                <button type="button" class="mf-btn-soft text-red-600 bg-red-50 hover:bg-red-100" x-show="logo" @click="hapusLogo()">
                                    <i class="fi fi-rs-trash"></i> Hapus
                                </button>
                            </div>
                            <p class="mf-hint">JPG, PNG, atau WebP. Maks. 2MB. Disarankan PNG dengan latar transparan.</p>
                            <p class="mf-hint">Mitra tanpa logo tidak ditampilkan di halaman depan.</p>
                            <p class="mf-error" x-show="logoError" x-text="logoError" x-cloak></p>
                            <p class="text-xs mt-1" style="color:#d97706" x-show="logoHapus" x-cloak>Logo akan dihapus setelah Anda klik Simpan.</p>
                            @error('logo') <p class="mf-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <input type="file" id="logo" name="logo" accept="image/jpeg,image/png,image/webp" class="hidden" @change="pilihLogo($event.target.files)">
                    <input type="hidden" name="remove_logo" :value="logoHapus ? 1 : 0">
                </div>

                {{-- Nama --}}
                <div>
                    <label for="name" class="mf-label">Nama Perusahaan / Mitra <span style="color:#ef4444">*</span></label>
                    <div class="mf-field @error('name') is-invalid @enderror">
                        <i class="fi fi-rs-building mf-field__icon"></i>
                        <input type="text" id="name" name="name" maxlength="255" x-model="nama"
                               class="mf-field__input" placeholder="Contoh: PT Pupuk Iskandar Muda">
                    </div>
                    @error('name') <p class="mf-error">{{ $message }}</p> @enderror
                </div>

                {{-- Caption --}}
                <div>
                    <label for="caption" class="mf-label">Keterangan <span class="text-gray-400 font-normal">(opsional)</span></label>
                    <textarea id="caption" name="caption" rows="3" maxlength="255" x-model="caption"
                              class="mf-textarea @error('caption') is-invalid @enderror"
                              placeholder="Contoh: Mendukung ketahanan pangan nasional melalui penyediaan pupuk bagi sektor pertanian."></textarea>
                    <div class="flex justify-between gap-3 mt-1">
                        @error('caption') <p class="mf-error">{{ $message }}</p> @else <p class="mf-hint">Deskripsi singkat tentang kerja sama dengan mitra ini.</p> @enderror
                        <p class="mf-hint" style="white-space:nowrap" :style="caption.length > 230 && 'color:#d97706'"><span x-text="caption.length"></span>/255</p>
                    </div>
                </div>

                {{-- Website --}}
                <div>
                    <label for="website" class="mf-label">Website <span class="text-gray-400 font-normal">(opsional)</span></label>
                    <div class="mf-field @error('website') is-invalid @enderror">
                        <i class="fi fi-rs-globe mf-field__icon"></i>
                        <input type="text" id="website" name="website" maxlength="255" x-model="website" inputmode="url"
                               @blur="rapikanWebsite()"
                               class="mf-field__input" style="padding-right:90px" placeholder="Contoh: www.pim.co.id">
                        <a :href="website" target="_blank" rel="noopener" x-show="websiteValid" x-cloak
                           class="absolute right-2 inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold" style="background:#eef4fc;color:#0A6AC9">
                            Buka <i class="fi fi-rs-arrow-up-right-from-square" style="font-size:10px"></i>
                        </a>
                    </div>
                    @error('website') <p class="mf-error">{{ $message }}</p> @else <p class="mf-hint">Logo di halaman depan akan menuju alamat ini saat diklik. "https://" ditambahkan otomatis.</p> @enderror
                </div>
            </div>
        </div>

        {{-- ===== Urutan tampil ===== --}}
        <div class="mf-card">
            <div class="mf-card__head">
                <div class="mf-card__icon" style="background:#f5f3ff"><i class="fi fi-rs-sort-amount-down" style="color:#7c3aed"></i></div>
                <div>
                    <h3 class="font-heading font-semibold text-gray-900 text-sm">Urutan Tampil</h3>
                    <p class="text-xs text-gray-400">Posisi logo di antara mitra kerja lainnya</p>
                </div>
            </div>
            <div class="mf-card__body">
                <div class="flex flex-wrap items-center gap-3">
                    <div class="mf-stepper">
                        <button type="button" :disabled="urutan <= 1" @click="urutan = Math.max(1, urutan - 1)" title="Lebih awal"><i class="fi fi-rs-minus-small"></i></button>
                        <input type="number" id="sort_order" name="sort_order" min="1" :max="slot" x-model.number="urutan"
                               @change="urutan = Math.min(slot, Math.max(1, urutan || 1))">
                        <button type="button" :disabled="urutan >= slot" @click="urutan = Math.min(slot, urutan + 1)" title="Lebih akhir"><i class="fi fi-rs-plus-small"></i></button>
                    </div>
                    <span class="text-sm text-gray-500">dari <b x-text="slot"></b> posisi</span>
                </div>
                @error('sort_order') <p class="mf-error">{{ $message }}</p> @enderror

            </div>
        </div>

        {{-- ===== Tombol ===== --}}
        <div class="mf-card">
            <div class="mf-actions">
                <a href="{{ route('admin.mitra.index') }}"
                   class="px-5 py-2.5 border border-gray-200 bg-white text-gray-600 text-sm font-medium rounded-xl hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit" :disabled="sending" :style="sending ? 'opacity:.65;cursor:wait' : ''"
                        class="inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-pema-500 hover:bg-pema-600 text-white text-sm font-semibold rounded-xl transition-all shadow-sm hover:shadow-md">
                    <i class="fi fi-rs-check text-sm"></i>
                    <span x-text="sending ? 'Menyimpan...' : @js($partner->exists ? 'Simpan Perubahan' : 'Simpan Mitra')"></span>
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    function mitraForm(awal) {
        return {
            logo: awal.logo, nama: awal.nama, caption: awal.caption, website: awal.website,
            urutan: awal.urutan || 1, lain: awal.lain,
            drag: false, logoHapus: false, logoError: '', sending: false, error: '',

            get slot() { return this.lain.length + 1; },
            get daftarUrutan() {
                const rows = this.lain.map(p => ({ name: p.name, self: false }));
                const pos = Math.min(Math.max(1, this.urutan || 1), rows.length + 1) - 1;
                rows.splice(pos, 0, { name: this.nama.trim() || '(mitra ini)', self: true });
                return rows;
            },
            get websiteValid() { return /^https?:\/\/[^\s.]+\.[^\s]+$/i.test(this.website.trim()); },

            init() { if (this.urutan > this.slot) this.urutan = this.slot; },

            rapikanWebsite() {
                const w = this.website.trim();
                if (w && !/^https?:\/\//i.test(w)) this.website = 'https://' + w.replace(/^\/+/, '');
                else this.website = w;
            },
            pilihLogo(list) {
                const f = list && list[0]; this.logoError = '';
                if (!f) return;
                if (!['image/jpeg', 'image/png', 'image/webp'].includes(f.type)) { this.logoError = 'Format logo harus JPG, PNG, atau WebP.'; return; }
                if (f.size > 2 * 1024 * 1024) { this.logoError = 'Ukuran logo maksimal 2MB (file ini ' + (f.size / 1048576).toFixed(1) + 'MB).'; return; }
                const dt = new DataTransfer(); dt.items.add(f); document.getElementById('logo').files = dt.files;
                this.logo = URL.createObjectURL(f); this.logoHapus = false;
            },
            hapusLogo() { this.logo = null; this.logoHapus = true; document.getElementById('logo').value = ''; },

            kirim(e) {
                this.error = '';
                this.rapikanWebsite();
                if (!this.nama.trim()) { e.preventDefault(); this.error = 'Nama perusahaan / mitra wajib diisi.'; window.scrollTo({ top: 0, behavior: 'smooth' }); return; }
                if (this.website.trim() && !this.websiteValid) { e.preventDefault(); this.error = 'Alamat website tidak valid. Contoh: https://www.pim.co.id'; window.scrollTo({ top: 0, behavior: 'smooth' }); return; }
                this.sending = true;
            },
        };
    }
</script>
@endpush
