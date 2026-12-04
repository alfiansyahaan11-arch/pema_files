@extends('admin.layouts.master')

@php
    $typeLabels = [
        'sambutan'   => 'Sambutan',
        'sejarah'    => 'Sejarah',
        'visi_misi'  => 'Visi & Misi',
        'stakeholder' => 'Stakeholder',
    ];
    $typeIcons = [
        'sambutan'   => 'fi fi-rs-hand-wave',
        'sejarah'    => 'fi fi-rs-timeline',
        'visi_misi'  => 'fi fi-rs-bullseye',
        'stakeholder' => 'fi fi-rs-users',
    ];
    $label = $typeLabels[$type] ?? ucfirst($type);
    $icon = $typeIcons[$type] ?? 'fi fi-rs-file';

    $fieldLabels = [
        'sambutan'   => ['title' => 'Nama Direktur',  'content' => 'Jabatan',                'additional' => 'Kata Sambutan'],
        'sejarah'    => ['title' => 'Judul',           'content' => 'Konten Sejarah',         'additional' => 'Informasi Tambahan'],
        'visi_misi'  => ['title' => 'Visi',            'content' => 'Misi',                   'additional' => 'Informasi Tambahan'],
        'stakeholder' => ['title' => 'Judul',          'content' => 'Konten Stakeholder',     'additional' => 'Informasi Tambahan'],
    ];
    $fl = $fieldLabels[$type] ?? ['title' => 'Judul', 'content' => 'Konten', 'additional' => 'Informasi Tambahan'];

    // Isi berupa teks polos (tanpa tag HTML) diubah menjadi satu blok div per baris supaya tampil benar di editor Trix
    $keTrix = function (?string $v): string {
        $v = (string) $v;
        if ($v === '' || $v !== strip_tags($v)) return $v;
        return collect(preg_split('/\r\n|\r|\n/', $v))->map(fn ($l) => trim($l))->filter()->map(fn ($l) => '<div>' . e($l) . '</div>')->implode('');
    };
    $isiTitle   = $type === 'visi_misi' ? $keTrix(old('title', $profile->title)) : old('title', $profile->title);
    $isiContent = in_array($type, ['visi_misi', 'stakeholder']) ? $keTrix(old('content', $profile->content)) : old('content', $profile->content);
    $isiAdditional = old('additional_info', $profile->additional_info);
@endphp

@include('admin.partials.form-modern-style')
@push('styles')
<style>.mf-editor--short trix-editor.trix-content { min-height: 120px; }</style>
@endpush

@section('title', 'Edit ' . $label)
@section('page_title', 'Edit ' . $label)

