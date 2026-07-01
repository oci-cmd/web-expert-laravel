<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bagan Akun (Chart of Accounts) - SIA</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            color: #333;
            margin: 20px;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            max-width: 800px;
            margin: 0 auto;
        }
        h2 {
            color: #2c3e50;
            margin-top: 0;
        }
        .coa-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .coa-table th, .coa-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        .coa-table th {
            background-color: #2c3e50;
            color: white;
        }
        .coa-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .coa-table tr:hover {
            background-color: #f1f1f1;
        }
        .badge {
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .badge-debit {
            background-color: #d4edda;
            color: #155724;
        }
        .badge-kredit {
            background-color: #f8d7da;
            color: #721c24;
        }
        .btn-back {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #2c3e50;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Bagan Akun (Chart of Accounts - COA)</h2>
        <p>Daftar klasifikasi akun standar yang digunakan untuk pencatatan transaksi jurnal keuangan organisasi:</p>
                 
        <table class="coa-table">
            <thead>
                <tr>
                    <th>Kode Akun</th>
                    <th>Nama Akun</th>
                    <th>Kelompok Akun</th>
                    <th>Saldo Normal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1101</td>
                    <td>Kas dan Setara Kas</td>
                    <td>Aset Lancar</td>
                    <td><span class="badge badge-debit">Debit</span></td>
                </tr>
                <tr>
                    <td>1102</td>
                    <td>Piutang Dagang</td>
                    <td>Aset Lancar</td>
                    <td><span class="badge badge-debit">Debit</span></td>
                </tr>
                <tr>
                    <td>1201</td>
                    <td>Peralatan Kantor</td>
                    <td>Aset Tetap</td>
                    <td><span class="badge badge-debit">Debit</span></td>
                </tr>
                <tr>
                    <td>2101</td>
                    <td>Utang Usaha</td>
                    <td>Kewajiban Jangka Pendek</td>
                    <td><span class="badge badge-kredit">Kredit</span></td>
                </tr>
                <tr>
                    <td>3101</td>
                    <td>Modal Pemilik</td>
                    <td>Ekuitas</td>
                    <td><span class="badge badge-kredit">Kredit</span></td>
                </tr>
                <tr>
                    <td>4101</td>
                    <td>Pendapatan Jasa</td>
                    <td>Pendapatan</td>
                    <td><span class="badge badge-kredit">Kredit</span></td>
                </tr>
                <tr>
                    <td>5101</td>
                    <td>Beban Gaji Karyawan</td>
                    <td>Beban Operasional</td>
                    <td><span class="badge badge-debit">Debit</span></td>
                </tr>
            </tbody>
        </table>
        <a href="/" class="btn-back">Kembali ke Halaman Utama</a>
    </div>
</body>
</html>
