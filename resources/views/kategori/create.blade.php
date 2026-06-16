@extends('layouts.app')

@section('title', 'Tambah Kategori')
@section('page-title', 'Tambah Kategori')
@section('breadcrumb', '<a href="'.route('kategori.index').'">Kategori</a> / Tambah')

@section('content')
<div class="card" style="max-width:600px">
    <div class="card-header">
        <h2 class="card-title"><i class="bi bi-plus-circle" style="color:#1a56db"></i> Tambah Kategori</h2>
        <a href="{{ route('kategori.index') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <form action="{{ route('kategori.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label" for="nama">Nama Kategori <span style="color:#dc2626">*</span></label>
                <input type="text" id="nama" name="nama"
                    class="form-control {{ $errors->has('nama') ? 'is-invalid' : '' }}"
                    value="{{ old('nama') }}" placeholder="Contoh: Elektronik">
                @error('nama') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label class="form-label" for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control"
                    placeholder="Keterangan kategori (opsional)">{{ old('deskripsi') }}</textarea>
            </div>
            <div style="display:flex;gap:10px">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
