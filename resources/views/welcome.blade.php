<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>NusaPaws - Booking + Toko + Bayar Online</title>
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
.page{display:none;padding:22px 35px;max-width:1150px;margin:auto}.page.active{display:block}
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
</head>
<body>

<header>
  <div class="logo" onclick="showPage('home')">🐾 NusaPaws.id</div>
  <nav>
    <a onclick="showPage('home')" id="nav-home" class="active">Beranda</a>
    <a onclick="showPage('layanan')" id="nav-layanan">Grooming</a>
    <a onclick="showPage('outlet')" id="nav-outlet">Outlet</a>
    <a onclick="showPage('booking')" id="nav-booking">Booking</a>
    <a onclick="showPage('toko')" id="nav-toko">Toko 🛒</a>
    <a onclick="showPage('hewan')" id="nav-hewan">Hewan Saya</a>
    <a onclick="showPage('pesanan')" id="nav-pesanan">Pesanan Saya</a>
    @if(auth()->check() && auth()->user()->role === 'admin')
      <a onclick="showPage('admin')" id="nav-admin">Admin</a>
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
  <button class="btn btn-dark" onclick="showPage('toko')">🛒 Keranjang <span class="cart-badge" id="cartCount">0</span></button>
</header>

@if(session('error') || session('success'))
  <div style="max-width: 1150px; margin: 12px auto; padding: 12px 18px; border-radius: 10px; background: {{ session('error') ? '#f8d7da' : '#d4edda' }}; color: {{ session('error') ? '#721c24' : '#155724' }};">
    {{ session('error') ?? session('success') }}
  </div>
@endif

<!-- HOME -->
<div id="home" class="page active">
  <div class="hero">
    <div><span class="badge">🐾 Booking Grooming + Toko + Bayar Online</span>
    <h1>Lindungi & Kenali<br>Anabul Nusantara</h1>
    <p>Booking grooming langsung bayar online via QRIS / E-Wallet / Transfer. Belanja pakan, vitamin, dan mainan juga bisa kirim ke rumah.</p>
    <button class="btn btn-orange" onclick="showPage('booking')">Booking Grooming →</button>
    <button class="btn btn-outline" onclick="showPage('toko')">Belanja Kebutuhan 🛒</button>
    </div>
    <img src="https://i.ibb.co.com/TxSK4QGN/IMG-cfa13472-c2c6-4fa2-bc35-85372891f22e.jpg" alt="anjing lucu">
  </div>
  <h2 style="margin-top:22px">Layanan Grooming Populer</h2>
  <div class="grid" id="homeLayanan"></div>
  <h2 style="margin-top:22px">Produk Terlaris</h2>
  <div class="grid" id="homeProduk"></div>
</div>

<!-- LAYANAN -->
<div id="layanan" class="page"><h2>Layanan Grooming</h2><p>Pilih layanan, langsung booking + bayar online.</p><div class="grid" id="listLayanan"></div></div>

<!-- OUTLET -->
<div id="outlet" class="page"><h2>Outlet Kami</h2><div class="grid" id="listOutlet"></div></div>

<!-- HEWAN -->
<div id="hewan" class="page">
  <h2>Hewan Saya - Tabel HEWAN</h2>
  <div class="form-box"><h3>Tambah Hewan</h3><label>Nama Hewan</label><input id="namaHewan" placeholder="Mochi"><label>Jenis</label><select id="jenisHewan"><option>Kucing</option><option>Anjing</option></select><label>Ras</label><input id="rasHewan" placeholder="Busok / Kintamani"><button class="btn btn-orange" style="width:100%" onclick="tambahHewan()">+ Tambah Hewan</button></div>
  <div class="grid" id="listHewan"></div>
</div>

