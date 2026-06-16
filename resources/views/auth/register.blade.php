@extends('layouts.auth')

@section('title', 'Daftar Akun')

@section('content')
<div class="auth-form">
    <h2 class="auth-form-title">Buat Akun Baru</h2>
    <p class="auth-form-sub">Daftarkan akun Anda untuk menggunakan sistem.</p>

    <form action="{{ route('register.post') }}" method="POST">
        @csrf

        <div class="form-group">
            <label class="form-label" for="username">Username</label>
            <div class="input-wrap">
                <i class="bi bi-person input-icon"></i>
                <input type="text" id="username" name="username"
                    class="form-control {{ $errors->has('username') ? 'is-invalid' : '' }}"
                    value="{{ old('username') }}" placeholder="Masukkan username" autofocus>
            </div>
            @error('username') <span class="invalid-feedback">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="pass">Password</label>
            <div class="input-wrap">
                <i class="bi bi-lock input-icon"></i>
                <input type="password" id="pass" name="pass"
                    class="form-control {{ $errors->has('pass') ? 'is-invalid' : '' }}"
                    placeholder="Minimal 6 karakter">
            </div>
            @error('pass') <span class="invalid-feedback">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="pass_confirmation">Konfirmasi Password</label>
            <div class="input-wrap">
                <i class="bi bi-shield-lock input-icon"></i>
                <input type="password" id="pass_confirmation" name="pass_confirmation"
                    class="form-control" placeholder="Ulangi password">
            </div>
        </div>

        <button type="submit" class="btn-submit">
            <i class="bi bi-person-plus"></i> Daftar
        </button>
    </form>

    <div class="auth-link">
        Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
    </div>
</div>
@endsection
