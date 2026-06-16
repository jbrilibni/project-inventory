@extends('layouts.app')

@section('title', 'Detail Peminjaman')
@section('page-title', 'Detail Peminjaman')
@section('breadcrumb', '<a href="'.route('peminjaman.index').'">Peminjaman</a> / Detail')

@section('content')
<div class="card" style="max-width:700px">
    <div class="card-header">
        <h2 class="card-title"><i class="bi bi-file-earmark-text" style="color:#1a56db"></i> Detail Peminjaman #{{ $peminjaman->id }}</h2>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <table style="width:100%;margin-bottom:24px">
            <tr>
                <td style="padding:8px 0;color:#64748b;font-size:14px;width:160px">Nama Peminjam</td>
                <td style="padding:8px 0;font-weight:600">{{ $peminjaman->nama_peminjam }}</td>
            </tr>
            <tr>
                <td style="padding:8px 0;color:#64748b;font-size:14px">User</td>
                <td style="padding:8px 0">{{ $peminjaman->user->username ?? '-' }}</td>
            </tr>
            <tr>
                <td style="padding:8px 0;color:#64748b;font-size:14px">Tanggal Pinjam</td>
                <td style="padding:8px 0">{{ $peminjaman->tgl_pinjam->format('d F Y') }}</td>
            </tr>
            <tr>
                <td style="padding:8px 0;color:#64748b;font-size:14px">Tanggal Kembali</td>
                <td style="padding:8px 0">{{ $peminjaman->tgl_kembali ? $peminjaman->tgl_kembali->format('d F Y') : '<span style="color:#d97706">Belum dikembalikan</span>' }}</td>
            </tr>
            <tr>
                <td style="padding:8px 0;color:#64748b;font-size:14px">Status</td>
                <td style="padding:8px 0">
                    @if($peminjaman->tgl_kembali)
                        <span class="badge badge-success"><i class="bi bi-check-circle-fill"></i> Selesai</span>
                    @else
                        <span class="badge badge-warning"><i class="bi bi-clock-fill"></i> Dipinjam</span>
                    @endif
                </td>
            </tr>
        </table>

        <h3 style="font-size:15px;font-weight:700;margin-bottom:14px;color:#0f172a">
            <i class="bi bi-list-ul"></i> Daftar Barang ({{ $peminjaman->jumlah_item }} item)
        </h3>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Barang</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($peminjaman->detail as $i => $d)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td style="font-weight:600">{{ $d->barang->nama ?? '-' }}</td>
                        <td>
                            @if($d->status === 'dikembalikan')
                                <span class="badge badge-success"><i class="bi bi-check-circle-fill"></i> Dikembalikan</span>
                            @else
                                <span class="badge badge-warning"><i class="bi bi-clock-fill"></i> Dipinjam</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if(!$peminjaman->tgl_kembali)
        <div style="margin-top:20px">
            <form action="{{ route('peminjaman.kembalikan', $peminjaman) }}" method="POST"
                onsubmit="return confirm('Konfirmasi pengembalian semua barang?')">
                @csrf
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-arrow-return-left"></i> Kembalikan Semua Barang
                </button>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection
