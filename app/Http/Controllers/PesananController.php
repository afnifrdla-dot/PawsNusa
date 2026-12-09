<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PesananController extends Controller
{
    use HasFactory;

    protected $table = 'pesanans';

    protected $fillable = [
        'id_user',
        'tanggal_pesanan',
        'alamat_pengiriman',
        'biaya_pengiriman',
        'total_jumlah',
        'status_pesanan',
    ];
}