<!-- BOOKING + BAYAR ONLINE -->
<div id="booking" class="page">
  <h2>Booking Grooming + Bayar Online</h2>
  <p>Alur baru: Pilih Hewan - Outlet - Layanan - Pilih Metode Bayar - Bayar - Booking Terkonfirmasi Otomatis.</p>
  <div class="form-box">
    <label>Pilih Hewan</label><select id="bookHewan"></select>
    <label>Pilih Outlet</label><select id="bookOutlet" onchange="updateLayanan()"></select>
    <label>Pilih Layanan</label><select id="bookLayanan"></select>
    <label>Tanggal</label><input type="date" id="bookTanggal">
    <label>Jam</label><input type="time" id="bookJam" value="10:00">
    <label>Catatan / Rincian Perawatan</label><textarea id="bookCatatan" placeholder="Minta potong kuku, dll"></textarea>
    <label>💳 Metode Pembayaran Online - TRANSAKSI_PERAWATAN.metode_bayar</label>
    <div class="pay-opt">
      <label><input type="radio" name="payBooking" value="QRIS" checked><span>📷 QRIS</span></label>
      <label><input type="radio" name="payBooking" value="GoPay"><span>💚 GoPay</span></label>
      <label><input type="radio" name="payBooking" value="OVO"><span>💜 OVO</span></label>
      <label><input type="radio" name="payBooking" value="DANA"><span>💙 DANA</span></label>
      <label><input type="radio" name="payBooking" value="Transfer Bank"><span>🏦 Transfer</span></label>
      <label><input type="radio" name="payBooking" value="COD di Outlet"><span>💵 Bayar di Outlet</span></label>
    </div>
    <div style="background:#FFF3CD;padding:12px;border-radius:10px">Total yang dibayar: <b id="estimasiBiaya">Rp 0</b> <br><small>Biaya admin Rp 2.000 sudah termasuk</small></div>
    <button class="btn btn-orange" style="width:100%;margin-top:10px" onclick="openPayBooking()">Lanjut ke Pembayaran →</button>
  </div>
  <h3>Riwayat Booking & Transaksi Perawatan</h3>
  <table><thead><tr><th>Kode</th><th>Hewan</th><th>Layanan</th><th>Tanggal</th><th>Metode</th><th>Total</th><th>Status Bayar</th><th>Status</th></tr></thead><tbody id="tabelBooking"></tbody></table>
</div>

<!-- TOKO -->
<div id="toko" class="page">
  <h2>Toko Kebutuhan Hewan - Tabel PRODUK</h2>
  <p>Belanja online: Pakan, vitamin, shampoo, mainan, pasir. Bisa filter & tambah keranjang.</p>
  <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:10px">
<button class="btn btn-orange" onclick="filterProduk('Semua')">✨ Semua</button>
<button class="btn btn-outline" onclick="filterProduk('Pakan')">🍖 Pakan</button>
<button class="btn btn-outline" onclick="filterProduk('Vitamin')">💊 Vitamin</button>
<button class="btn btn-outline" onclick="filterProduk('Perawatan')">🧴 Perawatan</button>
<button class="btn btn-outline" onclick="filterProduk('Mainan')">🧸 Mainan</button>
    <input id="cariProduk" placeholder="Cari produk... misal: Whiskas" style="max-width:280px;margin:0" oninput="filterProduk(currentFilter)">
  </div>
  <div class="grid" id="listProduk"></div>
  <div class="form-box" style="max-width:700px">
    <h3>🛒 Keranjang Belanja - DETAIL_PESANAN</h3>
    <div id="cartList"><p>Keranjang masih kosong.</p></div>
    <div style="display:flex;justify-content:space-between;margin-top:12px"><span>Subtotal</span><b id="cartSubtotal">Rp 0</b></div>
    <div style="display:flex;justify-content:space-between"><span>Ongkir (Flat)</span><b>Rp 12.000</b></div>
    <div style="display:flex;justify-content:space-between;font-size:18px;margin-top:6px"><span>Total</span><b id="cartTotal" style="color:#E67E22">Rp 0</b></div>
    <label style="margin-top:12px">Nama Penerima</label><input id="namaPenerima" placeholder="Nama lengkap">
    <label>Alamat Pengiriman</label><textarea id="alamatPenerima" placeholder="Jl. ... Semarang"></textarea>
    <label>💳 Metode Pembayaran - TRANSAKSI_PEMBELIAN</label>
    <div class="pay-opt">
      <label><input type="radio" name="payToko" value="QRIS" checked><span>📷 QRIS</span></label>
      <label><input type="radio" name="payToko" value="GoPay"><span>💚 GoPay</span></label>
      <label><input type="radio" name="payToko" value="OVO"><span>💜 OVO</span></label>
      <label><input type="radio" name="payToko" value="DANA"><span>💙 DANA</span></label>
      <label><input type="radio" name="payToko" value="COD"><span>💵 COD</span></label>
    </div>
    <button class="btn btn-green" style="width:100%" onclick="openPayToko()">Checkout & Bayar Sekarang →</button>
  </div>
