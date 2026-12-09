@extends('layouts.app')

@section('title', 'Hewan Saya - NusaPaws')

@section('content')
  <h2>Hewan Saya - Tabel HEWAN</h2>
  
  <div class="form-box">
    <h3>Tambah Hewan</h3>
    <label>Nama Hewan</label><input id="namaHewan" placeholder="Mochi">
    <label>Jenis</label>
    <select id="jenisHewan">
      <option>Kucing</option>
      <option>Anjing</option>
    </select>
    <label>Ras</label><input id="rasHewan" placeholder="Busok / Kintamani">
    <button class="btn btn-orange" style="width:100%;margin-top:10px" onclick="tambahHewan()">+ Tambah Hewan</button>
  </div>

  <div class="grid" id="listHewan"></div>