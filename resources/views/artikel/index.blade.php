@extends('layouts.app')

@section('title', 'Artikel & Tips Anabul - NusaPaws')

@section('content')
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
    <div>
      <h2>Artikel & Edukasi Anabul</h2>
      <p>Tips perawatan, kesehatan, dan info menarik seputar hewan peliharaan Nusantara.</p>
    </div>
    <a href="{{ route('artikel.create') }}" class="btn btn-orange">+ Tulis Artikel</a>
  </div>

  @if(session('success'))
    <div style="background:#d4edda;color:#155724;padding:12px;border-radius:10px;margin-bottom:15px">
      {{ session('success') }}
    </div>
  @endif

  <div class="grid" id="listArtikel">
    @if(isset($artikels) && count($artikels) > 0)
      @foreach($artikels as $artikel)
        <div class="card">
          @if(isset($artikel->foto))
            <img src="{{ asset('storage/' . $artikel->foto) }}" alt="{{ $artikel->judul_artikel }}">
          @else
            <img src="https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?w=600" alt="Default Artikel">
          @endif
          
          <span class="tag">{{ $artikel->kategori->nama_kategori ?? 'Perawatan' }}</span>
          <h3>{{ $artikel->judul_artikel }}</h3>
          <p>{{ Str::limit($artikel->isi_artikel, 100) }}</p>
          
          <div style="margin-top:12px">
            <a href="{{ route('artikel.show', $artikel->id) }}" class="btn btn-outline" style="font-size:12px;padding:6px 12px;text-decoration:none;display:inline-block;width:100%;text-align:center;">Baca Selengkapnya →</a>
          </div>
        </div>
      @endforeach
    @else
      <!-- Contoh Statis (Default Placeholder) -->
      <div class="card">
        <img src="https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?w=600" alt="Kucing Busok">
        <span class="tag">Ras Nusantara</span>
        <h3>Mengenal Kucing Busok Asli Madura</h3>
        <p>Kucing Busok memiliki bulu abu-abu kebiruan yang eksotis dan merupakan salah satu ras kucing asli Indonesia yang dilindungi.</p>
        <button class="btn btn-outline" style="margin-top:10px;width:100%" onclick="alert('Fitur detail artikel siap dihubungkan ke database!')">Baca Artikel →</button>
      </div>

      <div class="card">
        <img src="https://images.unsplash.com/photo-1587300003388-59208cc962cb?w=600" alt="Anjing Kintamani">
        <span class="tag">Ras Nusantara</span>
        <h3>Karakter Unik Anjing Kintamani Bali</h3>
        <p>Cerdas, setia, dan pemberani. Simak panduan lengkap cara merawat bulu serta melatih Anjing Kintamani sejak kecil.</p>
        <button class="btn btn-outline" style="margin-top:10px;width:100%" onclick="alert('Fitur detail artikel siap dihubungkan ke database!')">Baca Artikel →</button>
      </div>

      <div class="card">
        <img src="https://images.unsplash.com/photo-1573865526739-10659fec78a5?w=600" alt="Tips Grooming">
        <span class="tag">Tips Grooming</span>
        <h3>Seberapa Sering Anabul Perlu Mandi?</h3>
        <p>Memandikan kucing atau anjing terlalu sering bisa membuat kulit kering. Ketahui jadwal grooming yang ideal sesuai jenis bulunya.</p>
        <button class="btn btn-outline" style="margin-top:10px;width:100%" onclick="alert('Fitur detail artikel siap dihubungkan ke database!')">Baca Artikel →</button>
      </div>
    @endif
  </div>
@endsection