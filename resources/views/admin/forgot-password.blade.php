@extends('admin.layouts.auth')

@section('title', 'Lupa Password')
@section('icon', 'fi-rs-key')
@section('heading', 'Lupa Password?')
@section('subheading', 'Masukkan email akun admin, kami kirimkan tautan untuk membuat password baru.')

@section('content')
    <form method="POST" action="{{ route('admin.password.email') }}" class="au-form"
          x-data="{ sending: false }" @submit="sending = true">
        @csrf

        <div>
            <label for="email" class="au-label">Email</label>
            <div class="au-field">
                <i class="fi fi-rs-envelope"></i>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                       class="au-input @error('email') is-invalid @enderror" placeholder="nama@pema.co.id">
            </div>
        </div>

        <button type="submit" class="au-btn" :disabled="sending">
            <span x-show="!sending" style="display:inline-flex;align-items:center;gap:.55rem"><i class="fi fi-rs-paper-plane"></i> Kirim Tautan Reset</span>
            <span x-show="sending" x-cloak style="display:inline-flex;align-items:center;gap:.55rem"><span class="au-spin"></span> Mengirim...</span>
        </button>

        <a href="{{ route('admin.login') }}" class="au-link"><i class="fi fi-rs-arrow-left"></i> Kembali ke halaman masuk</a>
    </form>

@endsection
