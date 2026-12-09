@extends('layouts.app')

@section('title', 'Daftar - NusaPaws')

@section('content')
  <div class="form-box" style="max-width: 450px; margin-top: 40px;">
    <div style="text-align: center; margin-bottom: 20px;">
      <h2>🐾 Buat Akun NusaPaws</h2>
      <p style="color: #6B5D4D; font-size: 14px;">Daftar untuk mengelola anabul dan pesanan Anda.</p>
    </div>

    @if($errors->any())
      <div style="background: #f8d7da; color: #721c24; padding: 12px; border-radius: 10px; margin-bottom: 15px; font-size: 13px;">
        @foreach($errors->all() as $error)
          <div>{{ $error }}</div>
        @endforeach
      </div>
    @endif

    <form action="{{ route('register.store') }}" method="POST">
      @csrf

      <label for="name">Nama</label>
      <input type="text" name="name" id="name" value="{{ old('name') }}" required>

      <label for="email">Email</label>
      <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="nama@email.com" required>

      <label for="password">Password</label>
      <input type="password" name="password" id="password" required>

      <label for="password_confirmation">Konfirmasi Password</label>
      <input type="password" name="password_confirmation" id="password_confirmation" required>

      <button type="submit" class="btn btn-orange" style="width: 100%; padding: 12px; font-size: 15px;">Daftar</button>
    </form>

    <div style="text-align: center; margin-top: 20px; font-size: 13px; color: #6B5D4D;">
      Sudah punya akun? <a href="{{ route('login') }}" style="color: #E67E22; font-weight: 700; text-decoration: none;">Masuk</a>
    </div>
  </div>
@endsection
