@extends('layouts.app')

@section('title', 'Edit User')
@section('page-title', 'Edit User')
@section('breadcrumb', '<a href="'.route('user.index').'">User</a> / Edit')

@section('content')
<div class="card" style="max-width:640px">
    <div class="card-header">
        <h2 class="card-title"><i class="bi bi-pencil-square" style="color:#d97706"></i> Edit User</h2>
        <a href="{{ route('user.index') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <form action="{{ route('user.update', $user) }}" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label class="form-label" for="username">Username <span style="color:#dc2626">*</span></label>
                <input type="text" id="username" name="username"
                    class="form-control {{ $errors->has('username') ? 'is-invalid' : '' }}"
                    value="{{ old('username', $user->username) }}" placeholder="Masukkan username">
                @error('username') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            
            <div class="alert alert-info" style="background:#eff6ff;color:#1e40af;border-left:4px solid #1a56db;padding:12px;border-radius:8px;margin-bottom:20px;font-size:13px">
                <i class="bi bi-info-circle-fill"></i> Kosongkan password jika tidak ingin mengubahnya.
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label" for="pass">Password Baru (Opsional)</label>
                    <input type="password" id="pass" name="pass"
                        class="form-control {{ $errors->has('pass') ? 'is-invalid' : '' }}"
                        placeholder="Minimal 6 karakter">
                    @error('pass') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="pass_confirmation">Konfirmasi Password Baru</label>
                    <input type="password" id="pass_confirmation" name="pass_confirmation"
                        class="form-control" placeholder="Ulangi password">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="role">Role <span style="color:#dc2626">*</span></label>
                <select id="role" name="role" class="form-control {{ $errors->has('role') ? 'is-invalid' : '' }}"
                    {{ $user->id === session('user_id') ? 'disabled' : '' }}>
                    <option value="user"  {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User</option>
                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @if($user->id === session('user_id'))
                    <input type="hidden" name="role" value="{{ $user->role }}">
                    <small style="color:#64748b;font-size:12px;margin-top:4px;display:block">Anda tidak bisa mengubah role akun Anda sendiri.</small>
                @endif
                @error('role') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            
            <div style="display:flex;gap:10px;margin-top:8px">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update</button>
                <a href="{{ route('user.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