@push('styles')
<style>
    .modern-field { position: relative; display: flex; align-items: center; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; transition: border-color .15s, box-shadow .15s, background-color .15s; }
    .modern-field:hover { border-color: #cbd5e1; }
    .modern-field:focus-within { background: #fff; border-color: #0A6AC9; box-shadow: 0 0 0 4px rgba(10,106,201,.12); }
    .modern-field__icon { position: absolute; left: 16px; display: flex; color: #94a3b8; font-size: 16px; pointer-events: none; transition: color .15s; }
    .modern-field:focus-within .modern-field__icon { color: #0A6AC9; }
    .modern-field__input { width: 100%; height: 48px; padding: 0 16px 0 46px; border: 0 !important; background: transparent; border-radius: 14px; font-size: 15px; color: #0f172a; outline: none !important; box-shadow: none !important; }
    .modern-field__input::placeholder { color: #94a3b8; }
    .modern-field.is-invalid { border-color: #fca5a5; background: #fef2f2; }
    .modern-field.is-invalid:focus-within { box-shadow: 0 0 0 4px rgba(239,68,68,.12); }
</style>
@endpush

@section('content')
@include('partials.word-content-style')
<div class="mf-wrap">
    <form method="POST" action="{{ route('admin.profil.update', $type) }}" enctype="multipart/form-data"
          x-data="{ sending: false }" @submit="sending = true">
        @csrf
        @method('PUT')

        {{-- Judul halaman --}}
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <div class="flex items-center gap-3">
                <div class="mf-card__icon" style="width:44px;height:44px;background:#eef4fc"><i class="{{ $icon }}" style="color:#0A6AC9;font-size:18px"></i></div>
                <div>
                    <h2 class="font-heading font-bold text-gray-900 text-lg">Edit {{ $label }}</h2>
                    <p class="text-sm text-gray-500">Konten ini tampil di halaman Profil website.</p>
                </div>
            </div>
            <a href="{{ route('admin.profil.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 border border-gray-200 bg-white text-gray-600 text-sm font-medium rounded-xl hover:bg-gray-50 transition-colors">
                <i class="fi fi-rs-arrow-left text-sm"></i>
                Kembali
            </a>
        </div>

        @if ($errors->any())
            <div class="mf-alert mb-5">
                <p class="font-medium">{{ $label }} belum tersimpan, periksa kembali isian berikut:</p>
                <ul style="list-style:disc;padding-left:1.25rem;margin-top:.25rem">
                    @foreach ($errors->all() as $msg)
                        <li>{{ $msg }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Title -->
        <div x-data="{
                previewTitle: false,
                preview: false,
                previewAdditional: false,
                titleHtml: @js($isiTitle ?? ''),
                contentHtml: @js($isiContent ?? ''),
                additionalHtml: @js($isiAdditional ?? ''),
             }"
             class="mf-card">
            <div class="mf-card__body space-y-6">
            
            {{-- Title --}}
            <div>
                @if($type === 'visi_misi')
                    {{-- Visi uses Trix editor --}}
                    <div class="flex items-center justify-between mb-2">
                        <label for="title" class="mf-label" style="margin-bottom:0"><i class="fi fi-rs-flag" style="color:#0A6AC9"></i> {{ $fl['title'] }} <span style="color:#ef4444">*</span></label>
                        <div class="mf-tabs">
                            <button type="button" class="mf-tab" :class="!previewTitle && 'is-active'" @click="previewTitle = false"><i class="fi fi-rs-edit"></i> Tulis</button>
                            <button type="button" class="mf-tab" :class="previewTitle && 'is-active'" @click="previewTitle = true"><i class="fi fi-rs-eye"></i> Pratinjau</button>
                        </div>
                    </div>
                    <input type="hidden" id="title" name="title" value="{{ $isiTitle }}">
                    <div class="mf-editor mf-editor--short" x-show="!previewTitle">
                        <trix-editor input="title" class="trix-content" placeholder="Tulis visi perusahaan..."
                                     @trix-change="titleHtml = $event.target.value"></trix-editor>
                    </div>
                    <div x-show="previewTitle" x-cloak class="mf-preview word-content" style="min-height:120px">
                        <div x-html="titleHtml || '<p style=&quot;color:#94a3b8&quot;>Belum diisi.</p>'"></div>
                    </div>
                @elseif($type === 'sambutan')
                    <label for="title" class="mf-label">{{ $fl['title'] }}</label>
                    <div class="modern-field @error('title') is-invalid @enderror">
                        <i class="fi fi-rs-user modern-field__icon"></i>
                        <input type="text" id="title" name="title" value="{{ old('title', $profile->title) }}"
                               class="modern-field__input" placeholder="Contoh: Faisal Ilyas S.E, M.M" autocomplete="off">
                    </div>
                @else
                    {{-- Other types use regular input --}}
                    <label for="title" class="mf-label">{{ $fl['title'] }}</label>
                    <input type="text" id="title" name="title"
                           value="{{ old('title', $profile->title) }}"
                           class="block w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 placeholder:text-gray-400 focus:ring-2 focus:ring-pema-500 focus:border-pema-500 @error('title') border-red-300 @enderror"
                           placeholder="Masukkan judul konten">
                @endif
                @error('title')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Content -->
            @if($type === 'sambutan')
            <div>
                <label for="content" class="mf-label">{{ $fl['content'] }}</label>
                <div class="modern-field @error('content') is-invalid @enderror">
                    <i class="fi fi-rs-briefcase modern-field__icon"></i>
                    {{-- Data lama dari Trix bisa berisi tag HTML, jadi diambil teksnya saja --}}
                    <input type="text" id="content" name="content" maxlength="255"
                           value="{{ trim(html_entity_decode(strip_tags(str_replace(['<br>', '<br/>', '<br />'], ' ', (string) old('content', $profile->content))))) }}"
                           class="modern-field__input" placeholder="Contoh: Direktur Utama PT PEMA" autocomplete="off">
                </div>
                <p class="mt-1.5 text-xs text-gray-400">Ditampilkan di bawah nama direktur pada halaman Profil.</p>
                @error('content')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>
            @else
            <div>
                <div class="flex items-center justify-between mb-2">
                    <label for="content" class="mf-label" style="margin-bottom:0">
                        @if($type === 'visi_misi')<i class="fi fi-rs-bullseye" style="color:#b7862e"></i>@endif
                        {{ $fl['content'] }}
                    </label>
                    <div class="mf-tabs">
                        <button type="button" class="mf-tab" :class="!preview && 'is-active'" @click="preview = false"><i class="fi fi-rs-edit"></i> Tulis</button>
                        <button type="button" class="mf-tab" :class="preview && 'is-active'" @click="preview = true"><i class="fi fi-rs-eye"></i> Pratinjau</button>
                    </div>
                </div>
                <input type="hidden" id="content" name="content" value="{{ $isiContent }}">
                <div class="mf-editor" x-show="!preview">
                    <trix-editor input="content" class="trix-content" placeholder="{{ $type === 'visi_misi' ? 'Tulis setiap poin misi di baris baru (tekan Enter)...' : 'Tulis konten...' }}"
                                 @trix-change="contentHtml = $event.target.value"></trix-editor>
                </div>
                <div x-show="preview" x-cloak class="mf-preview word-content">
                    <div x-html="contentHtml || '<p style=&quot;color:#94a3b8&quot;>Belum diisi.</p>'"></div>
                </div>
                @if($type === 'visi_misi')
                    <p class="mf-hint">Setiap baris (tekan <b>Enter</b>) tampil sebagai satu poin misi di website.</p>
                @endif
                @error('content')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>
            @endif

            {{-- Sejarah, Visi Misi & Stakeholder tidak memakai Informasi Tambahan & Gambar --}}
            @if(! in_array($type, ['sejarah', 'visi_misi', 'stakeholder']))
            <!-- Additional Info -->
            <div>
                <div class="flex items-center justify-between mb-2">
                    <label for="additional_info" class="mf-label" style="margin-bottom:0">{{ $fl['additional'] }} <span class="text-gray-400 font-normal">(opsional)</span></label>
                    <div class="mf-tabs">
                        <button type="button" class="mf-tab" :class="!previewAdditional && 'is-active'" @click="previewAdditional = false"><i class="fi fi-rs-edit"></i> Tulis</button>
                        <button type="button" class="mf-tab" :class="previewAdditional && 'is-active'" @click="previewAdditional = true"><i class="fi fi-rs-eye"></i> Pratinjau</button>
                    </div>
                </div>
                <input type="hidden" id="additional_info" name="additional_info" value="{{ $isiAdditional }}">
                <div class="mf-editor" x-show="!previewAdditional">
                    <trix-editor input="additional_info" class="trix-content" placeholder="Tulis {{ strtolower($fl['additional']) }}..."
                                 @trix-change="additionalHtml = $event.target.value"></trix-editor>
                </div>
                <div x-show="previewAdditional" x-cloak class="mf-preview word-content">
                    <div x-html="additionalHtml || '<p style=&quot;color:#94a3b8&quot;>Belum diisi.</p>'"></div>
                </div>
            </div>

            <!-- Image -->
            <div>
                <label for="image" class="mf-label">Gambar <span class="text-gray-400 font-normal">(opsional)</span></label>
                @if($profile->image)
                    <div class="mb-3">
                        <p class="text-xs text-gray-500 mb-2">Gambar saat ini:</p>
                        <div class="relative inline-block">
                            <img src="{{ asset('storage/' . $profile->image) }}"
                                 alt="{{ $profile->title }}"
                                 class="h-32 w-auto rounded-xl border border-gray-200 object-cover">
                        </div>
                    </div>
                @endif
                <input type="file" id="image" name="image"
                       class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-pema-50 file:text-pema-600 hover:file:bg-pema-100 transition-colors @error('image') border-red-300 @enderror">
                @error('image')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-400">Format: JPG, PNG, WebP. Maksimal 2MB.</p>
            </div>
            @endif

            <!-- Foto Stakeholder (khusus Stakeholder) -->
@if($type === 'stakeholder')
<div class="pt-5 border-t border-gray-100">
    <label for="image_left" class="mf-label">
        Foto Stakeholder <span class="text-gray-400 font-normal">(opsional)</span>
    </label>
    @if($profile->image_left)
        <div class="mb-3">
            <p class="text-xs text-gray-500 mb-2">Gambar saat ini:</p>
            <img src="{{ asset('storage/' . $profile->image_left) }}"
                 class="h-32 w-auto rounded-xl border border-gray-200 object-cover">
        </div>
    @endif
    <input type="file" id="image_left" name="image_left"
           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-pema-50 file:text-pema-600 hover:file:bg-pema-100 transition-colors @error('image_left') border-red-300 @enderror">
    @error('image_left')
        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
    @enderror
    <p class="mt-1 text-xs text-gray-400">Format: JPG, PNG, WebP. Maksimal 2MB.</p>

    {{-- Nama & jabatan yang tampil di bawah foto pada halaman Profil --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-5">
        <div>
            <label for="person_name" class="mf-label">Nama <span class="text-gray-400 font-normal">(di bawah foto)</span></label>
            <div class="modern-field @error('person_name') is-invalid @enderror">
                <i class="fi fi-rs-user modern-field__icon"></i>
                <input type="text" id="person_name" name="person_name" maxlength="255"
                       value="{{ old('person_name', $profile->person_name) }}"
                       class="modern-field__input" placeholder="Contoh: H. Muzakir Manaf" autocomplete="off">
            </div>
            @error('person_name')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="person_position" class="mf-label">Jabatan <span class="text-gray-400 font-normal">(di bawah nama)</span></label>
            <div class="modern-field @error('person_position') is-invalid @enderror">
                <i class="fi fi-rs-briefcase modern-field__icon"></i>
                <input type="text" id="person_position" name="person_position" maxlength="255"
                       value="{{ old('person_position', $profile->person_position) }}"
                       class="modern-field__input" placeholder="Contoh: Gubernur Aceh" autocomplete="off">
            </div>
            @error('person_position')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>
    </div>
    <p class="mt-1.5 text-xs text-gray-400">Kosongkan bila tidak ingin menampilkan nama/jabatan di bawah foto.</p>
</div>
@endif

            </div>{{-- /mf-card__body --}}

            {{-- Tombol aksi --}}
            <div class="mf-actions" style="border-top:1px solid #f1f5f9;background:#fcfcfd;border-radius:0 0 1.25rem 1.25rem">
                <a href="{{ route('admin.profil.index') }}"
                   class="px-5 py-2.5 border border-gray-200 bg-white text-gray-600 text-sm font-medium rounded-xl hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit" :disabled="sending" :style="sending ? 'opacity:.65;cursor:wait' : ''"
                        class="inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-pema-500 hover:bg-pema-600 text-white text-sm font-semibold rounded-xl transition-all shadow-sm hover:shadow-md">
                    <i class="fi fi-rs-check text-sm"></i>
                    <span x-text="sending ? 'Menyimpan...' : 'Simpan Perubahan'"></span>
                </button>
            </div>
        </div>
    </form>
</div>
@endsection