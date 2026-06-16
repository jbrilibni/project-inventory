@extends('layouts.app')

@section('title', 'Tambah User')
@section('page-title', 'Tambah User')
@section('breadcrumb', '<a href="'.route('user.index').'">User</a> / Tambah')

@section('content')
<div class="card" style="max-width:640px">
    <div class="card-header">
        <h2 class="card-title"><i class="bi bi-person-plus-fill" style="color:#1a56db"></i> Tambah User</h2>
        <a href="{{ route('user.index') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <form action="{{ route('user.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label" for="username">Username <span style="color:#dc2626">*</span></label>
                <input type="text" id="username" name="username"
                    class="form-control {{ $errors->has('username') ? 'is-invalid' : '' }}"
                    value="{{ old('username') }}" placeholder="Masukkan username">
                @error('username') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            
            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label" for="pass">Password <span style="color:#dc2626">*</span></label>
                    <input type="password" id="pass" name="pass"
                        class="form-control {{ $errors->has('pass') ? 'is-invalid' : '' }}"
                        placeholder="Minimal 6 karakter">
                    @error('pass') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="pass_confirmation">Konfirmasi Password <span style="color:#dc2626">*</span></label>
                    <input type="password" id="pass_confirmation" name="pass_confirmation"
                        class="form-control" placeholder="Ulangi password">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="role">Role <span style="color:#dc2626">*</span></label>
                <select id="role" name="role" class="form-control {{ $errors->has('role') ? 'is-invalid' : '' }}">
                    <option value="user"  {{ old('role') == 'user' ? 'selected' : '' }}>User</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @error('role') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            
            <div style="display:flex;gap:10px;margin-top:8px">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                <a href="{{ route('user.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
