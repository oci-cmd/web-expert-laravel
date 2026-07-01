<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIA - Dashboard Keuangan</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
        }
        .navbar {
            background-color: #2c3e50;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-weight: 500;
        }
        .navbar a:hover {
            text-decoration: underline;
        }
        .navbar-brand {
            font-size: 20px;
            font-weight: bold;
            color: white;
        }
        .main-content {
            padding: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }
        .welcome-title {
            color: #2c3e50;
            margin-bottom: 25px;
        }
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            border-left: 6px solid #2c3e50;
        }
        .card-title {
            color: #7f8c8d;
            font-size: 14px;
            text-transform: uppercase;
            margin-bottom: 5px;
            font-weight: 600;
        }
        .card-value {
            font-size: 28px;
            font-weight: bold;
            color: #2c3e50;
        }
        .card-green { border-left-color: #2ecc71; }
        .card-blue { border-left-color: #3498db; }
        .card-red { border-left-color: #e74c3c; }
        .table-section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .table-title {
            color: #2c3e50;
            margin-top: 0;
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        .transaction-table {
            width: 100%;
            border-collapse: collapse;
        }
        .transaction-table th, .transaction-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        .transaction-table th {
            background-color: #f8f9fa;
            color: #7f8c8d;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">SIA UMKM Mandiri</div>
        <div>
            <a href="/">Welcome</a>
            <a href="/tentang">Tentang</a>
            <a href="/coa">Bagan Akun (COA)</a>
            <a href="/dashboard-keuangan" style="border-bottom: 2px solid white; padding-bottom: 5px;">Dashboard</a>
        </div>
    </nav>
    <div class="main-content">
        <h2 class="welcome-title">Dashboard Analisis Keuangan</h2>
        <div class="cards-grid">
            <div class="card card-green">
                <div class="card-title">Saldo Kas Utama</div>
                <div class="card-value">Rp 124.500.000</div>
            </div>
            <div class="card card-blue">
                <div class="card-title">Total Piutang Usaha</div>
                <div class="card-value">Rp 32.800.000</div>
            </div>
            <div class="card card-red">
                <div class="card-title">Total Utang Usaha</div>
                <div class="card-value">Rp 18.200.000</div>
            </div>
        </div>
        <div class="table-section">
            <h3 class="table-title">Riwayat Transaksi Jurnal Terbaru</h3>
            <table class="transaction-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th>Ref Akun</th>
                        <th>Nominal</th>
                        <th>Tipe</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>24 Juni 2026</td>
                        <td>Penerimaan Kas atas Piutang Jasa</td>
                        <td>1101 / 1102</td>
                        <td>Rp 5.000.000</td>
                        <td>Kas (D) / Piutang (K)</td>
                    </tr>
                    <tr>
                        <td>23 Juni 2026</td>
                        <td>Pembelian Alat Kantor Kredit</td>
                        <td>1201 / 2101</td>
                        <td>Rp 12.000.000</td>
                        <td>Peralatan (D) / Utang (K)</td>
                    </tr>
                    <tr>
                        <td>22 Juni 2026</td>
                        <td>Pembayaran Beban Gaji Staff Keuangan</td>
                        <td>5101 / 1101</td>
                        <td>Rp 4.500.000</td>
                        <td>Beban Gaji (D) / Kas (K)</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
