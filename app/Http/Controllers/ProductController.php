<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\TransaksiPembelian;

class ProdukController extends Controller
{
    /**
     * Menampilkan daftar semua produk toko (untuk API / Frontend Fetch)
     */
    public function index()
    {
        $produks = Produk::all();

        return response()->json([
            'success' => true,
            'data'    => $produks
        ]);
    }

    /**
     * Menyimpan transaksi pembelian produk baru dari user
     */
    public function storeCheckout(Request $request)
    {
        $request->validate([
            'nama_ pembeli' => 'required|string|max:255',
            'items'         => 'required|array', // Daftar produk yang dibeli
            'total_harga'   => 'required|numeric',
        ]);

        $transaksi = TransaksiPembelian::create([
            'nama_pembeli' => $request->nama_pembeli,
            'items'        => json_encode($request->items), // Simpan item sebagai JSON
            'total_harga'  => $request->total_harga,
            'status'       => 'Selesai'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Checkout produk berhasil!',
            'data'    => $transaksi
        ]);
    }
}