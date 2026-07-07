<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    // 1. Menampilkan halaman daftar barang
    public function index()
    {
        $barangs = Barang::latest()->get(); // Mengambil semua data barang terbaru
        return view('barang.index', compact('barangs'));
    }

    // 2. Menampilkan halaman form tambah barang
    public function create()
    {
        return view('barang.create');
    }

    // 3. Memproses data dari form tambah ke database
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'kategori' => 'required',
            'stok' => 'required|numeric'
        ]);

        Barang::create($request->all()); // Simpan ke database
        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    // Halaman show dilewati karena tidak dipakai di modul ini

    // 4. Menampilkan form edit dengan data yang sudah ada
    public function edit(Barang $barang)
    {
        return view('barang.edit', compact('barang'));
    }

    // 5. Memproses update data ke database
    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'nama' => 'required',
            'kategori' => 'required',
            'stok' => 'required|numeric'
        ]);

        $barang->update($request->all()); // Update data di database
        return redirect()->route('barang.index')->with('success', 'Data barang diupdate!');
    }

    // 6. Menghapus data dari database
    public function destroy(Barang $barang)
    {
        $barang->delete(); // Hapus dari database
        return redirect()->route('barang.index')->with('success', 'Barang dihapus!');
    }
}