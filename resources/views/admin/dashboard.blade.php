<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - NusaPaws</title>
    <!-- Anda bisa menambahkan link CSS/Bootstrap di sini jika ada -->
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f9f9f9; }
        .page { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .kpi { display: flex; gap: 15px; margin-bottom: 20px; }
        .kpi div { background: #eef2f7; padding: 15px; border-radius: 6px; flex: 1; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

    <!-- ADMIN -->
    <div id="admin" class="page">
        <h2>Dashboard Admin</h2>
        
        <!-- Kotak Statistik (KPI) -->
        <div class="kpi">
            <div><b id="kpiBooking">{{ $totalBooking ?? 0 }}</b><br>Booking</div>
            <div><b id="kpiOmset">Rp 0</b><br>Omset Grooming</div>
            <div><b id="kpiToko">Rp 0</b><br>Omset Toko</div>
            <div><b id="kpiPesanan">{{ $totalOrder ?? 0 }}</b><br>Pesanan Toko</div>
        </div>

        <h3>Transaksi Perawatan (Booking)</h3>
        <table>
            <thead>
                <tr>
                    <th>ID Transaksi</th>
                    <th>Kode Booking</th>
                    <th>Metode</th>
                    <th>Total</th>
                    <th>Status Bayar</th>
                </tr>
            </thead>
            <tbody id="tabelAdmin">
                <!-- Data tabel bisa dimuat via JavaScript Fetch API atau langsung dari Controller -->
            </tbody>
        </table>

        <h3 style="margin-top:18px">Transaksi Pembelian (Toko)</h3>
        <table>
            <thead>
                <tr>
                    <th>ID Pesanan</th>
                    <th>Metode</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="tabelAdminToko">
                <!-- Data tabel toko -->
            </tbody>
        </table>
    </div>

</body>
</html>