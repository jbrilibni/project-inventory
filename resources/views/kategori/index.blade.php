@extends('layouts.app')

@section('title', 'Kategori')
@section('page-title', 'Kategori')
@section('breadcrumb', 'Kategori')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="bi bi-tags-fill" style="color:#1a56db"></i> Daftar Kategori</h2>
        <a href="{{ route('kategori.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Kategori
        </a>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th width="50">#</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Barang</th>
                    <th width="140">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategoris as $i => $k)
                <tr>
                    <td>{{ $kategoris->firstItem() + $i }}</td>
                    <td style="font-weight:600">{{ $k->nama }}</td>
                    <td style="color:#64748b">{{ $k->deskripsi ?? '-' }}</td>
                    <td><span class="badge badge-primary">{{ $k->barang_count }} barang</span></td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('kategori.edit', $k) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('kategori.destroy', $k) }}" method="POST"
                                onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <i class="bi bi-tags"></i>
                            <p>Belum ada kategori. <a href="{{ route('kategori.create') }}">Tambah sekarang</a></p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($kategoris->hasPages())
    <div class="pagination-wrap">{{ $kategoris->links() }}</div>
    @endif
</div>
@endsection
