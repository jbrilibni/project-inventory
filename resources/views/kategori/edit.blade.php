@extends('layouts.app')

@section('title', 'Edit Kategori')
@section('page-title', 'Edit Kategori')
@section('breadcrumb', '<a href="'.route('kategori.index').'">Kategori</a> / Edit')

@section('content')
<div class="card" style="max-width:600px">
    <div class="card-header">
        <h2 class="card-title"><i class="bi bi-pencil-square" style="color:#d97706"></i> Edit Kategori</h2>
        <a href="{{ route('kategori.index') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <form action="{{ route('kategori.update', $kategori) }}" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label class="form-label" for="nama">Nama Kategori <span style="color:#dc2626">*</span></label>
                <input type="text" id="nama" name="nama"
                    class="form-control {{ $errors->has('nama') ? 'is-invalid' : '' }}"
                    value="{{ old('nama', $kategori->nama) }}" placeholder="Nama Kategori">
                @error('nama') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label class="form-label" for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control"
                    placeholder="Keterangan kategori">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
            </div>
            <div style="display:flex;gap:10px">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update</button>
                <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
