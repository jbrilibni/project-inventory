@extends('layouts.app')

@section('title', 'Tambah Peminjaman')
@section('page-title', 'Tambah Peminjaman')
@section('breadcrumb', '<a href="'.route('peminjaman.index').'">Peminjaman</a> / Tambah')

@section('content')
<div class="card" style="max-width:760px">
    <div class="card-header">
        <h2 class="card-title"><i class="bi bi-plus-circle" style="color:#1a56db"></i> Form Peminjaman</h2>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <form action="{{ route('peminjaman.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label" for="nama_peminjam">Nama Peminjam <span style="color:#dc2626">*</span></label>
                <input type="text" id="nama_peminjam" name="nama_peminjam"
                    class="form-control {{ $errors->has('nama_peminjam') ? 'is-invalid' : '' }}"
                    value="{{ old('nama_peminjam') }}" placeholder="Nama lengkap peminjam">
                @error('nama_peminjam') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label" for="tgl_pinjam">Tanggal Pinjam <span style="color:#dc2626">*</span></label>
                    <input type="date" id="tgl_pinjam" name="tgl_pinjam"
                        class="form-control {{ $errors->has('tgl_pinjam') ? 'is-invalid' : '' }}"
                        value="{{ old('tgl_pinjam', date('Y-m-d')) }}">
                    @error('tgl_pinjam') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="tgl_kembali">Rencana Kembali</label>
                    <input type="date" id="tgl_kembali" name="tgl_kembali"
                        class="form-control"
                        value="{{ old('tgl_kembali') }}">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Pilih Barang <span style="color:#dc2626">*</span></label>
                @error('barang_ids') <span class="invalid-feedback" style="display:block;margin-bottom:8px">{{ $message }}</span> @enderror

                @if($barangs->count())
                <div class="checkbox-grid">
                    @foreach($barangs as $b)
                    <label class="checkbox-item">
                        <input type="checkbox" name="barang_ids[]" value="{{ $b->id }}"
                            {{ in_array($b->id, old('barang_ids', [])) ? 'checked' : '' }}>
                        <div>
                            <div class="checkbox-item-text">{{ $b->nama }}</div>
                            <div class="checkbox-item-sub">Stok: {{ $b->stok }} | {{ $b->kategori->nama ?? 'Tanpa Kategori' }}</div>
                        </div>
                    </label>
                    @endforeach
                </div>
                @else
                <div class="alert alert-warning" style="margin:0">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    Tidak ada barang tersedia. <a href="{{ route('barang.index') }}">Kelola barang</a>
                </div>
                @endif
            </div>
            <div style="display:flex;gap:10px;margin-top:8px">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