</div>

<!-- PESANAN -->
<div id="pesanan" class="page">
  <h2>Pesanan Saya - PESANAN + TRANSAKSI_PEMBELIAN</h2>
  <table><thead><tr><th>ID Pesanan</th><th>Isi Pesanan</th><th>Alamat</th><th>Metode</th><th>Total</th><th>Status Bayar</th><th>Status Kirim</th></tr></thead><tbody id="tabelPesanan"></tbody></table>
</div>

<!-- ADMIN -->
@if(auth()->check() && auth()->user()->role === 'admin')
<div id="admin" class="page">
  <h2>Dashboard Admin</h2>
  <div class="kpi"><div><b id="kpiBooking">0</b>Booking</div><div><b id="kpiOmset">Rp 0</b>Omset Grooming</div><div><b id="kpiToko">Rp 0</b>Omset Toko</div><div><b id="kpiPesanan">0</b>Pesanan Toko</div></div>
  <h3>Transaksi Perawatan (Booking)</h3>
  <table><thead><tr><th>ID Transaksi</th><th>Kode Booking</th><th>Metode</th><th>Total</th><th>Status Bayar</th></tr></thead><tbody id="tabelAdmin"></tbody></table>
  <h3 style="margin-top:18px">Transaksi Pembelian (Toko)</h3>
  <table><thead><tr><th>ID Pesanan</th><th>Metode</th><th>Total</th><th>Status</th></tr></thead><tbody id="tabelAdminToko"></tbody></table>
</div>
@endif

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
  <button class="btn btn-orange" style="width:100%" onclick="closeModal();showPage('pesanan')">Lihat Pesanan Saya</button>
  <button class="btn btn-outline" style="width:100%;margin-top:8px" onclick="closeModal()">Tutup</button>
</div></div>

<footer style="text-align:center;padding:18px;background:#FFF0D6;margin-top:20px">© 2026 NusaPaws.id • Booking + Toko + Bayar Online • ERD + Tabel Baru PRODUK / PESANAN</footer>

