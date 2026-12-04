@extends('admin.layouts.master')

@section('title', $editMode ? 'Edit Bidang Bisnis' : 'Tambah Bidang Bisnis')
@section('page_title', $editMode ? 'Edit Bidang Bisnis' : 'Tambah Bidang Bisnis')

@include('admin.partials.form-modern-style')

@section('content')
@include('partials.word-content-style')
@php
    $kategoriOpsi = [
        'migas'        => ['label' => 'Migas',        'icon' => 'fi-rs-oil-drip', 'warna' => '#0A6AC9', 'latar' => '#eef4fc'],
        'agroindustri' => ['label' => 'Agroindustri', 'icon' => 'fi-rs-leaf',     'warna' => '#16a34a', 'latar' => '#ecfdf5'],
        'jasa'         => ['label' => 'Jasa',         'icon' => 'fi-rs-settings', 'warna' => '#7c3aed', 'latar' => '#f5f3ff'],
    ];
    // Foto lama: kolom images (banyak); data lama yang hanya punya kolom image tetap ditampilkan
    $fotoLama = array_values(array_filter(array_map('trim', explode(',', (string) ($business->images ?: $business->image)))));
    $kembali = route('admin.bisnis.index', ['category' => $categoryFromUrl ?: $business->category]);
@endphp

