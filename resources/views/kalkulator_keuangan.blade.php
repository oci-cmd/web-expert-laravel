<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Laba Rugi - SIA</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            color: #333;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            max-width: 500px;
            width: 100%;
        }
        h2 {
            color: #2c3e50;
            margin-top: 0;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #34495e;
        }
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }
        .btn-calc {
            width: 100%;
            padding: 12px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }
        .btn-calc:hover {
            background-color: #2980b9;
        }
        .result-section {
            margin-top: 25px;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }
        .result-title {
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        .result-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        .badge {
            display: block;
            text-align: center;
            padding: 10px;
            border-radius: 6px;
            font-weight: bold;
            margin-top: 15px;
            text-transform: uppercase;
        }
        .badge-surplus {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .badge-defisit {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .nav-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #7f8c8d;
            text-decoration: none;
        }
        .nav-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Simulasi Laba Rugi Usaha</h2>
        <form action="/kalkulator-keuangan" method="GET">
            <div class="form-group">
                <label for="pendapatan">Total Pendapatan Usaha (Rp)</label>
                <input type="number" id="pendapatan" name="pendapatan" value="{{ $pendapatan }}" required min="0">
            </div>
            <div class="form-group">
                <label for="beban">Total Beban Usaha (Rp)</label>
                <input type="number" id="beban" name="beban" value="{{ $beban }}" required min="0">
            </div>
            <button type="submit" class="btn-calc">Hitung Laba/Rugi Bersih</button>
        </form>
        <div class="result-section">
            <div class="result-title">Hasil Analisis Keuangan:</div>
            <div class="result-row">
                <span>Pendapatan:</span>
                <strong>Rp {{ number_format($pendapatan, 0, ',', '.') }}</strong>
            </div>
            <div class="result-row">
                <span>Total Beban:</span>
                <strong>Rp {{ number_format($beban, 0, ',', '.') }}</strong>
            </div>
            <hr style="border: 0; border-top: 1px solid #ddd; margin: 10px 0;">
            <div class="result-row" style="font-size: 18px;">
                <span>Hasil Bersih:</span>
                <strong>Rp {{ number_format(abs($labaRugi), 0, ',', '.') }}</strong>
            </div>
            @if($labaRugi >= 0)
                <div class="badge badge-surplus">Surplus (Laba Bersih)</div>
            @else
                <div class="badge badge-defisit">Defisit (Rugi Bersih)</div>
            @endif
        </div>
        <a href="/" class="nav-link">&larr; Kembali ke Dashboard Utama</a>
    </div>
</body>
</html>
