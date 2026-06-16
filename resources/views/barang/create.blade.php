@extends('layouts.app')

@section('title', 'Tambah Barang')
@section('page-title', 'Tambah Barang')
@section('breadcrumb', '<a href="'.route('barang.index').'">Barang</a> / Tambah')

@section('content')
<div class="card" style="max-width:640px">
    <div class="card-header">
        <h2 class="card-title"><i class="bi bi-plus-circle" style="color:#1a56db"></i> Tambah Barang</h2>
        <a href="{{ route('barang.index') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <form action="{{ route('barang.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label" for="nama">Nama Barang <span style="color:#dc2626">*</span></label>
                <input type="text" id="nama" name="nama"
                    class="form-control {{ $errors->has('nama') ? 'is-invalid' : '' }}"
                    value="{{ old('nama') }}" placeholder="Contoh: Laptop Dell">
                @error('nama') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label" for="stok">Stok <span style="color:#dc2626">*</span></label>
                    <input type="number" id="stok" name="stok" min="0"
                        class="form-control {{ $errors->has('stok') ? 'is-invalid' : '' }}"
                        value="{{ old('stok', 0) }}">
                    @error('stok') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="status">Status <span style="color:#dc2626">*</span></label>
                    <select id="status" name="status" class="form-control {{ $errors->has('status') ? 'is-invalid' : '' }}">
                        <option value="tersedia" {{ old('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="habis"    {{ old('status') == 'habis'    ? 'selected' : '' }}>Habis</option>
                    </select>
                    @error('status') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="form-group">
                <label class="form-label" for="id_kat">Kategori</label>
                <select id="id_kat" name="id_kat" class="form-control">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategoris as $k)
                    <option value="{{ $k->id }}" {{ old('id_kat') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display:flex;gap:10px">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                <a href="{{ route('barang.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
