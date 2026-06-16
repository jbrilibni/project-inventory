@extends('layouts.app')

@section('title', 'Barang')
@section('page-title', 'Barang')
@section('breadcrumb', 'Barang')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="bi bi-box-seam" style="color:#1a56db"></i> Daftar Barang</h2>
        <a href="{{ route('barang.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Barang
        </a>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th width="50">#</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th width="140">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($barangs as $i => $b)
                <tr>
                    <td>{{ $barangs->firstItem() + $i }}</td>
                    <td style="font-weight:600">{{ $b->nama }}</td>
                    <td>{{ $b->kategori->nama ?? '<span style="color:#94a3b8">-</span>' }}</td>
                    <td>
                        <span style="font-weight:600;color:{{ $b->stok <= 0 ? '#dc2626' : ($b->stok <= 5 ? '#d97706' : '#059669') }}">
                            {{ $b->stok }}
                        </span>
                    </td>
                    <td>
                        @if($b->status === 'tersedia')
                            <span class="badge badge-success"><i class="bi bi-check-circle-fill"></i> Tersedia</span>
                        @else
                            <span class="badge badge-danger"><i class="bi bi-x-circle-fill"></i> Habis</span>
                        @endif
                    </td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('barang.edit', $b) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('barang.destroy', $b) }}" method="POST"
                                onsubmit="return confirm('Hapus barang ini?')">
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
                    <td colspan="6">
                        <div class="empty-state">
                            <i class="bi bi-box-seam"></i>
                            <p>Belum ada barang. <a href="{{ route('barang.create') }}">Tambah sekarang</a></p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($barangs->hasPages())
    <div class="pagination-wrap">{{ $barangs->links() }}</div>
    @endif
</div>
@endsection
