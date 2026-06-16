@extends('layouts.app')

@section('title', 'Edit Barang')
@section('page-title', 'Edit Barang')
@section('breadcrumb', '<a href="'.route('barang.index').'">Barang</a> / Edit')

@section('content')
<div class="card" style="max-width:640px">
    <div class="card-header">
        <h2 class="card-title"><i class="bi bi-pencil-square" style="color:#d97706"></i> Edit Barang</h2>
        <a href="{{ route('barang.index') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <form action="{{ route('barang.update', $barang) }}" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label class="form-label" for="nama">Nama Barang <span style="color:#dc2626">*</span></label>
                <input type="text" id="nama" name="nama"
                    class="form-control {{ $errors->has('nama') ? 'is-invalid' : '' }}"
                    value="{{ old('nama', $barang->nama) }}" placeholder="Nama Barang">
                @error('nama') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label" for="stok">Stok <span style="color:#dc2626">*</span></label>
                    <input type="number" id="stok" name="stok" min="0"
                        class="form-control {{ $errors->has('stok') ? 'is-invalid' : '' }}"
                        value="{{ old('stok', $barang->stok) }}">
                    @error('stok') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="status">Status <span style="color:#dc2626">*</span></label>
                    <select id="status" name="status" class="form-control">
                        <option value="tersedia" {{ old('status', $barang->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="habis"    {{ old('status', $barang->status) == 'habis'    ? 'selected' : '' }}>Habis</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label" for="id_kat">Kategori</label>
                <select id="id_kat" name="id_kat" class="form-control">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategoris as $k)
                    <option value="{{ $k->id }}" {{ old('id_kat', $barang->id_kat) == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display:flex;gap:10px">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update</button>
                <a href="{{ route('barang.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
