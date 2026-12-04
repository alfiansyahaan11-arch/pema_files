{{-- Form bersama Tambah/Edit Pengguna. Variabel: $user (null saat tambah) --}}
@php
    $edit = isset($user) && $user;
    $superAdmin = $edit && $user->hasRole('super_admin');
    $roleAwal = old('role', $edit ? ($user->hasRole('admin') ? 'admin' : ($user->hasRole('editor') ? 'editor' : '')) : 'editor');
@endphp

@push('styles')
<style>
    .uf i.fi { display: inline-flex; line-height: 1; }
    .uf { display: flex; flex-direction: column; gap: 1.25rem; max-width: 68rem; margin: 0 auto; }

    .uf-hero { position: relative; overflow: hidden; isolation: isolate; display: flex; align-items: center; gap: 1rem; padding: 1.4rem 1.6rem; border-radius: 1.4rem; background: linear-gradient(135deg, #053468 0%, #042c57 55%, #031f40 100%); color: #fff; box-shadow: 0 20px 40px -26px rgba(4,44,87,.7); }
    .uf-hero::before { content: ''; position: absolute; z-index: -1; right: -60px; top: 50%; width: 280px; aspect-ratio: 1; transform: translateY(-50%); background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .1; }
    .uf-back { width: 42px; height: 42px; flex-shrink: 0; border-radius: 12px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.16); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 16px; transition: background-color .2s; }
    .uf-back:hover { background: rgba(255,255,255,.2); }
    .uf-hero__icon { width: 48px; height: 48px; flex-shrink: 0; border-radius: 14px; background: rgba(232,191,74,.16); color: #e8bf4a; display: flex; align-items: center; justify-content: center; font-size: 19px; }
    .uf-hero h1 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.3rem; font-weight: 700; }
    .uf-hero__sub { margin-top: .15rem; font-size: .84rem; color: rgba(255,255,255,.7); }
    @media (max-width: 640px) { .uf-hero__icon { display: none; } }

    .uf-layout { display: grid; gap: 1.25rem; align-items: start; }
    @media (min-width: 1024px) { .uf-layout { grid-template-columns: minmax(0, 1fr) 300px; gap: 1.5rem; } }
    .uf-form { display: flex; flex-direction: column; gap: 1.25rem; min-width: 0; }
    .uf-card { background: #fff; border: 1px solid #eef0f3; border-radius: 1.3rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .uf-card__head { display: flex; align-items: center; gap: .8rem; padding: 1rem 1.3rem; border-bottom: 1px solid #f1f5f9; }
    .uf-card__no { width: 28px; height: 28px; flex-shrink: 0; border-radius: 9px; background: #eef4fc; color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-size: .78rem; font-weight: 700; }
    .uf-card__head h3 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: .95rem; font-weight: 600; color: #0f172a; }
    .uf-card__head p { font-size: .75rem; color: #94a3b8; }
    .uf-card__body { padding: 1.3rem; display: grid; gap: 1.05rem; }
    .uf-grid2 { display: grid; gap: 1.05rem; }
    @media (min-width: 640px) { .uf-grid2 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }

    .uf-label { display: flex; align-items: center; justify-content: space-between; gap: .5rem; margin-bottom: .45rem; font-size: .82rem; font-weight: 600; color: #334155; }
    .uf-label small { font-weight: 500; color: #94a3b8; font-size: .72rem; }
    .uf-field { position: relative; display: flex; align-items: center; }
    .uf-field > i { position: absolute; left: .95rem; color: #94a3b8; font-size: 14px; pointer-events: none; transition: color .2s; }
    .uf-field:focus-within > i { color: #0A6AC9; }
    .uf-input { width: 100%; height: 46px; padding: 0 1rem 0 2.65rem; border: 1.5px solid #e2e8f0; border-radius: 12px; background: #f8fafc; font-size: .88rem; color: #0f172a; outline: none; transition: border-color .2s, box-shadow .2s, background-color .2s; }
    .uf-input::placeholder { color: #a0aec0; }
    .uf-input:focus { border-color: #0A6AC9; background: #fff; box-shadow: 0 0 0 4px rgba(10,106,201,.1); }
    .uf-input.is-invalid { border-color: #fca5a5; background: #fffafa; }
    .uf-input--pw { padding-right: 3rem; }
    .uf-eye { position: absolute; right: .35rem; width: 38px; height: 38px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #94a3b8; font-size: 14px; transition: color .2s, background-color .2s; }
    .uf-eye:hover { color: #0A6AC9; background: #eef4fc; }
    .uf-err { display: flex; align-items: center; gap: .3rem; margin-top: .4rem; font-size: .75rem; color: #dc2626; }
    .uf-hint { display: flex; align-items: flex-start; gap: .45rem; padding: .65rem .85rem; border-radius: 11px; background: #f8fafc; border: 1px dashed #dbe3ee; font-size: .76rem; color: #64748b; line-height: 1.5; }
    .uf-hint i { margin-top: .15rem; color: #0A6AC9; }

    .uf-gen { display: inline-flex; align-items: center; gap: .4rem; height: 34px; padding: 0 .8rem; border-radius: 10px; background: #fdf6e7; color: #a16207; font-size: .76rem; font-weight: 600; transition: background-color .2s, color .2s; }
    .uf-gen:hover { background: #d4a73a; color: #fff; }
    .uf-genbox { display: flex; align-items: center; gap: .6rem; padding: .7rem .85rem; border-radius: 12px; background: #f0fdf4; border: 1px solid #bbf7d0; }
    .uf-genbox code { flex: 1; min-width: 0; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: .84rem; color: #14532d; word-break: break-all; }
    .uf-genbox button { flex-shrink: 0; display: inline-flex; align-items: center; gap: .3rem; height: 32px; padding: 0 .75rem; border-radius: 9px; background: #16a34a; color: #fff; font-size: .74rem; font-weight: 600; }
    .uf-genbox small { display: block; font-size: .7rem; color: #15803d; margin-top: .15rem; }

    .uf-meter { display: flex; gap: .3rem; margin-top: .55rem; }
    .uf-meter span { flex: 1; height: 5px; border-radius: 9999px; background: #e2e8f0; transition: background-color .25s; }
    .uf-meter__txt { margin-top: .35rem; font-size: .72rem; font-weight: 600; }
    .uf-match { display: flex; align-items: center; gap: .3rem; margin-top: .4rem; font-size: .74rem; font-weight: 600; }
    .uf-match.is-ok { color: #15803d; }
    .uf-match.is-bad { color: #dc2626; }

    .uf-roles { display: grid; gap: .8rem; }
    @media (min-width: 640px) { .uf-roles { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    .uf-role { position: relative; display: flex; gap: .85rem; padding: 1rem 1.05rem; border-radius: 14px; border: 1.5px solid #e2e8f0; background: #fff; cursor: pointer; transition: border-color .2s, background-color .2s, box-shadow .2s; }
    .uf-role:hover { border-color: #cbd5e1; }
    .uf-role input { position: absolute; opacity: 0; pointer-events: none; }
    .uf-role__icon { width: 40px; height: 40px; flex-shrink: 0; border-radius: 12px; background: var(--rs); color: var(--rc); display: flex; align-items: center; justify-content: center; font-size: 16px; }
    .uf-role strong { display: block; font-size: .88rem; font-weight: 700; color: #0f172a; }
    .uf-role small { display: block; margin-top: .15rem; font-size: .74rem; line-height: 1.5; color: #64748b; }
    .uf-role__check { position: absolute; top: .75rem; right: .75rem; width: 20px; height: 20px; border-radius: 9999px; border: 2px solid #cbd5e1; display: flex; align-items: center; justify-content: center; font-size: 10px; color: transparent; transition: all .2s; }
    .uf-role.is-on { border-color: var(--rc); background: var(--rs); box-shadow: 0 10px 24px -18px var(--rc); }
    .uf-role.is-on .uf-role__check { border-color: var(--rc); background: var(--rc); color: #fff; }
    .uf-super { display: flex; align-items: center; gap: .85rem; padding: 1rem 1.05rem; border-radius: 14px; border: 1.5px solid #f5e6c4; background: #fdf6e7; }
    .uf-super i.uf-super__icon { width: 40px; height: 40px; border-radius: 12px; background: linear-gradient(135deg, #d4a73a, #e8bf4a); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 16px; }
    .uf-super strong { font-size: .88rem; color: #0f172a; }
    .uf-super small { display: block; font-size: .74rem; color: #92400e; }

    .uf-actions { display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: .6rem; }
    .uf-btn { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; height: 46px; padding: 0 1.4rem; border-radius: 12px; font-size: .88rem; font-weight: 600; transition: background-color .2s, filter .2s, color .2s; }
    .uf-btn--ghost { background: #fff; border: 1px solid #e2e8f0; color: #475569; }
    .uf-btn--ghost:hover { background: #f8fafc; color: #0f172a; }
    .uf-btn--primary { background: linear-gradient(135deg, #0A6AC9, #0857a6); color: #fff; box-shadow: 0 12px 24px -12px rgba(10,106,201,.75); }
    .uf-btn--primary:hover { filter: brightness(1.07); }
    @media (max-width: 640px) { .uf-actions .uf-btn { flex: 1; } }

    /* Pratinjau kartu akun */
    .uf-preview { position: sticky; top: 5.5rem; }
    .uf-preview__lbl { display: flex; align-items: center; gap: .45rem; margin-bottom: .7rem; padding: 0 .25rem; font-size: .72rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: #94a3b8; }
    .uf-preview__lbl span { width: 7px; height: 7px; border-radius: 9999px; background: #22c55e; }
    .uf-pv { overflow: hidden; background: #fff; border: 1px solid #eef0f3; border-radius: 1.3rem; box-shadow: 0 20px 40px -30px rgba(4,44,87,.5); text-align: center; }
    .uf-pv__cover { height: 70px; background: linear-gradient(135deg, #053468, #031f40); position: relative; overflow: hidden; }
    .uf-pv__cover::before { content: ''; position: absolute; right: -30px; top: -40px; width: 150px; aspect-ratio: 1; background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .14; }
    .uf-pv__ava { width: 76px; height: 76px; margin: -38px auto 0; position: relative; border-radius: 9999px; border: 4px solid #fff; background: linear-gradient(160deg, #eef4fc, #dbe7f6); color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.8rem; font-weight: 700; box-shadow: 0 10px 20px -12px rgba(4,44,87,.6); }
    .uf-pv__body { padding: .7rem 1.1rem 1.2rem; }
    .uf-pv__name { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1rem; font-weight: 700; color: #0f172a; word-break: break-word; }
    .uf-pv__mail { margin-top: .15rem; font-size: .76rem; color: #64748b; word-break: break-all; }
    .uf-pv__role { display: inline-flex; align-items: center; gap: .3rem; margin-top: .7rem; padding: .25rem .7rem; border-radius: 9999px; background: var(--rs); color: var(--rc); font-size: .72rem; font-weight: 700; }
    .uf-tips { margin-top: 1rem; padding: .9rem 1rem; border-radius: 1rem; background: #fdf6e7; border: 1px solid #f5e6c4; font-size: .76rem; line-height: 1.6; color: #92400e; }
    .uf-tips strong { display: block; margin-bottom: .2rem; }
    @media (max-width: 1023px) { .uf-preview { position: static; } }
</style>
@endpush

<div class="uf" x-data="{
        nama: @js(old('name', $user->name ?? '')),
        email: @js(old('email', $user->email ?? '')),
        role: @js($superAdmin ? 'super_admin' : $roleAwal),
        pw: '', pw2: '', lihat1: false, lihat2: false, dibuat: '', tersalin: false,
        generate() {
            const c = 'abcdefghijkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789!@#$%&*';
            const a = new Uint32Array(14); crypto.getRandomValues(a);
            this.pw = this.pw2 = this.dibuat = Array.from(a, n => c[n % c.length]).join('');
            this.lihat1 = true; this.tersalin = false;
        },
        salin() { navigator.clipboard.writeText(this.dibuat).then(() => { this.tersalin = true; setTimeout(() => this.tersalin = false, 2000); }); },
        get kekuatan() {
            const p = this.pw; if (!p) return 0;
            let s = 0;
            if (p.length >= 8) s++;
            if (/[A-Z]/.test(p) && /[a-z]/.test(p)) s++;
            if (/\d/.test(p)) s++;
            if (/[^A-Za-z0-9]/.test(p) || p.length >= 12) s++;
            return s;
        },
        get inisial() { return (this.nama || '?').trim().charAt(0).toUpperCase() || '?'; },
        get peran() { return { admin: ['Admin', '#0A6AC9', '#eef4fc'], editor: ['Editor', '#7c3aed', '#f5f3ff'], super_admin: ['Super Admin', '#a16207', '#fdf6e7'] }[this.role] || ['Pilih peran', '#64748b', '#f1f5f9']; }
     }">

    <section class="uf-hero">
        <a href="{{ route('admin.users.index') }}" class="uf-back" aria-label="Kembali"><i class="fi fi-rs-arrow-small-left"></i></a>
        <span class="uf-hero__icon"><i class="fi {{ $edit ? 'fi-rs-user-pen' : 'fi-rs-user-add' }}"></i></span>
        <div>
            <h1>{{ $edit ? 'Edit Pengguna' : 'Tambah Pengguna' }}</h1>
            <p class="uf-hero__sub">{{ $edit ? 'Perbarui data akun dan hak akses pengguna' : 'Buat akun baru untuk mengakses panel admin' }}</p>
        </div>
    </section>

    <div class="uf-layout">
        <form method="POST" action="{{ $edit ? route('admin.users.update', $user) : route('admin.users.store') }}" class="uf-form">
            @csrf
            @if($edit) @method('PUT') @endif

            {{-- 1. Akun --}}
            <section class="uf-card">
                <div class="uf-card__head">
                    <span class="uf-card__no">1</span>
                    <div><h3>Informasi Akun</h3><p>Nama dan email yang dipakai untuk masuk</p></div>
                </div>
                <div class="uf-card__body">
                    <div class="uf-grid2">
                        <div>
                            <label for="name" class="uf-label">Nama Lengkap</label>
                            <div class="uf-field">
                                <i class="fi fi-rs-user"></i>
                                <input type="text" id="name" name="name" x-model="nama" class="uf-input @error('name') is-invalid @enderror" placeholder="Contoh: Budi Santoso">
                            </div>
                            @error('name')<p class="uf-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="email" class="uf-label">Email</label>
                            <div class="uf-field">
                                <i class="fi fi-rs-envelope"></i>
                                <input type="email" id="email" name="email" x-model="email" class="uf-input @error('email') is-invalid @enderror" placeholder="nama@pema.co.id">
                            </div>
                            @error('email')<p class="uf-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>
            </section>

            {{-- 2. Password --}}
            <section class="uf-card">
                <div class="uf-card__head">
                    <span class="uf-card__no">2</span>
                    <div><h3>{{ $edit ? 'Ganti Password' : 'Password' }}</h3><p>{{ $edit ? 'Kosongkan jika tidak ingin mengganti password' : 'Minimal 8 karakter' }}</p></div>
                    <button type="button" class="uf-gen" style="margin-left:auto" @click="generate()"><i class="fi fi-rs-magic-wand"></i> Buat otomatis</button>
                </div>
                <div class="uf-card__body">
                    <div x-show="dibuat" x-cloak class="uf-genbox">
                        <div style="flex:1;min-width:0">
                            <code x-text="dibuat"></code>
                            <small>Password dibuat otomatis & sudah diisi di kedua kolom. Salin lalu berikan ke pengguna.</small>
                        </div>
                        <button type="button" @click="salin()"><i class="fi" :class="tersalin ? 'fi-rs-check' : 'fi-rs-copy'"></i> <span x-text="tersalin ? 'Tersalin' : 'Salin'"></span></button>
                    </div>
                    <div class="uf-grid2">
                        <div>
                            <label for="password" class="uf-label">{{ $edit ? 'Password Baru' : 'Password' }}</label>
                            <div class="uf-field">
                                <i class="fi fi-rs-lock"></i>
                                <input :type="lihat1 ? 'text' : 'password'" type="password" id="password" name="password" x-model="pw" autocomplete="new-password" class="uf-input uf-input--pw @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter">
                                <button type="button" class="uf-eye" @click="lihat1 = !lihat1" :aria-label="lihat1 ? 'Sembunyikan' : 'Tampilkan'"><i class="fi" :class="lihat1 ? 'fi-rs-crossed-eye' : 'fi-rs-eye'"></i></button>
                            </div>
                            <template x-if="pw">
                                <div>
                                    <div class="uf-meter">
                                        <template x-for="n in 4" :key="n">
                                            <span :style="n <= kekuatan ? 'background:' + ['#ef4444','#f59e0b','#3b82f6','#16a34a'][kekuatan - 1] : ''"></span>
                                        </template>
                                    </div>
                                    <p class="uf-meter__txt" :style="'color:' + ['#ef4444','#ef4444','#f59e0b','#3b82f6','#16a34a'][kekuatan]" x-text="['Terlalu lemah', 'Lemah', 'Cukup', 'Kuat', 'Sangat kuat'][kekuatan]"></p>
                                </div>
                            </template>
                            @error('password')<p class="uf-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="password_confirmation" class="uf-label">Konfirmasi Password</label>
                            <div class="uf-field">
                                <i class="fi fi-rs-lock"></i>
                                <input :type="lihat2 ? 'text' : 'password'" type="password" id="password_confirmation" name="password_confirmation" x-model="pw2" autocomplete="new-password" class="uf-input uf-input--pw" placeholder="Ulangi password">
                                <button type="button" class="uf-eye" @click="lihat2 = !lihat2" :aria-label="lihat2 ? 'Sembunyikan' : 'Tampilkan'"><i class="fi" :class="lihat2 ? 'fi-rs-crossed-eye' : 'fi-rs-eye'"></i></button>
                            </div>
                            <template x-if="pw2">
                                <p class="uf-match" :class="pw === pw2 ? 'is-ok' : 'is-bad'">
                                    <i class="fi" :class="pw === pw2 ? 'fi-rs-check-circle' : 'fi-rs-circle-xmark'"></i>
                                    <span x-text="pw === pw2 ? 'Password cocok' : 'Password belum sama'"></span>
                                </p>
                            </template>
                        </div>
                    </div>
                </div>
            </section>

            {{-- 3. Peran --}}
            <section class="uf-card">
                <div class="uf-card__head">
                    <span class="uf-card__no">3</span>
                    <div><h3>Peran Pengguna</h3><p>Menentukan apa saja yang boleh dilakukan di panel admin</p></div>
                </div>
                <div class="uf-card__body">
                    @if($superAdmin)
                        <div class="uf-super">
                            <i class="fi fi-rs-shield-check uf-super__icon"></i>
                            <div><strong>Super Admin</strong><small>Peran Super Admin tidak dapat diubah lewat form ini.</small></div>
                        </div>
                    @else
                        <div class="uf-roles">
                            <label class="uf-role" :class="role === 'admin' && 'is-on'" style="--rc:#0A6AC9; --rs:#eef4fc">
                                <input type="radio" name="role" value="admin" x-model="role">
                                <span class="uf-role__icon"><i class="fi fi-rs-shield-check"></i></span>
                                <span><strong>Admin</strong><small>Akses penuh — bisa tambah, edit, dan hapus semua konten.</small></span>
                                <span class="uf-role__check"><i class="fi fi-rs-check"></i></span>
                            </label>
                            <label class="uf-role" :class="role === 'editor' && 'is-on'" style="--rc:#7c3aed; --rs:#f5f3ff">
                                <input type="radio" name="role" value="editor" x-model="role">
                                <span class="uf-role__icon"><i class="fi fi-rs-edit"></i></span>
                                <span><strong>Editor</strong><small>Bisa tambah &amp; edit konten, tetapi tidak bisa menghapus.</small></span>
                                <span class="uf-role__check"><i class="fi fi-rs-check"></i></span>
                            </label>
                        </div>
                        @error('role')<p class="uf-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                    @endif
                </div>
            </section>

            <div class="uf-actions">
                <a href="{{ route('admin.users.index') }}" class="uf-btn uf-btn--ghost">Batal</a>
                <button type="submit" class="uf-btn uf-btn--primary"><i class="fi fi-rs-check"></i> {{ $edit ? 'Simpan Perubahan' : 'Simpan Pengguna' }}</button>
            </div>
        </form>

        {{-- Pratinjau --}}
        <aside class="uf-preview">
            <p class="uf-preview__lbl"><span></span> Pratinjau Akun</p>
            <div class="uf-pv">
                <div class="uf-pv__cover"></div>
                <div class="uf-pv__ava" x-text="inisial"></div>
                <div class="uf-pv__body">
                    <p class="uf-pv__name" x-text="nama || 'Nama pengguna'"></p>
                    <p class="uf-pv__mail" x-text="email || 'email@pema.co.id'"></p>
                    <span class="uf-pv__role" :style="'--rc:' + peran[1] + '; --rs:' + peran[2]"><i class="fi fi-rs-shield-check"></i> <span x-text="peran[0]"></span></span>
                </div>
            </div>
            <div class="uf-tips">
                <strong>Tips keamanan</strong>
                Gunakan password minimal 8 karakter dengan kombinasi huruf besar, huruf kecil, angka, dan simbol.
            </div>
        </aside>
    </div>
</div>
