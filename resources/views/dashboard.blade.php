<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invetra - Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: #f4f7fe; display: flex; min-height: 100vh; }
        
        /* Sidebar */
        .sidebar { width: 260px; height: 100vh; background: #1a233b; padding: 30px 20px; position: fixed; display: flex; flex-direction: column; }
        .logo h1 { color: #fcc42c; font-size: 24px; margin-bottom: 5px; }
        .logo p { color: #8e94a9; font-size: 11px; margin-bottom: 40px; }
        .menu { flex-grow: 1; }
        .menu a { display: block; text-decoration: none; color: #d1d5db; padding: 14px 20px; border-radius: 12px; margin-bottom: 5px; font-size: 14px; transition: 0.3s; }
        .menu a.active, .menu a:hover { background: #2d375a; color: white; }
        .logout-btn { background: #ff5555; color: white; padding: 15px; border-radius: 12px; text-align: center; text-decoration: none; font-weight: bold; margin-top: auto; border: none; cursor: pointer; font-size: 14px; width: 100%; }

        /* Main Content */
        .main { margin-left: 260px; padding: 50px; width: calc(100% - 260px); }
        .header h2 { color: #1a202c; font-size: 28px; margin-bottom: 5px; font-weight: 700; }
        .header p { color: #718096; font-size: 14px; margin-bottom: 40px; }

        /* Stats Cards */
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 25px; margin-bottom: 40px; }
        .stat-card { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.02); }
        .stat-card p { color: #718096; font-size: 13px; font-weight: 500; margin-bottom: 15px; }
        .stat-card h3 { color: #1a202c; font-size: 36px; font-weight: 700; }

        /* Table Section */
        .table-card { background: white; padding: 40px; border-radius: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); min-height: 300px; }
        .table-header { margin-bottom: 30px; }
        .table-header h3 { color: #1a202c; font-size: 20px; margin-bottom: 8px; font-weight: 700; }
        .table-header p { color: #a0aec0; font-size: 13px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table th { text-align: left; color: #a0aec0; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; padding: 15px; border-bottom: 1px solid #f7fafc; font-weight: 600; }
        table td { padding: 20px 15px; color: #2d3748; font-size: 14px; border-bottom: 1px solid #f7fafc; }
        .empty-text { text-align: center; padding: 60px; color: #cbd5e0; font-style: italic; font-size: 14px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo">
            <h1>Invetra</h1>
            <p>Logistics Admin Panel</p>
        </div>
        <div class="menu">
            <a href="{{ route('admin.dashboard') }}" class="active">Dashboard</a>
            <a href="{{ route('admin.barang.index') }}">Data Barang</a>
            <a href="{{ route('admin.barang-masuk') }}">Barang Masuk</a>
            <a href="{{ route('admin.barang-keluar') }}">Barang Keluar</a>
            <a href="{{ route('admin.supplier.index') }}">Supplier</a>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>

    <div class="main">
        <div class="header">
            <h2>Dashboard</h2>
            <p>Sistem Manajemen Inventaris Barang</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <p>Total Barang</p>
                <h3>{{ $totalBarang ?? 0 }}</h3>
            </div>
            <div class="stat-card">
                <p>Barang Masuk</p>
                <h3>{{ \App\Models\BarangMasuk::count() }}</h3>
            </div>
            <div class="stat-card">
                <p>Barang Keluar</p>
                <h3>{{ \App\Models\BarangKeluar::count() }}</h3>
            </div>
            <div class="stat-card">
                <p>Total Stok</p>
                <h3>{{ $totalStok ?? 0 }}</h3>
            </div>
        </div>

        <div class="table-card">
            <div class="table-header">
                <h3>Pengiriman Supplier</h3>
                <p>Supplier dengan status pending dan dalam proses</p>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Supplier</th>
                        <th>Barang</th>
                        <th>Gudang</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suppliers as $supplier)
                    <tr>
                        <td>{{ $supplier->nama_supplier }}</td>
                        <td>{{ $supplier->barang_supply }}</td>
                        <td>Gudang Pusat</td>
                        <td>
                            <span style="padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; 
                                {{ $supplier->status == 'Terkirim' ? 'background: #e6fffa; color: #2d3748;' : 'background: #fff5f5; color: #c53030;' }}">
                                {{ $supplier->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="empty-text">Belum ada data pengiriman saat ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>