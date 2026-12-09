<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// use App\Models\Artikel; // Uncomment jika Model Artikel sudah dibuat
// use App\Models\KategoriArtikel; // Uncomment jika Model Kategori sudah dibuat

class ArtikelController extends Controller
{
    /**
     * Menampilkan daftar artikel.
     */
    public function index()
    {
        // Contoh jika menggunakan database:
        // $artikels = Artikel::with(['kategori', 'admin'])->get();
        // return view('artikel.index', compact('artikels'));

        return view('artikel.index');
    }

    /**
     * Menampilkan form untuk membuat artikel baru.
     */
    public function create()
    {
        // $kategoris = KategoriArtikel::all();
        // return view('artikel.create', compact('kategoris'));

        return view('artikel.create');
    }

    /**
     * Menyimpan artikel baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul_artikel' => 'required|string|max:255',
            'isi_artikel'   => 'required',
            'id_kategori'   => 'required',
        ]);

        // Proses simpan ke database...
        // Artikel::create($request->all());

        return redirect()->route('artikel.index')->with('success', 'Artikel berhasil diterbitkan!');
    }

    /**
     * Menampilkan detail artikel berdasarkan ID.
     */
    public function show(int $id)
    {
        // $artikel = Artikel::with(['kategori', 'admin'])->findOrFail($id);
        // return view('artikel.show', compact('artikel'));

        return view('artikel.show', compact('id'));
    }

    /**
     * Menampilkan form edit artikel.
     */
    public function edit(int $id)
    {
        // $artikel = Artikel::findOrFail($id);
        // $kategoris = KategoriArtikel::all();
        // return view('artikel.edit', compact('artikel', 'kategoris'));

        return view('artikel.edit', compact('id'));
    }

    /**
     * Memperbarui data artikel di database.
     */
    public function update(Request $request, int $id)
    {
        $request->validate([
            'judul_artikel' => 'required|string|max:255',
            'isi_artikel'   => 'required',
            'id_kategori'   => 'required',
        ]);

        // Proses update ke database...
        // $artikel = Artikel::findOrFail($id);
        // $artikel->update($request->all());

        return redirect()->route('artikel.index')->with('success', 'Artikel berhasil diperbarui!');
    }

    /**
     * Menghapus artikel dari database.
     */
    public function destroy(int $id)
    {
        // $artikel = Artikel::findOrFail($id);
        // $artikel->delete();

        return redirect()->route('artikel.index')->with('success', 'Artikel berhasil dihapus!');
    }
}