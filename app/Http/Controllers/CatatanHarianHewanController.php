<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// use App\Models\CatatanHarianHewan; // Aktifkan jika Model sudah dibuat

class CatatanHarianHewanController extends Controller
{
    /**
     * Menampilkan daftar catatan harian anabul.
     */
    public function index()
    {
        // Contoh pengambilan data dari database:
        // $catatans = CatatanHarianHewan::all();
        // return view('catatan.index', compact('catatans'));

        return view('catatan.index');
    }

    /**
     * Menyimpan catatan harian baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul'   => 'required|string|max:255',
            'isi'     => 'required|string',
            'tanggal' => 'required|date',
        ]);

        // Proses simpan data ke database...
        // CatatanHarianHewan::create($request->all());

        return redirect()->back()->with('success', 'Catatan harian berhasil ditambahkan!');
    }

    /**
     * Menghapus catatan harian berdasarkan ID.
     */
    public function destroy($id)
    {
        // $catatan = CatatanHarianHewan::findOrFail($id);
        // $catatan->delete();

        return redirect()->back()->with('success', 'Catatan harian berhasil dihapus!');
    }
}