<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransaksiPerawatan;

class BookingController extends Controller
{
    /**
     * Menampilkan daftar semua booking perawatan (grooming)
     */
    public function index()
    {
        $bookings = TransaksiPerawatan::orderBy('id', 'desc')->get();

        return response()->json([
            'success' => true,
            'data'    => $bookings
        ]);
    }

    /**
     * Menyimpan data booking baru dari user/frontend
     */
    public function store(Request $request)
    {
        $request->validate([
            'outlet_id'  => 'required',
            'layanan_id' => 'required',
            'nama_hewan' => 'required|string|max:255',
            'tanggal'    => 'required|date',
            'catatan'    => 'nullable|string'
        ]);

        $booking = TransaksiPerawatan::create([
            'outlet_id'  => $request->outlet_id,
            'layanan_id' => $request->layanan_id,
            'nama_hewan' => $request->nama_hewan,
            'tanggal'    => $request->tanggal,
            'catatan'    => $request->catatan,
            'status'     => 'Pending' // Status awal pemesanan
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Booking grooming berhasil dibuat!',
            'data'    => $booking
        ]);
    }
}