<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $homeLayanan = DB::table('layanan')->take(3)->get();
        $homeProduk  = DB::table('produk')->take(3)->get();

        return view('welcome', compact('homeLayanan', 'homeProduk'));
    }

    public function initData()
    {
        $outlets  = DB::table('outlet')->get();
        $layanans = DB::table('layanan')->get();
        $hewans   = DB::table('hewan')->get();
        $produks  = DB::table('produk')->get();
        $bookings = DB::table('transaksi_perawatan')->orderBy('id', 'desc')->get();
        $pesanans = DB::table('transaksi_pembelian')->orderBy('id', 'desc')->get();

        return response()->json(compact('outlets', 'layanans', 'hewans', 'produks', 'bookings', 'pesanans'));
    }
}