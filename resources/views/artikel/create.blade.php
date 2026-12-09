@extends('layouts.app')

@section('title', 'Tulis Artikel Baru - NusaPaws')

@section('content')
  <div class="form-box">
    <h2>Tambah Artikel Baru</h2>
    <p style="color: #6B5D4D; margin-bottom: 15px;">Bagikan tips dan informasi menarik seputar anabul.</p>

    @if ($errors->any())
      <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 8px; margin-bottom: 15px;">
        <ul>
          @foreach ($errors->all() as$error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('artikel.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <label for="judul_artikel">Judul Artikel</label>
      <input type="text" name="judul_artikel" id="judul_artikel" value="{{ old('judul_artikel') }}" required>

      <label for="id_kategori">Kategori</label>
      <select name="id_kategori" id="id_kategori" required>
        <option value="">-- Pilih Kategori --</option>
        <option value="1">Ras Nusantara</option>
        <option value="2">Tips Grooming</option>
        <option value="3">Kesehatan Anabul</option>
      </select>

      <label for="foto">Foto Cover Artikel</label>
      <input type="file" name="foto" id="foto" accept="image/*">

      <label for="isi_artikel">Isi Artikel</label>
      <textarea name="isi_artikel" id="isi_artikel" rows="6" required>{{ old('isi_artikel') }}</textarea>

      <div style="display: flex; gap: 10px; margin-top: 15px;">
        <button type="submit" class="btn btn-orange" style="flex: 1;">Publikasikan</button>
        <a href="{{ route('artikel.index') }}" class="btn btn-outline" style="text-align: center; text-decoration: none; padding-top: 11px; flex: 1;">Batal</a>
      </div>
    </form>
  </div>
@endsection