<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    // 1. Tampilkan semua kategori
    public function index()
    {
        $kategori = Kategori::all();
        return view('admin.kategori', compact('kategori'));
    }

    // 2. Simpan kategori baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|unique:tb_kategori,nama|max:100',
            'deskripsi' => 'nullable|max:500',
        ]);

        Kategori::create([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->back()->with('success', 'Kategori berhasil ditambahkan!');
    }

    // 3. Edit kategori (tampilkan form)
    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);
        $allKategori = Kategori::all();
        return view('admin.edit_kategori', compact('kategori', 'allKategori'));
    }

    // 4. Update kategori
    public function update(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);

        $request->validate([
            'nama' => 'required|unique:tb_kategori,nama,'.$id.'|max:100',
            'deskripsi' => 'nullable|max:500',
        ]);

        $kategori->update([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil diupdate!');
    }

    // 5. Hapus kategori
    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();
        return redirect()->back()->with('success', 'Kategori berhasil dihapus!');
    }

    // 6. API endpoint untuk dropdown (dipakai di form produk)
    public function getAll()
    {
        return response()->json(Kategori::all());
    }
}
