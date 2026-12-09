<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Outlet;
use App\Models\Layanan;
use App\Models\Hewan;
use App\Models\Produk;
use App\Models\TransaksiPerawatan;
use App\Models\TransaksiPembelian;

class AdminController extends Controller
{
    /**
     * Menampilkan halaman utama Dashboard Admin (Blade View)
     */
    public function index()
    {
        // Mengambil ringkasan statistik untuk ditampilkan di dashboard
        $totalOutlet  = Outlet::count();
        $totalLayanan = Layanan::count();
        $totalHewan   = Hewan::count();
        $totalProduk  = Produk::count();
        $totalBooking = TransaksiPerawatan::count();
        $totalOrder   = TransaksiPembelian::count();

        return view('admin.dashboard', compact(
            'totalOutlet', 
            'totalLayanan', 
            'totalHewan', 
            'totalProduk', 
            'totalBooking', 
            'totalOrder'
        ));
    }

    /**
     * Endpoint API untuk mengambil statistik ringkas (jika menggunakan SPA/Dashboard AJAX)
     */
    public function getStats()
    {
        return response()->json([
            'success' => true,
            'data' => [
                'outlets'  => Outlet::count(),
                'layanans' => Layanan::count(),
                'hewans'   => Hewan::count(),
                'produks'  => Produk::count(),
                'bookings' => TransaksiPerawatan::count(),
                'orders'   => TransaksiPembelian::count(),
            ]
        ]);
    }
}