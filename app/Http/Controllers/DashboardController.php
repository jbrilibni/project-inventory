<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Kategori;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang     = Barang::count();
        $barangTersedia  = Barang::where('status', 'tersedia')->count();
        $barangHabis     = Barang::where('status', 'habis')->count();
        $totalKategori   = Kategori::count();
        $totalPeminjaman = Peminjaman::count();
        $totalUser       = User::count();
        $peminjamanAktif = Peminjaman::whereNull('tgl_kembali')->count();
        $recentPeminjaman = Peminjaman::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalBarang', 'barangTersedia', 'barangHabis',
            'totalKategori', 'totalPeminjaman', 'totalUser',
            'peminjamanAktif', 'recentPeminjaman'
        ));
    }
}
