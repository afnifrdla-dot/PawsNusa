<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'NusaPaws - Informasi dan Layanan Grooming')</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',Arial,sans-serif}
body{background:#FFF6E5;color:#3B2314}
header{display:flex;justify-content:space-between;align-items:center;padding:14px 35px;background:#FFFBF0;position:sticky;top:0;z-index:20;box-shadow:0 2px 10px rgba(0,0,0,.06)}
.logo{font-size:23px;font-weight:800;cursor:pointer}
nav{display:flex;gap:18px;font-weight:600;font-size:14px}
nav a{cursor:pointer;text-decoration:none;color:#3B2314}
nav a.active{color:#E67E22}
.btn{padding:10px 18px;border-radius:9px;border:none;cursor:pointer;font-weight:700}
.btn-orange{background:#E67E22;color:#fff}.btn-outline{background:#fff;border:1px solid #3B2314}.btn-green{background:#27ae60;color:#fff}.btn-red{background:#e74c3c;color:#fff}.btn-dark{background:#3B2314;color:#fff}
.page{padding:22px 35px;max-width:1150px;margin:auto}
.hero{display:flex;gap:25px;align-items:center;background:#FFEFD6;padding:22px;border-radius:20px}
.hero h1{font-size:40px;line-height:1.1;margin:10px 0}.hero p{color:#6B5D4D;line-height:1.6;margin-bottom:14px}
.badge{background:#FFE8C7;padding:6px 12px;border-radius:20px;font-weight:700;font-size:13px}
.hero img{width:420px;height:270px;object-fit:cover;border-radius:16px}
.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-top:16px}
.card{background:#fff;padding:14px;border-radius:16px;box-shadow:0 4px 12px rgba(0,0,0,.05);position:relative}
.card img{width:100%;height:150px;object-fit:cover;border-radius:12px}
.card h3{margin:9px 0 5px}.card p{font-size:14px;color:#6B5D4D;line-height:1.5}
.tag{background:#FFE8C7;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:700}
input,select,textarea{width:100%;padding:11px;border:1px solid #ddd;border-radius:10px;margin:6px 0 11px}
label{font-weight:600;font-size:14px}
.form-box{background:#fff;padding:20px;border-radius:16px;max-width:620px;margin:14px auto}
table{width:100%;border-collapse:collapse;background:#fff;border-radius:12px;overflow:hidden;margin-top:10px}
th,td{padding:10px;border-bottom:1px solid #eee;text-align:left;font-size:13px}th{background:#3B2314;color:#fff}
.pay-opt{display:flex;gap:10px;flex-wrap:wrap;margin:8px 0}
.pay-opt label{flex:1;min-width:110px;background:#FFF6E5;border:2px solid #eee;padding:10px;border-radius:12px;cursor:pointer;text-align:center;font-size:13px}
.pay-opt input{display:none}.pay-opt input:checked + span{font-weight:800;color:#E67E22}
.pay-opt label:has(input:checked){border-color:#E67E22;background:#FFF0D6}
.modal{display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:99;align-items:center;justify-content:center;padding:15px}
.modal.show{display:flex}
.modal-box{background:#fff;width:100%;max-width:420px;border-radius:18px;padding:22px;text-align:center;max-height:90vh;overflow:auto}
.qr{width:180px;height:180px;background:#f0f0f0;border:2px dashed #999;display:flex;align-items:center;justify-content:center;margin:12px auto;border-radius:12px;font-size:50px}
.cart-badge{background:#e74c3c;color:#fff;border-radius:50%;padding:1px 7px;font-size:12px}
.kpi{display:flex;gap:12px;margin:12px 0}.kpi div{background:#fff;flex:1;padding:16px;border-radius:14px;text-align:center}.kpi b{font-size:24px;color:#E67E22;display:block}
.qty{display:flex;align-items:center;gap:8px;margin-top:8px}.qty button{width:28px;height:28px;border-radius:50%;border:1px solid #ddd;background:#fff;cursor:pointer;font-weight:800}
.stok{position:absolute;top:20px;left:20px;background:#27ae60;color:#fff;padding:3px 9px;border-radius:20px;font-size:11px;font-weight:700}
@media(max-width:768px){header,.page{padding:14px}nav{display:none}.hero{flex-direction:column}.hero img{width:100%}.grid{grid-template-columns:1fr}}
</style>
@yield('styles')
</head>
<body>

<header>
  <div class="logo" onclick="window.location.href='/'">🐾 NusaPaws.id</div>
  <nav>
    <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Beranda</a>
    <a href="/layanan" class="{{ request()->is('layanan') ? 'active' : '' }}">Grooming</a>
    <a href="/outlet" class="{{ request()->is('outlet') ? 'active' : '' }}">Outlet</a>
    <a href="/booking" class="{{ request()->is('booking') ? 'active' : '' }}">Booking</a>
    <a href="/toko" class="{{ request()->is('toko') ? 'active' : '' }}">Toko 🛒</a>
    <a href="/hewan" class="{{ request()->is('hewan') ? 'active' : '' }}">Hewan Saya</a>
    <a href="/pesanan" class="{{ request()->is('pesanan') ? 'active' : '' }}">Pesanan Saya</a>
    @if(auth()->check() && auth()->user()->role === 'admin')
      <a href="{{ route('admin.index') }}" class="{{ request()->is('admin') ? 'active' : '' }}">Admin</a>
    @endif
    @guest
      <a href="{{ route('login') }}">Login</a>
    @else
      <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
        @csrf
        <button class="btn btn-dark" type="submit">Logout</button>
      </form>
    @endguest
  </nav>
  <button class="btn btn-dark" onclick="window.location.href='/toko'">🛒 Keranjang <span class="cart-badge" id="cartCount">0</span></button>
</header>

@if(session('error') || session('success'))
  <div style="max-width: 1150px; margin: 12px auto; padding: 12px 18px; border-radius: 10px; background: {{ session('error') ? '#f8d7da' : '#d4edda' }}; color: {{ session('error') ? '#721c24' : '#155724' }};">
    {{ session('error') ?? session('success') }}
  </div>
@endif

<!-- Konten Halaman Dinamis -->
<div class="page">
    @yield('content')
</div>

<!-- MODAL BAYAR -->
<div id="modalPay" class="modal"><div class="modal-box">
  <h2 id="modalTitle">Pembayaran</h2><p id="modalDesc"></p>
  <div id="modalQR" class="qr">📷</div>
  <p id="modalInfo" style="font-size:14px;line-height:1.6"></p>
  <p>Nominal: <b id="modalNominal" style="font-size:20px;color:#E67E22"></b></p>
  <p id="countdown" style="font-size:13px;color:#888">Sisa waktu bayar: 15:00</p>
  <button class="btn btn-green" style="width:100%" onclick="konfirmasiBayar()">✅ Saya Sudah Bayar</button>
  <button class="btn btn-outline" style="width:100%;margin-top:8px" onclick="closeModal()">Batal</button>
</div></div>

<!-- MODAL STRUK -->
<div id="modalStruk" class="modal"><div class="modal-box" style="text-align:left">
  <h2 style="text-align:center">✅ Pembayaran Berhasil!</h2>
  <div id="strukIsi" style="background:#FFF6E5;padding:14px;border-radius:12px;margin:12px 0;font-size:14px;line-height:1.8"></div>
  <button class="btn btn-orange" style="width:100%" onclick="closeModal();window.location.href='/pesanan'">Lihat Pesanan Saya</button>
  <button class="btn btn-outline" style="width:100%;margin-top:8px" onclick="closeModal()">Tutup</button>
</div></div>

<footer style="text-align:center;padding:18px;background:#FFF0D6;margin-top:20px">© 2026 NusaPaws.id • Booking + Toko + Bayar Online</footer>

<a href="/catatan-harian" class="{{ request()->is('catatan-harian*') ? 'active' : '' }}">Catatan Harian</a>

@yield('scripts')
<script>
(() => {
  const modal = document.getElementById('modalPay');
  const countdown = document.getElementById('countdown');
  if (!modal || !countdown) return;

  let interval;
  const updateTimer = () => {
    clearInterval(interval);
    if (!modal.classList.contains('show')) return;

    let remaining = 15 * 60;
    const render = () => {
      const minutes = Math.floor(remaining / 60).toString().padStart(2, '0');
      const seconds = (remaining % 60).toString().padStart(2, '0');
      countdown.textContent = `Sisa waktu bayar: ${minutes}:${seconds}`;
      if (remaining === 0) {
        clearInterval(interval);
        return;
      }
      remaining -= 1;
    };

    render();
    interval = setInterval(render, 1000);
  };

  new MutationObserver(updateTimer).observe(modal, { attributes: true, attributeFilter: ['class'] });
  updateTimer();
})();
</script>
</body>
</html>