<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    // Tampilkan daftar kategori
    public function index()
    {
        $kategoriList = Kategori::all();
        return view('admin.kategori', compact('kategoriList'));
    }

    // Tampilkan form tambah
    public function create()
    {
        $kategoriList = Kategori::all(); 
        return view('admin.kategori_tambah', compact('kategoriList'));
    }

    //Simpan kategori baru
    public function store(Request $request)
    {
        $request->validate([
        'nama' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'jenis' => 'required|in:private,biasa',
    ]);

    Kategori::create([
        'nama' => $request->nama,
        'deskripsi' => $request->deskripsi,
        'jenis' => $request->jenis,
    ]);
    
        // Redirect dengan pesan sukses
        return redirect()->route('admin.kategori')->with('success', 'Kategori berhasil ditambahkan!');
    }

    // Tampilkan form edit
    public function edit($kategori_edit)
    {
        $kategori = Kategori::findOrFail($kategori_edit);
        return view('admin.kategori_edit', compact('kategori'));
    }
    
    

    // // Update kategori
    public function update(Request $request, $kategori_update)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'jenis' => 'required|in:private,biasa',
        ]);

        $kategori = Kategori::findOrFail($kategori_update);
        $kategori->nama = $request->nama;
        $kategori->deskripsi = $request->deskripsi;
        $kategori->jenis = $request->jenis;
        $kategori->save();

        return redirect()->route('admin.kategori')->with('success', 'Kategori berhasil diperbarui.');
    }


    // Hapus kategori
    public function destroy(Kategori $kategori)
    {
        $kategori->delete();
        return redirect()->route('admin.kategori')->with('success', 'Kategori berhasil dihapus.');
    }
}
