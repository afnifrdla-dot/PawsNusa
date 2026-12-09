@extends('layouts.app')

@section('title', 'Detail Artikel - NusaPaws')

@section('content')
  <div class="form-box" style="max-width: 800px;">
    <a href="{{ route('artikel.index') }}" style="color: #E67E22; text-decoration: none; font-weight: 700; display: inline-block; margin-bottom: 15px;">← Kembali ke Daftar Artikel</a>
    
    <span class="tag">Ras Nusantara</span>
    <h1 style="margin: 10px 0 15px; font-size: 30px;">Mengenal Karakter & Perawatan Anabul</h1>
    <p style="color: #888; font-size: 13px; margin-bottom: 20px;">Diterbitkan pada {{ date('d M Y') }} • Oleh Admin NusaPaws</p>

    <img src="https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?w=800" alt="Detail Artikel" style="width: 100%; height: 350px; object-fit: cover; border-radius: 12px; margin-bottom: 20px;">

    <div style="line-height: 1.7; color: #3B2314; font-size: 15px;">
      <p style="margin-bottom: 15px;">
        Kucing dan anjing memiliki karakteristik unik masing-masing, terutama ras-ras lokal Nusantara yang sudah beradaptasi dengan iklim tropis Indonesia. Perawatan yang tepat akan memastikan anabul tetap sehat, lincah, dan memiliki bulu yang berkilau.
      </p>
      <p style="margin-bottom: 15px;">
        Pastikan untuk selalu memperhatikan asupan nutrisi harian, jadwal vaksinasi, serta kebersihan lingkungan tempat tinggal mereka agar terhindar dari berbagai penyakit kulit maupun gangguan pencernaan.
      </p>
    </div>

    <div style="margin-top: 30px; display: flex; gap: 10px;">
      <a href="#" class="btn btn-outline" onclick="alert('Fitur edit artikel akan segera aktif!')">Edit Artikel</a>
    </div>
  </div>
@endsection