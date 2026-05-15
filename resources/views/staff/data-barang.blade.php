<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invetra - Data Barang</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: #f4f7fe; display: flex; min-height: 100vh; }
        
        /* Sidebar */
        .sidebar { width: 260px; height: 100vh; background: #1a233b; padding: 30px 20px; position: fixed; display: flex; flex-direction: column; }
        .logo h1 { color: #fcc42c; font-size: 24px; margin-bottom: 5px; }
        .logo p { color: #8e94a9; font-size: 12px; margin-bottom: 40px; }
        .menu { flex-grow: 1; }
        .menu a { display: block; text-decoration: none; color: #d1d5db; padding: 14px 20px; border-radius: 12px; margin-bottom: 5px; font-size: 14px; transition: 0.3s; }
        .menu a.active, .menu a:hover { background: #2d375a; color: white; }
        .logout-btn { background: #ff5555; color: white; padding: 15px; border-radius: 12px; text-align: center; text-decoration: none; font-weight: bold; margin-top: auto; border: none; cursor: pointer; font-size: 14px; width: 100%; }

        /* Main Content */
        .main { margin-left: 260px; padding: 50px; width: calc(100% - 260px); }

        /* Table Card */
        .card { background: white; border-radius: 30px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 35px; }
        .card-header h2 { color: #1a202c; font-size: 24px; font-weight: 700; }
        
        .search-container { position: relative; width: 280px; }
        .search-container input { width: 100%; padding: 10px 40px 10px 20px; border: 1px solid #e2e8f0; border-radius: 20px; font-size: 13px; outline: none; color: #4a5568; background: #f8fafc; }
        .search-container i { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #a0aec0; font-size: 14px; pointer-events: none; }

        table { width: 100%; border-collapse: collapse; }
        table th { text-align: left; color: #a0aec0; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; padding: 15px; border-bottom: 1px solid #f7fafc; background: #f8fafc; border-radius: 5px; }
        table td { padding: 20px 15px; color: #2d3748; font-size: 13px; border-bottom: 1px solid #f7fafc; }
        .empty-text { text-align: center; padding: 60px; color: #cbd5e0; font-style: italic; font-size: 14px; }
    </style>
    <!-- Font Awesome for Search Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="sidebar">
        <div class="logo">
            <h1>Invetra</h1>
            <p>Logistics {{ ucfirst(Auth::user()->role) }} Panel</p>
        </div>
        <div class="menu">
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a href="{{ route('admin.barang.index') }}" class="active">Data Barang</a>
                <a href="{{ route('admin.barang-masuk') }}">Barang Masuk</a>
                <a href="{{ route('admin.barang-keluar') }}">Barang Keluar</a>
                <a href="{{ route('admin.supplier.index') }}">Supplier</a>
            @else
                <a href="{{ route('staff.dashboard') }}">Dashboard</a>
                <a href="{{ route('staff.data-barang') }}" class="active">Data Barang</a>
                <a href="{{ route('staff.barang-masuk') }}">Barang Masuk</a>
                <a href="{{ route('staff.barang-keluar') }}">Barang Keluar</a>
            @endif
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>

    <div class="main">
        <div class="card">
            <div class="card-header">
                <h2>Data Barang</h2>
                <div style="display: flex; gap: 15px; align-items: center;">
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.barang.create') }}" style="background: #1a233b; color: white; text-decoration: none; padding: 10px 20px; border-radius: 12px; font-weight: 600; font-size: 13px; display: flex; align-items: center; gap: 8px;">
                            <i class="fa fa-plus"></i> Tambah Barang Baru
                        </a>
                    @endif
                    <div class="search-container">
                        <input type="text" placeholder="Cari barang">
                        <i class="fa fa-search"></i>
                    </div>
                </div>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangs as $item)
                    <tr>
                        <td>BRG-{{ str_pad($item->id, 3, '0', STR_PAD_LEFT) }}</td>
                        <td style="font-weight: 600;">{{ $item->nama_barang }}</td>
                        <td>{{ $item->kategori ?? '-' }}</td>
                        <td style="font-weight: 600;">{{ $item->stok }}</td>
                        <td style="font-weight: 600;">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="empty-text">Belum ada data barang saat ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>