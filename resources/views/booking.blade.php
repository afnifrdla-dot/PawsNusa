@extends('layouts.app')

@section('title', 'Booking Grooming - NusaPaws')

@section('content')
  <h2>Booking Grooming + Bayar Online</h2>
  <p>Alur baru: Pilih Hewan - Outlet - Layanan - Pilih Metode Bayar - Bayar - Booking Terkonfirmasi Otomatis.</p>
  
  <div class="form-box">
    <label>Pilih Hewan</label><select id="bookHewan"></select>
    <label>Pilih Outlet</label><select id="bookOutlet" onchange="updateLayanan()"></select>
    <label>Pilih Layanan</label><select id="bookLayanan"></select>
    <label>Tanggal</label><input type="date" id="bookTanggal">
    <label>Jam</label><input type="time" id="bookJam" value="10:00">
    <label>Catatan / Rincian Perawatan</label><textarea id="bookCatatan" placeholder="Minta potong kuku, dll"></textarea>

    <label>💳 Metode Pembayaran Online</label>
    <div class="pay-opt">
      <label><input type="radio" name="payBooking" value="QRIS" checked><span>📷 QRIS</span></label>
      <label><input type="radio" name="payBooking" value="GoPay"><span>💚 GoPay</span></label>
      <label><input type="radio" name="payBooking" value="OVO"><span>💜 OVO</span></label>
      <label><input type="radio" name="payBooking" value="DANA"><span>💙 DANA</span></label>
      <label><input type="radio" name="payBooking" value="Transfer Bank"><span>🏦 Transfer</span></label>
      <label><input type="radio" name="payBooking" value="COD di Outlet"><span>💵 Bayar di Outlet</span></label>
    </div>

    <div style="background:#FFF3CD;padding:12px;border-radius:10px;margin-top:10px">Total yang dibayar: <b id="estimasiBiaya">Rp 0</b> <br><small>Biaya admin Rp 2.000 sudah termasuk</small></div>
    <button class="btn btn-orange" style="width:100%;margin-top:10px" onclick="openPayBooking()">Lanjut ke Pembayaran →</button>
  </div>

  <h3 style="margin-top:25px">Riwayat Booking & Transaksi Perawatan</h3>
  <table>
    <thead>
      <tr>
        <th>Kode</th>
        <th>Hewan</th>
        <th>Layanan</th>
        <th>Tanggal</th>
        <th>Metode</th>
        <th>Total</th>
        <th>Status Bayar</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody id="tabelBooking"></tbody>
  </table>