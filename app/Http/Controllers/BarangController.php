<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::with('kategori')->latest()->paginate(10);
        return view('barang.index', compact('barangs'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('barang.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'   => 'required|max:150',
            'stok'   => 'required|integer|min:0',
            'id_kat' => 'nullable|exists:kategori,id',
            'status' => 'required|in:tersedia,habis',
        ]);

        Barang::create($request->only('nama', 'stok', 'id_kat', 'status'));
        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang)
    {
        $kategoris = Kategori::all();
        return view('barang.edit', compact('barang', 'kategoris'));
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'nama'   => 'required|max:150',
            'stok'   => 'required|integer|min:0',
            'id_kat' => 'nullable|exists:kategori,id',
            'status' => 'required|in:tersedia,habis',
        ]);

        $barang->update($request->only('nama', 'stok', 'id_kat', 'status'));
        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus.');
    }
}
