@extends('layouts.app')

@section('title', 'Peminjaman')
@section('page-title', 'Peminjaman')
@section('breadcrumb', 'Peminjaman')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="bi bi-arrow-left-right" style="color:#1a56db"></i> Daftar Peminjaman</h2>
        <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Peminjaman
        </a>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Peminjam</th>
                    <th>User</th>
                    <th>Jumlah Item</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamans as $i => $p)
                <tr>
                    <td>{{ $peminjamans->firstItem() + $i }}</td>
                    <td style="font-weight:600">{{ $p->nama_peminjam }}</td>
                    <td>{{ $p->user->username ?? '-' }}</td>
                    <td>{{ $p->jumlah_item }} item</td>
                    <td>{{ $p->tgl_pinjam->format('d M Y') }}</td>
                    <td>{{ $p->tgl_kembali ? $p->tgl_kembali->format('d M Y') : '-' }}</td>
                    <td>
                        @if($p->tgl_kembali)
                            <span class="badge badge-success"><i class="bi bi-check-circle-fill"></i> Selesai</span>
                        @else
                            <span class="badge badge-warning"><i class="bi bi-clock-fill"></i> Dipinjam</span>
                        @endif
                    </td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('peminjaman.show', $p) }}" class="btn btn-secondary btn-sm">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if(!$p->tgl_kembali)
                            <form action="{{ route('peminjaman.kembalikan', $p) }}" method="POST"
                                onsubmit="return confirm('Konfirmasi pengembalian barang?')">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="bi bi-arrow-return-left"></i> Kembalikan
                                </button>
                            </form>
                            @endif
                            <form action="{{ route('peminjaman.destroy', $p) }}" method="POST"
                                onsubmit="return confirm('Hapus data peminjaman ini?')">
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
                    <td colspan="8">
                        <div class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <p>Belum ada data peminjaman.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($peminjamans->hasPages())
    <div class="pagination-wrap">{{ $peminjamans->links() }}</div>
    @endif
</div>
@endsection
