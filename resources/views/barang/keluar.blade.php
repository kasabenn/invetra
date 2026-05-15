<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invetra - Barang Keluar</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI', Tahoma, sans-serif;}
        body{background:#f0f2f5;display:flex;}
        .sidebar{width:240px;height:100vh;background:#1c2444;padding:25px 15px;position:fixed;display:flex;flex-direction:column;justify-content:space-between;z-index: 9999;}
        .logo h1{color:#fcc42c;font-size:24px;}
        .menu{margin-top:40px;}
        .menu a{display:block;text-decoration:none;color:#d1d5db;padding:12px 15px;border-radius:8px;margin-bottom:8px;font-size:14px;}
        .menu a.active, .menu a:hover{background:#313d6b;color:white;}
        .main{margin-left:240px;padding:40px;width:100%;}
        
        .main-card{background:white;border-radius:20px;padding:30px;box-shadow:0 4px 15px rgba(0,0,0,0.03);margin-bottom: 25px;}
        h2{color:#1a202c; margin-bottom: 15px;}
        .grid-form{display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; align-items: end;}
        input{padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; outline: none;}
        .btn-dark{background: #1c2444; color: white; border: none; padding: 12px; border-radius: 10px; font-weight: 600; cursor: pointer;}
        .btn-green{background: #10b981; color: white; border: none; padding: 10px 20px; border-radius: 10px; font-weight: 600; cursor: pointer;}
        
        .flex-between{display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;}
        .mt-4{margin-top: 25px;}
        
        table{width:100%; border-collapse: collapse; margin-top: 15px;}
        table th{text-align: left; padding: 12px; color: #718096; font-size: 11px; text-transform: uppercase; border-bottom: 1px solid #edf2f7;}
        table td{padding: 15px 12px; color: #4a5568; font-size: 14px; border-bottom: 1px solid #f7fafc;}
        .empty{padding: 40px; text-align: center; color: #a0aec0; font-style: italic;}

        .stats-grid{display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;}
        .stat-card{padding: 25px; border-radius: 20px; color: white;}
        .stat-card p{font-size: 12px; opacity: 0.8; margin-bottom: 10px;}
        .stat-card.blue{background: #3182ce;}
        .stat-card.red{background: #e53e3e;}
    </style>
</head>
<body>
    <div class="sidebar">
        <div>
            <div class="logo"><h1>Invetra</h1></div>
            <div class="menu">
                <a href="{{ url('/dashboard') }}">Dashboard</a>
                <a href="{{ url('/barang') }}">Data Barang</a>
                <a href="{{ url('/barang-masuk') }}">Barang Masuk</a>
                <a href="{{ url('/barang-keluar') }}" class="active">Barang Keluar</a>
                <a href="{{ url('/supplier') }}">Supplier</a>
            </div>
        </div>
    </div>

    <div class="main">
        <div class="main-card">
            <h2>Form Barang Keluar</h2>
            <form class="grid-form">
                <input type="text" placeholder="Nama Barang">
                <input type="number" placeholder="Jumlah Barang">
                <input type="date">
                <button type="submit" class="btn-dark">Simpan Barang Keluar</button>
            </form>
        </div>

        <div class="main-card mt-4">
            <div class="flex-between">
                <h2>Riwayat Barang Keluar</h2>
                <div>
                    <input type="date">
                    <button class="btn-green">Cetak PDF</button>
                </div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>TANGGAL</th>
                        <th>BARANG</th>
                        <th>JUMLAH</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="3" class="empty">Belum ada riwayat transaksi hari ini.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="stats-grid mt-4">
            <div class="stat-card blue">
                <p>STOK KELUAR BULAN INI</p>
                <h1>0</h1>
            </div>
            <div class="stat-card red">
                <p>PERINGATAN STOK</p>
                <h1>0</h1>
            </div>
        </div>
    </div>
</body>
</html>