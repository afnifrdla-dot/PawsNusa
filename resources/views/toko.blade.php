@extends('layouts.app')

@section('title', 'Toko Kebutuhan Hewan - NusaPaws')

@section('content')
  <h2>Toko Kebutuhan Hewan - Tabel PRODUK</h2>
  <p>Belanja online: Pakan, vitamin, shampoo, mainan, pasir. Bisa filter & tambah keranjang.</p>
  
  <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:10px">
    <button class="btn btn-orange" onclick="filterProduk('Semua')">Semua</button>
    <button class="btn btn-outline" onclick="filterProduk('Pakan')">Pakan</button>
    <button class="btn btn-outline" onclick="filterProduk('Vitamin')">Vitamin</button>
    <button class="btn btn-outline" onclick="filterProduk('Perawatan')">Perawatan</button>
    <button class="btn btn-outline" onclick="filterProduk('Mainan')">Mainan</button>
    <input id="cariProduk" placeholder="Cari produk... misal: Whiskas" style="max-width:280px;margin:0" oninput="filterProduk(currentFilter)">
  </div>
  
  <div class="grid" id="listProduk"></div>

  <div class="form-box" style="max-width:700px;margin-top:25px">
    <h3>🛒 Keranjang Belanja - DETAIL_PESANAN</h3>
    <div id="cartList"><p>Keranjang masih kosong.</p></div>
    <div style="display:flex;justify-content:space-between;margin-top:12px"><span>Subtotal</span><b id="cartSubtotal">Rp 0</b></div>
    <div style="display:flex;justify-content:space-between"><span>Ongkir (Flat)</span><b>Rp 12.000</b></div>
    <div style="display:flex;justify-content:space-between;font-size:18px;margin-top:6px"><span>Total</span><b id="cartTotal" style="color:#E67E22">Rp 0</b></div>
    
    <label style="margin-top:12px">Nama Penerima</label><input id="namaPenerima" placeholder="Nama lengkap">
    <label>Alamat Pengiriman</label><textarea id="alamatPenerima" placeholder="Jl. ... Semarang"></textarea>
    
    <label>💳 Metode Pembayaran</label>
    <div class="pay-opt">
      <label><input type="radio" name="payToko" value="QRIS" checked><span>📷 QRIS</span></label>
      <label><input type="radio" name="payToko" value="GoPay"><span>💚 GoPay</span></label>
      <label><input type="radio" name="payToko" value="OVO"><span>💜 OVO</span></label>
      <label><input type="radio" name="payToko" value="DANA"><span>💙 DANA</span></label>
      <label><input type="radio" name="payToko" value="COD"><span>💵 COD</span></label>
    </div>
    <button class="btn btn-green" style="width:100%" onclick="openPayToko()">Checkout & Bayar Sekarang →</button>
  </div>
@endsection