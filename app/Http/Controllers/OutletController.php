<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Outlet;

class OutletController extends Controller
{
    /**
     * Menampilkan daftar semua outlet (untuk API / Frontend Fetch)
     */
    public function index()
    {
        $outlets = Outlet::all();

        return response()->json([
            'success' => true,
            'data' => $outlets
        ]);
    }

    /**
     * Menyimpan outlet baru (untuk keperluan Admin)
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'   => 'required|string|max:255',
            'alamat' => 'required|string',
            'jam'    => 'required|string',
            'telp'   => 'required|string',
            'img'    => 'nullable|string'
        ]);

        $outlet = Outlet::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Outlet berhasil ditambahkan!',
            'data' => $outlet
        ]);
    }
}