@extends('layouts.app')

@section('title', 'Edit Artikel - NusaPaws')

@section('content')
  <div class="form-box">
    <h2>Edit Artikel</h2>
    <p style="color: #6B5D4D; margin-bottom: 15px;">Perbarui informasi atau konten artikel anabul.</p>

    @if ($errors->any())
      <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 8px; margin-bottom: 15px;">
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="#" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <label for="judul_artikel">Judul Artikel</label>
      <input type="text" name="judul_artikel" id="judul_artikel" value="Mengenal Karakter & Perawatan Anabul" required>

      <label for="id_kategori">Kategori</label>
      <select name="id_kategori" id="id_kategori" required>
        <option value="1" selected>Ras Nusantara</option>
        <option value="2">Tips Grooming</option>
        <option value="3">Kesehatan Anabul</option>
      </select>

      <label for="foto">Ganti Foto (Opsional)</label>
      <input type="file" name="foto" id="foto" accept="image/*">

      <label for="isi_artikel">Isi Artikel</label>
      <textarea name="isi_artikel" id="isi_artikel" rows="6" required>Kucing dan anjing memiliki karakteristik unik masing-masing, terutama ras-ras lokal Nusantara...</textarea>

      <div style="display: flex; gap: 10px; margin-top: 15px;">
        <button type="submit" class="btn btn-orange" style="flex: 1;">Simpan Perubahan</button>
        <a href="{{ route('artikel.index') }}" class="btn btn-outline" style="text-align: center; text-decoration: none; padding-top: 11px; flex: 1;">Batal</a>
      </div>
    </form>
  </div>
@endsection