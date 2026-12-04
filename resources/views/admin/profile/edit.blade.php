@extends('admin.layouts.master')

@section('title', 'Edit Profil')
@section('page_title', 'Edit Profil')

@php
    $peran = rescue(fn () => $user->getRoleNames()->map(fn ($r) => ucwords(str_replace('_', ' ', $r)))->implode(', '), '', false) ?: 'Admin';
    $bergabung = $user->created_at?->translatedFormat('d F Y');
@endphp

@push('styles')
<style>
    .up i.fi { display: inline-flex; line-height: 1; }
    .up { display: flex; flex-direction: column; gap: 1.25rem; max-width: 64rem; margin: 0 auto; }

    /* Kartu profil */
    .up-head { position: relative; background: #fff; border: 1px solid #eef0f3; border-radius: 1.4rem; overflow: hidden; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .up-cover { position: relative; height: 120px; background: linear-gradient(135deg, #053468 0%, #042c57 55%, #031f40 100%); overflow: hidden; }
    .up-cover::before { content: ''; position: absolute; right: -40px; top: -60px; width: 260px; aspect-ratio: 1; background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .12; }
    .up-cover::after { content: ''; position: absolute; left: -60px; bottom: -120px; width: 260px; height: 260px; border-radius: 9999px; background: rgba(10,106,201,.5); filter: blur(60px); }
    .up-head__body { display: flex; flex-wrap: wrap; align-items: flex-end; gap: 1.25rem; padding: 0 1.75rem 1.4rem; margin-top: -48px; position: relative; z-index: 1; }
    .up-avatar { position: relative; width: 112px; height: 112px; flex-shrink: 0; border-radius: 9999px; overflow: hidden; cursor: pointer; border: 5px solid #fff; background: #eef4fc; box-shadow: 0 16px 32px -18px rgba(4,44,87,.7); }
    .up-avatar img { width: 100%; height: 100%; object-fit: cover; }
    .up-avatar__init { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 2.6rem; font-weight: 700; color: #0A6AC9; background: linear-gradient(160deg, #eef4fc, #dbe7f6); }
    .up-avatar__overlay { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .2rem; background: rgba(4,28,56,.55); color: #fff; font-size: .7rem; font-weight: 600; opacity: 0; transition: opacity .2s; }
    .up-avatar__overlay i { font-size: 18px; }
    .up-avatar:hover .up-avatar__overlay { opacity: 1; }
    .up-who { flex: 1; min-width: 200px; padding-bottom: .25rem; }
    .up-who h2 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 700; color: #0f172a; }
    .up-who__meta { display: flex; flex-wrap: wrap; align-items: center; gap: .4rem .9rem; margin-top: .35rem; font-size: .8rem; color: #64748b; }
    .up-who__meta span { display: inline-flex; align-items: center; gap: .35rem; }
    .up-who__meta i { font-size: 12px; color: #94a3b8; }
    .up-role { padding: .2rem .65rem; border-radius: 9999px; background: #fdf6e7; color: #a16207 !important; font-weight: 600; }
    .up-role i { color: #d4a73a !important; }
    .up-photo-acts { display: flex; flex-wrap: wrap; gap: .5rem; padding-bottom: .25rem; }
    .up-pbtn { display: inline-flex; align-items: center; gap: .45rem; height: 40px; padding: 0 1rem; border-radius: 11px; font-size: .82rem; font-weight: 600; cursor: pointer; transition: background-color .2s, color .2s, box-shadow .2s; }
    .up-pbtn--blue { background: #0A6AC9; color: #fff; box-shadow: 0 10px 20px -12px rgba(10,106,201,.7); }
    .up-pbtn--blue:hover { background: #0857a6; }
    .up-pbtn--red { background: #fef2f2; color: #dc2626; }
    .up-pbtn--red:hover { background: #dc2626; color: #fff; }
    .up-head__note { padding: 0 1.75rem 1.2rem; margin-top: -.5rem; font-size: .75rem; color: #94a3b8; }
    .up-head__warn { color: #b45309; font-weight: 600; }

    /* Kartu form */
    .up-grid { display: grid; gap: 1.25rem; align-items: start; }
    @media (min-width: 1024px) { .up-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    .up-card { background: #fff; border: 1px solid #eef0f3; border-radius: 1.3rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .up-card__head { display: flex; align-items: center; gap: .8rem; padding: 1rem 1.3rem; border-bottom: 1px solid #f1f5f9; }
    .up-card__icon { --c: #0A6AC9; --cs: #eef4fc; width: 38px; height: 38px; flex-shrink: 0; border-radius: 11px; background: var(--cs); color: var(--c); display: flex; align-items: center; justify-content: center; font-size: 15px; }
    .up-card__head h3 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: .95rem; font-weight: 600; color: #0f172a; }
    .up-card__head p { font-size: .74rem; color: #94a3b8; }
    .up-card__body { padding: 1.3rem; display: grid; gap: 1.05rem; }

    .up-label { display: block; margin-bottom: .45rem; font-size: .82rem; font-weight: 600; color: #334155; }
    .up-field { position: relative; display: flex; align-items: center; }
    .up-field > i { position: absolute; left: .95rem; color: #94a3b8; font-size: 14px; pointer-events: none; transition: color .2s; }
    .up-field:focus-within > i { color: #0A6AC9; }
    .up-input { width: 100%; min-height: 46px; padding: .7rem 1rem .7rem 2.65rem; border: 1.5px solid #e2e8f0; border-radius: 12px; background: #f8fafc; font-size: .88rem; color: #0f172a; outline: none; transition: border-color .2s, box-shadow .2s, background-color .2s; }
    .up-input::placeholder { color: #a0aec0; }
    .up-input:focus { border-color: #0A6AC9; background: #fff; box-shadow: 0 0 0 4px rgba(10,106,201,.1); }
    .up-input.is-invalid { border-color: #fca5a5; background: #fffafa; }
    .up-input--pw { padding-right: 3rem; }
    .up-eye { position: absolute; right: .4rem; width: 38px; height: 38px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #94a3b8; font-size: 14px; transition: color .2s, background-color .2s; }
    .up-eye:hover { color: #0A6AC9; background: #eef4fc; }
    .up-err { display: flex; align-items: center; gap: .3rem; margin-top: .4rem; font-size: .75rem; color: #dc2626; }
    .up-hint { display: flex; align-items: flex-start; gap: .45rem; padding: .7rem .85rem; border-radius: 11px; background: #f8fafc; border: 1px dashed #dbe3ee; font-size: .76rem; color: #64748b; line-height: 1.5; }
    .up-hint i { margin-top: .15rem; color: #0A6AC9; }

    .up-meter { display: flex; gap: .3rem; margin-top: .55rem; }
    .up-meter span { flex: 1; height: 5px; border-radius: 9999px; background: #e2e8f0; transition: background-color .25s; }
    .up-meter__txt { margin-top: .35rem; font-size: .72rem; font-weight: 600; }
    .up-match { display: flex; align-items: center; gap: .3rem; margin-top: .4rem; font-size: .74rem; font-weight: 600; }
    .up-match.is-ok { color: #15803d; }
    .up-match.is-bad { color: #dc2626; }

    /* Bilah simpan */
    .up-save { position: sticky; bottom: 1rem; z-index: 20; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem; padding: .8rem 1rem .8rem 1.25rem; border-radius: 1.1rem; background: rgba(255,255,255,.92); border: 1px solid #e8edf3; -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); box-shadow: 0 20px 40px -24px rgba(15,23,42,.35); }
    .up-save p { display: flex; align-items: center; gap: .45rem; font-size: .8rem; color: #64748b; }
    .up-save p i { color: #0A6AC9; }
    .up-save__acts { display: flex; gap: .5rem; }
    .up-btn { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; height: 44px; padding: 0 1.3rem; border-radius: 12px; font-size: .86rem; font-weight: 600; transition: background-color .2s, filter .2s, color .2s; }
    .up-btn--ghost { background: #fff; border: 1px solid #e2e8f0; color: #475569; }
    .up-btn--ghost:hover { background: #f8fafc; color: #0f172a; }
    .up-btn--primary { background: linear-gradient(135deg, #0A6AC9, #0857a6); color: #fff; box-shadow: 0 12px 24px -12px rgba(10,106,201,.75); }
    .up-btn--primary:hover { filter: brightness(1.07); }
    @media (max-width: 640px) {
        .up-head__body { padding: 0 1.25rem 1.2rem; }
        .up-save p { display: none; }
        .up-save__acts { width: 100%; }
        .up-save__acts .up-btn { flex: 1; }
    }
</style>
@endpush

@section('content')
<form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="up"
      x-data="{
        preview: @js($user->avatar_url),
        hapus: false,
        nama: @js(old('name', $user->name)),
        email: @js(old('email', $user->email)),
        pw: '', pw2: '', lihat1: false, lihat2: false, lihat3: false,
        pilih(e) {
            const f = e.target.files[0];
            if (!f) return;
            if (f.size > 5 * 1024 * 1024) { alert('Ukuran foto maksimal 5MB.'); e.target.value = ''; return; }
            this.preview = URL.createObjectURL(f);
            this.hapus = false;
        },
        buang() { this.preview = null; this.hapus = true; this.$refs.file.value = ''; },
        get kekuatan() {
            const p = this.pw; if (!p) return 0;
            let s = 0;
            if (p.length >= 8) s++;
            if (/[A-Z]/.test(p) && /[a-z]/.test(p)) s++;
            if (/\d/.test(p)) s++;
            if (/[^A-Za-z0-9]/.test(p) || p.length >= 12) s++;
            return s;
        },
        get inisial() { return (this.nama || 'A').trim().charAt(0).toUpperCase(); }
     }">
    @csrf
    @method('PUT')

    {{-- Kartu profil --}}
    <section class="up-head">
        <div class="up-cover"></div>
        <div class="up-head__body">
            <label for="avatar" class="up-avatar" title="Ganti foto">
                <template x-if="preview"><img :src="preview" alt="Foto profil" x-on:error="preview = null"></template>
                <template x-if="!preview"><span class="up-avatar__init" x-text="inisial">{{ $user->initial }}</span></template>
                <span class="up-avatar__overlay"><i class="fi fi-rs-camera"></i> Ganti</span>
            </label>
            <div class="up-who">
                <h2 x-text="nama || 'Nama Anda'">{{ $user->name }}</h2>
                <div class="up-who__meta">
                    <span><i class="fi fi-rs-envelope"></i> <span x-text="email">{{ $user->email }}</span></span>
                    <span class="up-role"><i class="fi fi-rs-shield-check"></i> {{ $peran }}</span>
                    @if($bergabung)<span><i class="fi fi-rs-calendar"></i> Bergabung {{ $bergabung }}</span>@endif
                </div>
            </div>
            <div class="up-photo-acts">
                <label for="avatar" class="up-pbtn up-pbtn--blue"><i class="fi fi-rs-upload"></i> <span x-text="preview ? 'Ganti Foto' : 'Unggah Foto'"></span></label>
                <button type="button" x-show="preview" @click="buang()" class="up-pbtn up-pbtn--red"><i class="fi fi-rs-trash"></i> Hapus</button>
            </div>
        </div>
        <p class="up-head__note">
            Foto: JPG, PNG, atau WebP · maks. 5 MB · disarankan persegi.
            <span class="up-head__warn" x-show="hapus" x-cloak>— Foto akan dihapus setelah Anda klik Simpan Profil.</span>
        </p>
        <input type="file" id="avatar" name="avatar" x-ref="file" accept="image/jpeg,image/png,image/webp" class="hidden" @change="pilih($event)">
        <input type="hidden" name="remove_avatar" :value="hapus ? 1 : 0">
        @error('avatar')<p class="up-err" style="padding:0 1.75rem 1rem">{{ $message }}</p>@enderror
    </section>

    <div class="up-grid">
        {{-- Informasi akun --}}
        <section class="up-card">
            <div class="up-card__head">
                <span class="up-card__icon"><i class="fi fi-rs-user"></i></span>
                <div><h3>Informasi Akun</h3><p>Nama dan email untuk masuk ke panel admin</p></div>
            </div>
            <div class="up-card__body">
                <div>
                    <label for="name" class="up-label">Nama Lengkap</label>
                    <div class="up-field">
                        <i class="fi fi-rs-user"></i>
                        <input type="text" id="name" name="name" x-model="nama" class="up-input @error('name') is-invalid @enderror" placeholder="Nama lengkap">
                    </div>
                    @error('name')<p class="up-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="email" class="up-label">Email</label>
                    <div class="up-field">
                        <i class="fi fi-rs-envelope"></i>
                        <input type="email" id="email" name="email" x-model="email" class="up-input @error('email') is-invalid @enderror" placeholder="nama@pema.co.id">
                    </div>
                    @error('email')<p class="up-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                </div>
                <p class="up-hint"><i class="fi fi-rs-info"></i> Jika email diganti, gunakan email baru tersebut saat login berikutnya.</p>
            </div>
        </section>

        {{-- Ubah password --}}
        <section class="up-card">
            <div class="up-card__head">
                <span class="up-card__icon" style="--c:#c99a3e; --cs:#fdf6e7"><i class="fi fi-rs-lock"></i></span>
                <div><h3>Ubah Password</h3><p>Kosongkan jika tidak ingin mengganti password</p></div>
            </div>
            <div class="up-card__body">
                <div>
                    <label for="current_password" class="up-label">Password Saat Ini</label>
                    <div class="up-field">
                        <i class="fi fi-rs-key"></i>
                        <input :type="lihat1 ? 'text' : 'password'" type="password" id="current_password" name="current_password" autocomplete="current-password" class="up-input up-input--pw @error('current_password') is-invalid @enderror" placeholder="Masukkan password saat ini">
                        <button type="button" class="up-eye" @click="lihat1 = !lihat1" :aria-label="lihat1 ? 'Sembunyikan' : 'Tampilkan'"><i class="fi" :class="lihat1 ? 'fi-rs-crossed-eye' : 'fi-rs-eye'"></i></button>
                    </div>
                    @error('current_password')<p class="up-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="up-label">Password Baru</label>
                    <div class="up-field">
                        <i class="fi fi-rs-lock"></i>
                        <input :type="lihat2 ? 'text' : 'password'" type="password" id="password" name="password" x-model="pw" autocomplete="new-password" class="up-input up-input--pw @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter">
                        <button type="button" class="up-eye" @click="lihat2 = !lihat2" :aria-label="lihat2 ? 'Sembunyikan' : 'Tampilkan'"><i class="fi" :class="lihat2 ? 'fi-rs-crossed-eye' : 'fi-rs-eye'"></i></button>
                    </div>
                    <template x-if="pw">
                        <div>
                            <div class="up-meter">
                                <template x-for="n in 4" :key="n">
                                    <span :style="n <= kekuatan ? 'background:' + ['#ef4444','#f59e0b','#3b82f6','#16a34a'][kekuatan - 1] : ''"></span>
                                </template>
                            </div>
                            <p class="up-meter__txt" :style="'color:' + ['#ef4444','#ef4444','#f59e0b','#3b82f6','#16a34a'][kekuatan]"
                               x-text="['Terlalu lemah', 'Lemah', 'Cukup', 'Kuat', 'Sangat kuat'][kekuatan]"></p>
                        </div>
                    </template>
                    @error('password')<p class="up-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password_confirmation" class="up-label">Konfirmasi Password Baru</label>
                    <div class="up-field">
                        <i class="fi fi-rs-lock"></i>
                        <input :type="lihat3 ? 'text' : 'password'" type="password" id="password_confirmation" name="password_confirmation" x-model="pw2" autocomplete="new-password" class="up-input up-input--pw" placeholder="Ulangi password baru">
                        <button type="button" class="up-eye" @click="lihat3 = !lihat3" :aria-label="lihat3 ? 'Sembunyikan' : 'Tampilkan'"><i class="fi" :class="lihat3 ? 'fi-rs-crossed-eye' : 'fi-rs-eye'"></i></button>
                    </div>
                    <template x-if="pw2">
                        <p class="up-match" :class="pw === pw2 ? 'is-ok' : 'is-bad'">
                            <i class="fi" :class="pw === pw2 ? 'fi-rs-check-circle' : 'fi-rs-circle-xmark'"></i>
                            <span x-text="pw === pw2 ? 'Password cocok' : 'Password belum sama'"></span>
                        </p>
                    </template>
                </div>
            </div>
        </section>
    </div>

    {{-- Simpan --}}
    <div class="up-save">
        <p><i class="fi fi-rs-info"></i> Perubahan baru berlaku setelah Anda klik Simpan Profil.</p>
        <div class="up-save__acts">
            <a href="{{ route('admin.dashboard') }}" class="up-btn up-btn--ghost">Batal</a>
            <button type="submit" class="up-btn up-btn--primary"><i class="fi fi-rs-check"></i> Simpan Profil</button>
        </div>
    </div>
</form>
@endsection
