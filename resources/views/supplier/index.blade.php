<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invetra - Data Supplier</title>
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

        /* Card Styles */
        .card { background: white; border-radius: 30px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
        .card-header h2 { color: #1a202c; font-size: 24px; font-weight: 700; }
        .card-header p { color: #a0aec0; font-size: 13px; margin-bottom: 30px; }
        
        .btn-add { background: #1a233b; color: white; padding: 12px 25px; border-radius: 20px; text-decoration: none; font-weight: 700; font-size: 13px; display: flex; align-items: center; gap: 8px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        table th { text-align: left; color: #a0aec0; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; padding: 15px; border-bottom: 1px solid #f7fafc; }
        table td { padding: 20px 15px; color: #2d3748; font-size: 13px; border-bottom: 1px solid #f7fafc; }
        .empty-text { text-align: center; padding: 80px; color: #cbd5e0; font-style: italic; font-size: 14px; }
        
        .status-badge { background: #f0fdf4; color: #16a34a; padding: 6px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; }
        .btn-delete { color: #ef4444; background: none; border: none; cursor: pointer; font-weight: 600; font-size: 13px; }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="sidebar">
        <div class="logo">
            <h1>Invetra</h1>
            <p>Logistics Admin Panel</p>
        </div>
        <div class="menu">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.barang.index') }}">Data Barang</a>
            <a href="{{ route('admin.barang-masuk') }}">Barang Masuk</a>
            <a href="{{ route('admin.barang-keluar') }}">Barang Keluar</a>
            <a href="{{ route('admin.supplier.index') }}" class="active">Supplier</a>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>

    <div class="main">
        <div class="card">
            <div class="card-header">
                <div>
                    <h2>Data Supplier</h2>
                    <p>Daftar supplier dan distribusi barang gudang</p>
                </div>
                <a href="{{ route('admin.supplier.create') }}" class="btn-add">
                    <i class="fa fa-plus"></i> Tambah Supplier
                </a>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Nama Supplier</th>
                        <th>Barang Supply</th>
                        <th>Alamat Gudang</th>
                        <th>No Telepon</th>
                        <th>Status Pengiriman</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suppliers as $s)
                    <tr>
                        <td style="font-weight: 600;">{{ $s->nama_supplier }}</td>
                        <td>{{ $s->barang_supply ?? '-' }}</td>
                        <td>{{ $s->alamat }}</td>
                        <td>{{ $s->telepon ?? $s->kontak ?? '-' }}</td>
                        <td><span class="status-badge">{{ $s->status ?? 'Aktif' }}</span></td>
                        <td>
                            <form action="{{ route('admin.supplier.destroy', $s->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-delete" onclick="return confirm('Hapus supplier ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="empty-text">Belum ada data supplier saat ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>