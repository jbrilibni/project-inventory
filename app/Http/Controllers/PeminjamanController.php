<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailPeminjaman;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['user', 'detail.barang'])->latest()->paginate(10);
        return view('peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $barangs = Barang::where('status', 'tersedia')->where('stok', '>', 0)->get();
        return view('peminjaman.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_peminjam' => 'required|max:150',
            'tgl_pinjam'    => 'required|date',
            'tgl_kembali'   => 'nullable|date|after_or_equal:tgl_pinjam',
            'barang_ids'    => 'required|array|min:1',
            'barang_ids.*'  => 'exists:barang,id',
        ], [
            'nama_peminjam.required' => 'Nama peminjam wajib diisi.',
            'tgl_pinjam.required'    => 'Tanggal pinjam wajib diisi.',
            'barang_ids.required'    => 'Pilih minimal 1 barang.',
        ]);

        DB::transaction(function () use ($request) {
            $peminjaman = Peminjaman::create([
                'id_user'       => session('user_id'),
                'nama_peminjam' => $request->nama_peminjam,
                'jumlah_item'   => count($request->barang_ids),
                'tgl_pinjam'    => $request->tgl_pinjam,
                'tgl_kembali'   => $request->tgl_kembali,
            ]);

            foreach ($request->barang_ids as $id_barang) {
                DetailPeminjaman::create([
                    'id_pinjam'  => $peminjaman->id,
                    'id_barang'  => $id_barang,
                    'status'     => 'dipinjam',
                ]);

                $barang = Barang::find($id_barang);
                $barang->stok -= 1;
                if ($barang->stok <= 0) {
                    $barang->stok   = 0;
                    $barang->status = 'habis';
                }
                $barang->save();
            }
        });

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dicatat.');
    }

    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load(['user', 'detail.barang']);
        return view('peminjaman.show', compact('peminjaman'));
    }

    public function kembalikan(Peminjaman $peminjaman)
    {
        DB::transaction(function () use ($peminjaman) {
            foreach ($peminjaman->detail as $detail) {
                $detail->update(['status' => 'dikembalikan']);

                $barang = $detail->barang;
                $barang->stok += 1;
                $barang->status = 'tersedia';
                $barang->save();
            }

            $peminjaman->update(['tgl_kembali' => now()->toDateString()]);
        });

        return redirect()->route('peminjaman.index')->with('success', 'Barang berhasil dikembalikan.');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        DB::transaction(function () use ($peminjaman) {
            foreach ($peminjaman->detail as $detail) {
                if ($detail->status === 'dipinjam') {
                    $barang = $detail->barang;
                    $barang->stok += 1;
                    $barang->status = 'tersedia';
                    $barang->save();
                }
                $detail->delete();
            }
            $peminjaman->delete();
        });

        return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil dihapus.');
    }
}
