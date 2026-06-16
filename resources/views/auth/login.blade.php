@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="auth-form">
    <h2 class="auth-form-title">Selamat Datang!</h2>
    <p class="auth-form-sub">Silakan masuk ke akun Anda untuk melanjutkan.</p>

    @if($errors->has('login'))
        <div class="alert-danger">
            <i class="bi bi-x-circle-fill"></i> {{ $errors->first('login') }}
        </div>
    @endif

    @if(session('success'))
        <div class="alert-success">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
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
                    placeholder="Masukkan password">
            </div>
            @error('pass') <span class="invalid-feedback">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="btn-submit">
            <i class="bi bi-box-arrow-in-right"></i> Masuk
        </button>
    </form>

    <div class="auth-link">
        Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
    </div>
</div>
@endsection
