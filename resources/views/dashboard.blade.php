@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="bi bi-box-seam"></i></div>
        <div>
            <div class="stat-value">{{ $totalBarang }}</div>
            <div class="stat-label">Total Barang</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="bi bi-check-circle"></i></div>
        <div>
            <div class="stat-value">{{ $barangTersedia }}</div>
            <div class="stat-label">Barang Tersedia</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="bi bi-x-circle"></i></div>
        <div>
            <div class="stat-value">{{ $barangHabis }}</div>
            <div class="stat-label">Barang Habis</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon yellow"><i class="bi bi-tags"></i></div>
        <div>
            <div class="stat-value">{{ $totalKategori }}</div>
            <div class="stat-label">Total Kategori</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon cyan"><i class="bi bi-arrow-left-right"></i></div>
        <div>
            <div class="stat-value">{{ $totalPeminjaman }}</div>
            <div class="stat-label">Total Peminjaman</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple"><i class="bi bi-clock-history"></i></div>
        <div>
            <div class="stat-value">{{ $peminjamanAktif }}</div>
            <div class="stat-label">Sedang Dipinjam</div>
        </div>
    </div>
</div>

<!-- Recent Peminjaman -->
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="bi bi-clock-history" style="color:#1a56db"></i> Peminjaman Terbaru</h2>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-arrow-right"></i> Lihat Semua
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
                </tr>
            </thead>
            <tbody>
                @forelse($recentPeminjaman as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td style="font-weight:600">{{ $p->nama_peminjam }}</td>
                    <td>{{ $p->user->username ?? '-' }}</td>
                    <td>{{ $p->jumlah_item }} item</td>
                    <td>{{ $p->tgl_pinjam->format('d M Y') }}</td>
                    <td>{{ $p->tgl_kembali ? $p->tgl_kembali->format('d M Y') : '-' }}</td>
                    <td>
                        @if($p->tgl_kembali)
                            <span class="badge badge-success"><i class="bi bi-check-circle-fill"></i> Dikembalikan</span>
                        @else
                            <span class="badge badge-warning"><i class="bi bi-clock-fill"></i> Dipinjam</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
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
</div>

@endsection
