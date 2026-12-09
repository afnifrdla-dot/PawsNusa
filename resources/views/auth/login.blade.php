@extends('layouts.app')

@section('title', 'Masuk - NusaPaws')

@section('content')
  <div class="form-box" style="max-width: 450px; margin-top: 40px;">
    <div style="text-align: center; margin-bottom: 20px;">
      <h2>🐾 Masuk ke NusaPaws</h2>
      <p style="color: #6B5D4D; font-size: 14px;">Kelola anabul, booking grooming, dan belanjaan Anda.</p>
    </div>

    @if($errors->any())
      <div style="background: #f8d7da; color: #721c24; padding: 12px; border-radius: 10px; margin-bottom: 15px; font-size: 13px;">
        @foreach($errors->all() as $error)
          <div>{{ $error }}</div>
        @endforeach
      </div>
    @endif

    @if(session('success'))
      <div style="background: #d4edda; color: #155724; padding: 12px; border-radius: 10px; margin-bottom: 15px; font-size: 13px;">
        {{ session('success') }}
      </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
      @csrf

      <label for="email">Email</label>
      <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="nama@email.com" required>

      <label for="password">Password</label>
      <input type="password" name="password" id="password" placeholder="••••••••" required>

      <div style="margin: 10px 0 20px; display: flex; justify-content: space-between; align-items: center; font-size: 13px;">
        <label style="font-weight: normal; display: flex; align-items: center; gap: 6px; cursor: pointer;">
          <input type="checkbox" name="remember" style="width: auto; margin: 0;"> Ingat Saya
        </label>
      </div>

      <button type="submit" class="btn btn-orange" style="width: 100%; padding: 12px; font-size: 15px;">Masuk Sekarang</button>
    </form>

    <div style="text-align: center; margin-top: 20px; font-size: 13px; color: #6B5D4D;">
      Belum punya akun? <a href="{{ route('register') }}" style="color: #E67E22; font-weight: 700; text-decoration: none;">Daftar di sini</a>
    </div>
    <div style="text-align: center; margin-top: 20px;">
    <p style="color: #666; margin-bottom: 10px;">Atau masuk dengan</p>
    <a href="{{ route('auth.google') }}" class="btn" style="background: #fff; color: #444; border: 1px solid #ccc; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 500; width: 100%; box-sizing: border-box;">
        <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google logo" style="width: 20px; height: 20px;">
        Masuk dengan Akun Google
    </a>
    </div>
  </div>
@endsection