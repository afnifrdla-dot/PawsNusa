<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hewan;

class HewanController extends Controller
{
    /**
     * Menampilkan daftar semua hewan (untuk API / Frontend Fetch)
     */
    public function index()
    {
        $hewans = Hewan::all();

        return response()->json([
            'success' => true,
            'data' => $hewans
        ]);
    }

    /**
     * Menyimpan data hewan baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'  => 'required|string|max:255',
            'jenis' => 'required|string|max:100',
            'ras'   => 'required|string|max:100',
        ]);

        $hewan = Hewan::create([
            'nama'  => $request->nama,
            'jenis' => $request->jenis,
            'ras'   => $request->ras,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Hewan berhasil ditambahkan!',
            'data'    => $hewan
        ]);
    }

    /**
     * Menghapus data hewan berdasarkan ID
     */
    public function destroy(mixed $id)
    {
        $hewan = Hewan::find($id);

        if (!$hewan) {
            return response()->json([
                'success' => false,
                'message' => 'Hewan tidak ditemukan'
            ], 404);
        }

        $hewan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Hewan berhasil dihapus!'
        ]);
    }
}