<script>
let paymentTimer;
let outlets=[
 {id:1,nama:"NusaPaws Semarang",alamat:"Jl. Pandanaran No.12, Semarang",jam:"08.00 - 20.00",telp:"024-123456",img:"https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?w=600"},
 {id:2,nama:"NusaPaws Bali",alamat:"Jl. Kintamani Raya, Bali",jam:"09.00 - 21.00",telp:"0361-987654",img:"https://images.unsplash.com/photo-1601758228041-f3b2795255f1?w=600"},
 {id:3,nama:"NusaPaws Madura",alamat:"Jl. Raas, Sumenep",jam:"08.00 - 18.00",telp:"0328-111222",img:"https://images.unsplash.com/photo-1548199973-03cce0bbc87b?w=600"},
];
let layanans=[
 {id:1,outlet:1,nama:"Grooming Basic Kucing",deskripsi:"Mandi, potong kuku, bersihin telinga",harga:75000,img:"https://i.ibb.co.com/39yF0Qfk/IMG-20261126-WA7358.jpg"},
 {id:2,outlet:1,nama:"Grooming Lengkap + Vitamin",deskripsi:"Mandi + potong bulu + vitamin",harga:150000,img:"https://i.ibb.co.com/qYMvMGsW/IMG-20261126-WA0066.jpg"},
 {id:3,outlet:2,nama:"Grooming Anjing Kintamani",deskripsi:"Khusus anjing Bali",harga:120000,img:"https://i.ibb.co.com/WNgLYD0L/IMG-20261126-WA4079.jpg"},
 {id:4,outlet:2,nama:"Spa & Pijat Anabul",deskripsi:"Spa aromaterapi",harga:200000,img:"https://i.ibb.co.com/kVgBRNVv/IMG-20261130-WA2802.jpg"},
 {id:5,outlet:3,nama:"Grooming Busok Special",deskripsi:"Khusus Kucing Busok",harga:95000,img:"https://i.ibb.co.com/whdnpqs2/IMG-20261130-WA0078.jpg"},
];
let hewans=[{nama:"Mochi",jenis:"Kucing",ras:"Busok"},{nama:"Kintam",jenis:"Anjing",ras:"Kintamani"}];
let produks=[
 {id:1,nama:"Whiskas Pakan Kucing 1.2kg",kategori:"Pakan",harga:85000,stok:20,img:"https://i.ibb.co.com/C3VBmWMQ/IMG-20261126-WA2394.jpg",desc:"Pakan kucing dewasa rasa tuna"},
 {id:2,nama:"Pedigree Pakan Anjing 1.5kg",kategori:"Pakan",harga:95000,stok:15,img:"https://i.ibb.co.com/KxpwsXmD/IMG-20261126-WA6930.jpg",desc:"Pakan anjing rasa daging"},
 {id:3,nama:"Vitamin Bulu Biotin",kategori:"Vitamin",harga:65000,stok:30,img:"https://i.ibb.co.com/wfCdBDF/IMG-20261126-WA4991.jpg",desc:"Biar bulu lebat & tidak rontok"},
 {id:4,nama:"Shampoo Anabul Anti Kutu",kategori:"Perawatan",harga:45000,stok:25,img: "https://i.ibb.co.com/N6ktzW5B/IMG-20261126-WA6229.jpg",desc: "Shampoo wangi + anti kutu"},
 {id:5,nama:"Mainan Bola Kucing",kategori:"Mainan",harga:25000,stok:40,img:"https://i.ibb.co.com/zVhyt09B/IMG-20261130-WA2627.jpg",desc:"Bola lucu ada loncengnya"},
 {id:6,nama:"Pasir Kucing Wangi 5L",kategori:"Perawatan",harga:55000,stok:18,img:"https://i.ibb.co.com/NgChG0c4/IMG-20261130-WA9104.jpg",desc:"Pasir gumpal wangi lavender"},
 {id:7,nama:"Snack Daging Kering Anjing",kategori:"Pakan",harga:35000,stok:22,img: "https://i.ibb.co.com/40c48Sp/IMG-20261130-WA9507.jpg",desc:"Snack training anjing"},
 {id:8,nama:"Sisir Bulu Pink Anti Kusut",kategori:"Perawatan",harga:45000,stok:15,img:"https://i.ibb.co.com/wZ2P3Tjy/IMG-20261130-WA2608.jpg",desc:"Sisir lembut pink, anti kusut buat anjing & kucing"},
];
let bookings=[], pesanans=[], cart=[], currentFilter='Semua', pendingType='', pendingData=null;
function formatRp(n){return 'Rp '+n.toLocaleString('id-ID')}
function showPage(id){document.querySelectorAll('.page').forEach(p=>p.classList.remove('active'));document.getElementById(id).classList.add('active');document.querySelectorAll('nav a').forEach(a=>a.classList.remove('active'));let n=document.getElementById('nav-'+id);if(n)n.classList.add('active');window.scrollTo(0,0);renderAll()}
function renderAll(){
 document.getElementById('homeLayanan').innerHTML=layanans.slice(0,3).map(l=>`<div class="card"><img src="${l.img}"><h3>${l.nama}</h3><p>${l.deskripsi}</p><b>${formatRp(l.harga)}</b><br><button class="btn btn-orange" style="margin-top:8px" onclick="pilihLayanan(${l.id})">Booking →</button></div>`).join('');
 document.getElementById('homeProduk').innerHTML=produks.slice(0,3).map(p=>`<div class="card"><span class="stok">Stok ${p.stok}</span><img src="${p.img}"><h3>${p.nama}</h3><p>${p.desc}</p><b style="color:#E67E22">${formatRp(p.harga)}</b><br><button class="btn btn-dark" style="margin-top:8px;width:100%" onclick="tambahCart(${p.id})">+ Keranjang</button></div>`).join('');
 document.getElementById('listLayanan').innerHTML=layanans.map(l=>`<div class="card"><img src="${l.img}"><h3>${l.nama}</h3><p>${l.deskripsi}</p><b>${formatRp(l.harga)}</b><br><button class="btn btn-orange" style="margin-top:8px" onclick="pilihLayanan(${l.id})">Booking + Bayar</button></div>`).join('');
 document.getElementById('listOutlet').innerHTML=outlets.map(o=>`<div class="card"><img src="${o.img}"><h3>${o.nama}</h3><p>📍 ${o.alamat}<br>🕒 ${o.jam}<br>📞 ${o.telp}</p></div>`).join('');
 document.getElementById('listHewan').innerHTML=hewans.map((h,i)=>`<div class="card"><h3>🐾 ${h.nama}</h3><p>${h.jenis} • ${h.ras}</p><button class="btn btn-red" style="margin-top:8px" onclick="hewans.splice(${i},1);renderAll()">Hapus</button></div>`).join('');
 document.getElementById('bookHewan').innerHTML=hewans.map((h,i)=>`<option value="${i}">${h.nama} - ${h.jenis} ${h.ras}</option>`).join('');
 document.getElementById('bookOutlet').innerHTML=outlets.map(o=>`<option value="${o.id}">${o.nama}</option>`).join('');
 updateLayanan();
 document.getElementById('tabelBooking').innerHTML=bookings.map(b=>`<tr><td>${b.kode}</td><td>${b.hewan}</td><td>${b.layanan}</td><td>${b.tanggal} ${b.jam}</td><td>${b.metode}</td><td>${formatRp(b.total)}</td><td>${b.statusBayar}</td><td>${b.status}</td></tr>`).join('')||'<tr><td colspan="8">Belum ada booking</td></tr>';
 document.getElementById('tabelPesanan').innerHTML=pesanans.map(p=>`<tr><td>${p.id}</td><td>${p.items}</td><td>${p.alamat}</td><td>${p.metode}</td><td>${formatRp(p.total)}</td><td>${p.statusBayar}</td><td>${p.statusKirim}</td></tr>`).join('')||'<tr><td colspan="7">Belum ada pesanan</td></tr>';
 if(document.getElementById('tabelAdmin')){
  document.getElementById('tabelAdmin').innerHTML=bookings.map((b,i)=>`<tr><td>TRX-${i+1}</td><td>${b.kode}</td><td>${b.metode}</td><td>${formatRp(b.total)}</td><td>${b.statusBayar}</td></tr>`).join('')||'<tr><td colspan="5">Belum ada transaksi</td></tr>';
  document.getElementById('tabelAdminToko').innerHTML=pesanans.map(p=>`<tr><td>${p.id}</td><td>${p.metode}</td><td>${formatRp(p.total)}</td><td>${p.statusBayar}</td></tr>`).join('')||'<tr><td colspan="4">Belum ada transaksi toko</td></tr>';
  document.getElementById('kpiBooking').innerText=bookings.length;
  document.getElementById('kpiOmset').innerText=formatRp(bookings.reduce((a,b)=>a+b.total,0));
  document.getElementById('kpiToko').innerText=formatRp(pesanans.reduce((a,b)=>a+b.total,0));
  document.getElementById('kpiPesanan').innerText=pesanans.length;
 }
 renderProduk(); renderCart();
}
function updateLayanan(){let oid=document.getElementById('bookOutlet').value;let f=layanans.filter(l=>l.outlet==oid);document.getElementById('bookLayanan').innerHTML=f.map(l=>`<option value="${l.id}">${l.nama} - ${formatRp(l.harga)}</option>`).join('');updateEstimasi();document.getElementById('bookLayanan').onchange=updateEstimasi}
function updateEstimasi(){let l=layanans.find(x=>x.id==document.getElementById('bookLayanan').value);if(l)document.getElementById('estimasiBiaya').innerText=formatRp(l.harga+2000)}
function pilihLayanan(id){let l=layanans.find(x=>x.id==id);document.getElementById('bookOutlet').value=l.outlet;updateLayanan();document.getElementById('bookLayanan').value=id;updateEstimasi();showPage('booking')}
function tambahHewan(){let n=document.getElementById('namaHewan').value;if(!n)return alert('Isi nama hewan!');hewans.push({nama:n,jenis:document.getElementById('jenisHewan').value,ras:document.getElementById('rasHewan').value||'Kampung'});renderAll();alert('Hewan ditambah!')}
function filterProduk(f){currentFilter=f;renderProduk()}
function renderProduk(){
 let q=(document.getElementById('cariProduk')?.value||'').toLowerCase();
 let list=produks.filter(p=>(currentFilter=='Semua'||p.kategori==currentFilter) && p.nama.toLowerCase().includes(q));
 document.getElementById('listProduk').innerHTML=list.map(p=>`<div class="card"><span class="stok">Stok ${p.stok}</span><img src="${p.img}"><span class="tag">${p.kategori}</span><h3>${p.nama}</h3><p>${p.desc}</p><b style="color:#E67E22">${formatRp(p.harga)}</b><div class="qty"><button onclick="tambahCart(${p.id})">+</button><span>Tambah</span></div><button class="btn btn-dark" style="width:100%;margin-top:8px" onclick="tambahCart(${p.id})">+ Keranjang</button></div>`).join('')||'<p>Produk tidak ditemukan</p>';
}
function tambahCart(id){let p=produks.find(x=>x.id==id);let c=cart.find(x=>x.id==id);if(c)c.qty++;else cart.push({...p,qty:1});renderCart();alert(p.nama+' masuk keranjang!')}
function renderCart(){
 document.getElementById('cartCount').innerText=cart.reduce((a,b)=>a+b.qty,0);
 if(cart.length==0){document.getElementById('cartList').innerHTML='<p>Keranjang masih kosong.</p>';document.getElementById('cartSubtotal').innerText='Rp 0';document.getElementById('cartTotal').innerText='Rp 0';return}
 document.getElementById('cartList').innerHTML=cart.map((c,i)=>`<div style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid #eee"><div><b>${c.nama}</b><br><small>${formatRp(c.harga)} x ${c.qty}</small></div><div style="display:flex;gap:6px;align-items:center"><button class="btn btn-outline" style="padding:4px 10px" onclick="ubahQty(${i},-1)">-</button><span>${c.qty}</span><button class="btn btn-outline" style="padding:4px 10px" onclick="ubahQty(${i},1)">+</button><button class="btn btn-red" style="padding:4px 10px" onclick="cart.splice(${i},1);renderCart()">✕</button></div></div>`).join('');
 let sub=cart.reduce((a,b)=>a+b.harga*b.qty,0);
 document.getElementById('cartSubtotal').innerText=formatRp(sub);
 document.getElementById('cartTotal').innerText=formatRp(sub+12000);
}
function ubahQty(i,d){cart[i].qty+=d;if(cart[i].qty<=0)cart.splice(i,1);renderCart()}
function getPay(name){return document.querySelector(`input[name="${name}"]:checked`).value}
function openPayBooking(){
 if(hewans.length==0)return alert('Tambah hewan dulu!');
 let h=hewans[document.getElementById('bookHewan').value];
 let l=layanans.find(x=>x.id==document.getElementById('bookLayanan').value);
 let metode=getPay('payBooking');
 let total=l.harga+2000;
 pendingType='booking'; pendingData={hewan:h.nama,layanan:l.nama,tanggal:document.getElementById('bookTanggal').value||new Date().toISOString().slice(0,10),jam:document.getElementById('bookJam').value,metode,total,catatan:document.getElementById('bookCatatan').value};
 showModalPay('Booking Grooming',`Hewan: ${h.nama}<br>Layanan: ${l.nama}<br>Metode: ${metode}`,metode,total);
}
function openPayToko(){
 if(cart.length==0)return alert('Keranjang masih kosong!');
 let nama=document.getElementById('namaPenerima').value; let alamat=document.getElementById('alamatPenerima').value;
 if(!nama||!alamat)return alert('Isi nama & alamat pengiriman dulu!');
 let sub=cart.reduce((a,b)=>a+b.harga*b.qty,0); let total=sub+12000; let metode=getPay('payToko');
 pendingType='toko'; pendingData={nama,alamat,metode,total,items:cart.map(c=>`${c.nama} x${c.qty}`).join(', ')};
 showModalPay('Belanja Toko','Pesanan: '+pendingData.items,metode,total);
}
function showModalPay(title,desc,metode,total){
 if(paymentTimer)clearInterval(paymentTimer);
 document.getElementById('modalTitle').innerText='Bayar via '+metode;
 document.getElementById('modalDesc').innerHTML=desc;
 document.getElementById('modalNominal').innerText=formatRp(total);
 if(metode=='QRIS'){document.getElementById('modalQR').style.display='flex';document.getElementById('modalInfo').innerHTML='Scan QR ini pakai GoPay / OVO / DANA / M-Banking kamu.<br><b>NusaPaws QRIS • 0821-xxxx-xxxx</b>';}
 else if(metode=='Transfer Bank'){document.getElementById('modalQR').style.display='none';document.getElementById('modalInfo').innerHTML='Transfer ke:<br><b>BCA 123-456-7890 a.n NusaPaws.id</b><br>atau BRI 0123-4567-890';}
 else if(metode=='COD di Outlet'||metode=='COD'){document.getElementById('modalQR').style.display='none';document.getElementById('modalInfo').innerHTML='Kamu bayar langsung saat datang / saat paket sampai. Klik Sudah Bayar untuk konfirmasi pesanan.';}
 else{document.getElementById('modalQR').style.display='none';document.getElementById('modalInfo').innerHTML=`Buka aplikasi <b>${metode}</b> kamu, bayar ke nomor <b>0821-1234-5678 a.n NusaPaws</b>`;}
 document.getElementById('modalPay').classList.add('show');
 let remaining=15*60;
 const countdown=document.getElementById('countdown');
 const updateCountdown=()=>{
   const minutes=String(Math.floor(remaining/60)).padStart(2,'0');
   const seconds=String(remaining%60).padStart(2,'0');
   countdown.innerText=`Sisa waktu bayar: ${minutes}:${seconds}`;
   if(remaining===0){clearInterval(paymentTimer);paymentTimer=null;return;}
   remaining--;
 };
 updateCountdown();
 paymentTimer=setInterval(updateCountdown,1000);
}
function konfirmasiBayar(){
 if(paymentTimer){clearInterval(paymentTimer);paymentTimer=null;}
 document.getElementById('modalPay').classList.remove('show');
 if(pendingType=='booking'){
   let kode='BK-'+Math.floor(1000+Math.random()*9000);
   bookings.push({kode,...pendingData,statusBayar:'Lunas',status:'Dikonfirmasi'});
   document.getElementById('strukIsi').innerHTML=`<b>STRUK BOOKING</b><br>Kode: ${kode}<br>Hewan: ${pendingData.hewan}<br>Layanan: ${pendingData.layanan}<br>Tanggal: ${pendingData.tanggal} ${pendingData.jam}<br>Metode: ${pendingData.metode}<br>Total: <b>${formatRp(pendingData.total)}</b><br>Status: LUNAS ✅<br><small>Tunjukkan kode ini di outlet!</small>`;
 } else {
   let idPesanan='PSN-'+Math.floor(1000+Math.random()*9000);
   pesanans.push({id:idPesanan,items:pendingData.items,alamat:pendingData.alamat,metode:pendingData.metode,total:pendingData.total,statusBayar:'Lunas',statusKirim:'Diproses'});
   cart=[]; document.getElementById('namaPenerima').value=''; document.getElementById('alamatPenerima').value='';
   document.getElementById('strukIsi').innerHTML=`<b>STRUK BELANJA</b><br>ID: ${idPesanan}<br>Isi: ${pendingData.items}<br>Alamat: ${pendingData.alamat}<br>Metode: ${pendingData.metode}<br>Total: <b>${formatRp(pendingData.total)}</b><br>Status: LUNAS ✅ - Segera dikirim!`;
 }
 document.getElementById('modalStruk').classList.add('show');
 renderAll();
}
function closeModal(){if(paymentTimer){clearInterval(paymentTimer);paymentTimer=null;}document.querySelectorAll('.modal').forEach(m=>m.classList.remove('show'))}
renderAll();
</script>
</body>
</html>