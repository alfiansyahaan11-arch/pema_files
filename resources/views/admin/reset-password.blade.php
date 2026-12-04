@extends('admin.layouts.auth')

@section('title', 'Atur Ulang Password')
@section('icon', 'fi-rs-lock')
@section('heading', 'Buat Password Baru')
@section('subheading')
    Untuk akun <b>{{ $email }}</b>
@endsection

@section('content')
    <form method="POST" action="{{ route('admin.password.update') }}" class="au-form"
          x-data="{
              show: false, password: '', confirmation: '', saving: false,
              get tooShort() { return this.password.length > 0 && this.password.length < 8 },
              get mismatch() { return this.confirmation.length > 0 && this.password !== this.confirmation },
              get cocok() { return this.confirmation.length > 0 && this.password === this.confirmation },
          }"
          @submit="if (password.length < 8 || password !== confirmation) { $event.preventDefault(); return; } saving = true">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ $email }}">

        <div>
            <label for="password" class="au-label">Password Baru</label>
            <div class="au-field">
                <i class="fi fi-rs-lock"></i>
                <input :type="show ? 'text' : 'password'" type="password" id="password" name="password" x-model="password" required autofocus
                       autocomplete="new-password" class="au-input au-input--pw @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter">
                <button type="button" class="au-eye" @click="show = !show" tabindex="-1" :aria-label="show ? 'Sembunyikan' : 'Tampilkan'">
                    <i class="fi" :class="show ? 'fi-rs-crossed-eye' : 'fi-rs-eye'"></i>
                </button>
            </div>
            <p x-show="tooShort" x-cloak class="au-hint is-bad">Password minimal 8 karakter.</p>
        </div>

        <div>
            <label for="password_confirmation" class="au-label">Ulangi Password Baru</label>
            <div class="au-field">
                <i class="fi fi-rs-lock"></i>
                <input :type="show ? 'text' : 'password'" type="password" id="password_confirmation" name="password_confirmation" x-model="confirmation" required
                       autocomplete="new-password" class="au-input" placeholder="Ketik ulang password baru">
            </div>
            <p x-show="mismatch" x-cloak class="au-hint is-bad">Konfirmasi password tidak cocok.</p>
            <p x-show="cocok" x-cloak class="au-hint is-ok">Password cocok.</p>
        </div>

        <button type="submit" class="au-btn" :disabled="saving">
            <span x-show="!saving" style="display:inline-flex;align-items:center;gap:.55rem"><i class="fi fi-rs-check"></i> Simpan Password Baru</span>
            <span x-show="saving" x-cloak style="display:inline-flex;align-items:center;gap:.55rem"><span class="au-spin"></span> Menyimpan...</span>
        </button>

        <a href="{{ route('admin.password.request') }}" class="au-link"><i class="fi fi-rs-refresh"></i> Tautan kedaluwarsa? Minta tautan baru</a>
    </form>
@endsection
