<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invetra - Data Barang</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
        body{background:#f0f2f5;display:flex;}
        .sidebar{width:240px;height:100vh;background:#1c2444;padding:25px 15px;position:fixed;display:flex;flex-direction:column;justify-content:space-between;}
        .logo h1{color:#fcc42c;font-size:24px;}
        .menu{margin-top:40px;}
        .menu a{display:block;text-decoration:none;color:#d1d5db;padding:12px 15px;border-radius:8px;margin-bottom:8px;font-size:14px;}
        .menu a.active, .menu a:hover{background:#313d6b;color:white;}
        .logout button{width:100%;padding:12px;border:none;border-radius:8px;background:#ff5252;color:white;cursor:pointer;}
        .main{margin-left:240px;padding:40px;width:100%;}
        .data-box{background:white;border-radius:25px;padding:35px;box-shadow:0 4px 20px rgba(0,0,0,0.03);min-height:400px;}
        .box-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;}
        table{width:100%;border-collapse:collapse;}
        table th{background:#f8fafc;padding:15px;color:#718096;font-size:11px;text-transform:uppercase;text-align:center;}
        table td{padding:15px;text-align:center;border-bottom:1px solid #f7fafc;color:#4a5568;}
        .empty-msg{padding:80px 0;color:#a0aec0;text-align:center;font-style:italic;}
    </style>
</head>
<body>
    <div class="sidebar">
        <div>
            <div class="logo"><h1>Invetra</h1></div>
            <div class="menu">
                <a href="{{ url('/dashboard') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ url('/barang') }}" class="{{ request()->is('barang') ? 'active' : '' }}">Data Barang</a>
                
                <!-- Link sudah diperbaiki dari # menjadi URL yang benar -->
                <a href="{{ url('/barang-masuk') }}" class="{{ request()->is('barang-masuk') ? 'active' : '' }}">Barang Masuk</a>
                <a href="{{ url('/barang-keluar') }}" class="{{ request()->is('barang-keluar') ? 'active' : '' }}">Barang Keluar</a>
                <a href="{{ url('/supplier') }}" class="{{ request()->is('supplier*') ? 'active' : '' }}">Supplier</a>
            </div>
        </div>
        <div class="logout">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </div>
    <div class="main">
        <div class="data-box">
            <div class="box-header"><h2>Data Barang</h2></div>
            <table>
                <thead><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Stok</th><th>Harga</th></tr></thead>
                <tbody>
                    @forelse($barang as $item)
                    <tr>
                        <td>{{ $item->kode_barang ?? $item->id }}</td>
                        <td>{{ $item->nama_barang }}</td>
                        <td>{{ $item->kategori }}</td>
                        <td>{{ $item->stok }}</td>
                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="empty-msg">Belum ada data barang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>