<form method="POST"
      action="{{ $editMode ? route('admin.bisnis.update', $business) : route('admin.bisnis.store') }}"
      enctype="multipart/form-data"
      class="mf-wrap"
      x-data="bisnisForm({
          kategori: @js(old('category', $business->category) ?? ''),
          konten: @js(old('description', $business->description) ?? ''),
          tags: @js(old('tags', $business->tags ? implode(', ', $business->tags) : '')),
          fotoLama: @js(collect($fotoLama)->map(fn ($p) => ['path' => $p, 'url' => asset('storage/' . $p)])),
      })"
      @submit.prevent="kirim($el)">
    @csrf
    @if($editMode)
        @method('PUT')
    @endif

    {{-- Judul halaman --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <h2 class="font-heading font-bold text-gray-900 text-lg">{{ $editMode ? 'Edit Bidang Bisnis' : 'Tambah Bidang Bisnis' }}</h2>
            <p class="text-sm text-gray-500">{{ $editMode ? $business->title : 'Bidang bisnis tampil di halaman Bisnis website sesuai kategorinya.' }}</p>
        </div>
        <a href="{{ $kembali }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 border border-gray-200 bg-white text-gray-600 text-sm font-medium rounded-xl hover:bg-gray-50 transition-colors">
            <i class="fi fi-rs-arrow-left text-sm"></i>
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="mf-alert mb-5">
            <p class="font-medium">Bidang bisnis belum tersimpan, periksa kembali isian berikut:</p>
            <ul style="list-style:disc;padding-left:1.25rem;margin-top:.25rem">
                @foreach ($errors->all() as $msg)
                    <li>{{ $msg }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="mf-alert mb-5" x-show="error" x-cloak x-text="error"></div>

    <div class="mf-stack">
        {{-- ===== Informasi bisnis ===== --}}
        <div class="mf-card">
            <div class="mf-card__head">
                <div class="mf-card__icon" style="background:#eef4fc"><i class="fi fi-rs-briefcase" style="color:#0A6AC9"></i></div>
                <div>
                    <h3 class="font-heading font-semibold text-gray-900 text-sm">Informasi Bisnis</h3>
                    <p class="text-xs text-gray-400">Kategori, judul, dan isi halaman detail</p>
                </div>
            </div>
            <div class="mf-card__body space-y-5">
                {{-- Kategori --}}
                <div>
                    <label class="mf-label">Kategori <span style="color:#ef4444">*</span></label>
                    <input type="hidden" name="category" :value="kategori">
                    <div class="mf-options">
                        @foreach($kategoriOpsi as $kode => $k)
                            <button type="button" class="mf-option" :class="kategori === @js($kode) && 'is-active'"
                                    @click="kategori = @js($kode)">
                                <span class="mf-option__icon" style="background:{{ $k['latar'] }}"><i class="fi {{ $k['icon'] }}" style="color:{{ $k['warna'] }}"></i></span>
                                {{ $k['label'] }}
                                <i class="fi fi-rs-check ml-auto" x-show="kategori === @js($kode)" x-cloak></i>
                            </button>
                        @endforeach
                    </div>
                    @error('category') <p class="mf-error">{{ $message }}</p> @enderror
                </div>

                {{-- Judul --}}
                <div>
                    <label for="title" class="mf-label">Judul Bisnis <span style="color:#ef4444">*</span></label>
                    <div class="mf-field @error('title') is-invalid @enderror">
                        <i class="fi fi-rs-text mf-field__icon"></i>
                        <input type="text" id="title" name="title" maxlength="255" value="{{ old('title', $business->title) }}"
                               class="mf-field__input" placeholder="Contoh: Komersialisasi Komoditi Kopi">
                    </div>
                    @error('title') <p class="mf-error">{{ $message }}</p> @else <p class="mf-hint">Tampil di kartu bisnis dan header halaman detail.</p> @enderror
                </div>

                {{-- Judul konten --}}
                <div>
                    <label for="subtitle" class="mf-label">Judul Konten <span class="text-gray-400 font-normal">(opsional)</span></label>
                    <div class="mf-field @error('subtitle') is-invalid @enderror">
                        <i class="fi fi-rs-heading mf-field__icon"></i>
                        <input type="text" id="subtitle" name="subtitle" maxlength="255" value="{{ old('subtitle', $business->subtitle) }}"
                               class="mf-field__input" placeholder="Contoh: Kopi Gayo Premium">
                    </div>
                    @error('subtitle') <p class="mf-error">{{ $message }}</p> @else <p class="mf-hint">Tampil sebelum deskripsi di halaman detail.</p> @enderror
                </div>

                {{-- Konten --}}
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="description" class="mf-label" style="margin-bottom:0">Konten / Deskripsi <span style="color:#ef4444">*</span></label>
                        <div class="mf-tabs">
                            <button type="button" class="mf-tab" :class="!pratinjau && 'is-active'" @click="pratinjau = false"><i class="fi fi-rs-edit"></i> Tulis</button>
                            <button type="button" class="mf-tab" :class="pratinjau && 'is-active'" @click="pratinjau = true"><i class="fi fi-rs-eye"></i> Pratinjau</button>
                        </div>
                    </div>
                    <input type="hidden" id="description" name="description" value="{{ old('description', $business->description) }}">
                    <div class="mf-editor" x-show="!pratinjau">
                        <trix-editor input="description" class="trix-content" placeholder="Tulis deskripsi bidang bisnis di sini..."
                                     @trix-change="konten = $event.target.value"></trix-editor>
                    </div>
                    <div x-show="pratinjau" x-cloak class="mf-preview word-content">
                        <div x-html="konten || '<p style=&quot;color:#94a3b8&quot;>Belum ada konten.</p>'"></div>
                    </div>
                    @error('description') <p class="mf-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- ===== Foto ===== --}}
        <div class="mf-card">
            <div class="mf-card__head">
                <div class="mf-card__icon" style="background:#fff7ed"><i class="fi fi-rs-picture" style="color:#f97316"></i></div>
                <div>
                    <h3 class="font-heading font-semibold text-gray-900 text-sm">Foto <span class="text-gray-400 font-normal">(opsional)</span></h3>
                    <p class="text-xs text-gray-400">Bisa lebih dari satu. JPG, PNG, WebP, maks. 5MB per foto</p>
                </div>
            </div>
            <div class="mf-card__body">
                <div class="mf-photos">
                    <template x-for="(f, i) in fotoLama" :key="f.path">
                        <div class="mf-photo">
                            <img :src="f.url" alt="Foto bisnis">
                            <span class="mf-photo__badge">Tersimpan</span>
                            <button type="button" class="mf-photo__remove" title="Hapus foto" @click="fotoLama.splice(i, 1)"><i class="fi fi-rs-cross-small"></i></button>
                        </div>
                    </template>
                    <template x-for="(f, i) in fotoBaru" :key="f.url">
                        <div class="mf-photo" style="border-color:#93c5fd">
                            <img :src="f.url" alt="Foto baru">
                            <span class="mf-photo__badge" style="background:#0A6AC9">Baru</span>
                            <button type="button" class="mf-photo__remove" title="Batalkan" @click="hapusBaru(i)"><i class="fi fi-rs-cross-small"></i></button>
                        </div>
                    </template>
                    <div class="mf-photo-add" :class="drag && 'is-drag'"
                         @click="document.getElementById('images').click()"
                         @dragover.prevent="drag = true" @dragleave.prevent="drag = false"
                         @drop.prevent="drag = false; tambahFoto($event.dataTransfer.files)">
                        <i class="fi fi-rs-add" style="font-size:20px"></i>
                        Tambah foto
                        <span class="text-gray-400" style="font-weight:400">klik / tarik</span>
                    </div>
                </div>
                <p class="mf-hint" x-show="fotoLama.length + fotoBaru.length === 0">Belum ada foto.</p>
                <p class="text-xs mt-2" style="color:#d97706" x-show="fotoDihapus" x-cloak>Foto yang dihapus akan hilang permanen setelah Anda klik Simpan.</p>

                <input type="file" id="images" name="images[]" multiple accept="image/jpeg,image/png,image/webp" class="hidden"
                       @change="tambahFoto($event.target.files); $event.target.value = ''">
                <input type="hidden" name="existing_images" :value="fotoLama.map(f => f.path).join(',')">
                @error('images') <p class="mf-error">{{ $message }}</p> @enderror
                @error('images.*') <p class="mf-error">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- ===== Pengaturan lain ===== --}}
        <div class="mf-card">
            <div class="mf-card__head">
                <div class="mf-card__icon" style="background:#f5f3ff"><i class="fi fi-rs-settings-sliders" style="color:#7c3aed"></i></div>
                <h3 class="font-heading font-semibold text-gray-900 text-sm">Pengaturan Lain</h3>
            </div>
            <div class="mf-card__body space-y-5">
                <div>
                    <label for="tags" class="mf-label">Tags <span class="text-gray-400 font-normal">(opsional)</span></label>
                    <div class="mf-field @error('tags') is-invalid @enderror">
                        <i class="fi fi-rs-tags mf-field__icon"></i>
                        <input type="text" id="tags" name="tags" x-model="tags" class="mf-field__input" placeholder="Contoh: minyak, gas, energi">
                    </div>
                    @error('tags') <p class="mf-error">{{ $message }}</p> @else <p class="mf-hint">Pisahkan dengan koma.</p> @enderror
                    <div class="mf-chips" x-show="daftarTag.length">
                        <template x-for="t in daftarTag" :key="t"><span class="mf-chip"><i class="fi fi-rs-hastag" style="font-size:10px"></i><span x-text="t"></span></span></template>
                    </div>
                </div>

                <div style="max-width:16rem">
                    <label for="sort_order" class="mf-label">Urutan Tampil</label>
                    <div class="mf-field @error('sort_order') is-invalid @enderror">
                        <i class="fi fi-rs-sort-amount-down mf-field__icon"></i>
                        <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $business->sort_order ?? 0) }}"
                               class="mf-field__input" placeholder="0">
                    </div>
                    @error('sort_order') <p class="mf-error">{{ $message }}</p> @else <p class="mf-hint">Angka lebih kecil tampil lebih dulu dalam kategorinya.</p> @enderror
                </div>
            </div>
        </div>

        {{-- ===== Tombol ===== --}}
        <div class="mf-card">
            <div class="mf-actions">
                <a href="{{ $kembali }}"
                   class="px-5 py-2.5 border border-gray-200 bg-white text-gray-600 text-sm font-medium rounded-xl hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit" :disabled="sending" :style="sending ? 'opacity:.65;cursor:wait' : ''"
                        class="inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-pema-500 hover:bg-pema-600 text-white text-sm font-semibold rounded-xl transition-all shadow-sm hover:shadow-md">
                    <i class="fi fi-rs-check text-sm"></i>
                    <span x-text="sending ? 'Menyimpan...' : @js($editMode ? 'Simpan Perubahan' : 'Simpan Bisnis')"></span>
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    function bisnisForm(awal) {
        const MAX_FOTO = 5 * 1024 * 1024;  // sama dengan validasi server
        const MAX_TOTAL = 38 * 1024 * 1024; // di bawah post_max_size PHP
        const TIPE = ['image/jpeg', 'image/png', 'image/webp'];
        const jumlahLama = awal.fotoLama.length;

        return {
            kategori: awal.kategori,
            konten: awal.konten,
            tags: awal.tags || '',
            fotoLama: awal.fotoLama,
            fotoBaru: [],
            pratinjau: false, drag: false, sending: false, error: '',

            get daftarTag() { return this.tags.split(',').map(t => t.trim()).filter(Boolean); },
            get fotoDihapus() { return this.fotoLama.length < jumlahLama; },

            tambahFoto(list) {
                this.error = '';
                const ditolak = [];
                Array.from(list || []).forEach(f => {
                    if (!TIPE.includes(f.type)) return ditolak.push(f.name + ' (bukan JPG/PNG/WebP)');
                    if (f.size > MAX_FOTO) return ditolak.push(f.name + ' (' + (f.size / 1048576).toFixed(1) + 'MB, maks. 5MB)');
                    this.fotoBaru.push({ file: f, url: URL.createObjectURL(f) });
                });
                if (ditolak.length) this.error = 'Foto tidak ditambahkan: ' + ditolak.join(', ') + '.';
            },
            hapusBaru(i) { URL.revokeObjectURL(this.fotoBaru[i].url); this.fotoBaru.splice(i, 1); },

            kirim(form) {
                this.error = '';
                if (!this.kategori) { this.error = 'Pilih kategori bisnis.'; window.scrollTo({ top: 0, behavior: 'smooth' }); return; }
                if (!form.querySelector('#title').value.trim()) { this.error = 'Judul bisnis wajib diisi.'; form.querySelector('#title').focus(); return; }
                if (!this.konten.trim()) { this.error = 'Konten / deskripsi wajib diisi.'; window.scrollTo({ top: 0, behavior: 'smooth' }); return; }
                const total = this.fotoBaru.reduce((n, f) => n + f.file.size, 0);
                if (total > MAX_TOTAL) { this.error = 'Total ukuran foto baru ' + (total / 1048576).toFixed(1) + 'MB terlalu besar (maks. 38MB sekali simpan).'; return; }

                const dt = new DataTransfer();
                this.fotoBaru.forEach(f => dt.items.add(f.file));
                document.getElementById('images').files = dt.files;
                this.sending = true;
                form.submit();
            },
        };
    }
</script>
@endpush
