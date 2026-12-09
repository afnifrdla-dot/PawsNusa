<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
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