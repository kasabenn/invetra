<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invetra - Tambah Supplier</title>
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

        /* Form Card */
        .card { background: white; border-radius: 30px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); max-width: 700px; margin: 0 auto; }
        .card-header { margin-bottom: 30px; }
        .card-header h2 { color: #1a202c; font-size: 24px; font-weight: 700; }
        .card-header p { color: #a0aec0; font-size: 13px; margin-bottom: 30px; }
        
        /* Form Styles */
        .form-grid { display: flex; flex-direction: column; gap: 20px; }
        input, select { background: #f8fafc; border: 1px solid #edf2f7; padding: 18px 25px; border-radius: 15px; font-size: 14px; color: #4a5568; outline: none; width: 100%; }
        
        .btn-save { background: #1a233b; color: white; padding: 18px; border-radius: 15px; font-weight: 700; border: none; cursor: pointer; font-size: 14px; width: 100%; transition: 0.3s; margin-top: 10px; }
        .btn-save:hover { background: #2d375a; }
        .btn-cancel { display: block; text-align: center; color: #a0aec0; text-decoration: none; font-size: 13px; margin-top: 15px; }
    </style>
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
            <a href="{{ url('/admin/barang-masuk') }}">Barang Masuk</a>
            <a href="{{ url('/admin/barang-keluar') }}">Barang Keluar</a>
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
                <h2>Tambah Supplier</h2>
                <p>Tambahkan data supplier baru ke dalam sistem.</p>
            </div>
            
            <form class="form-grid" action="{{ route('admin.supplier.store') }}" method="POST">
                @csrf
                <input type="text" name="nama_supplier" placeholder="Nama Supplier" required>
                <input type="text" name="barang_supply" placeholder="Barang Supply" required>
                <input type="text" name="alamat" placeholder="Alamat Gudang" required>
                <input type="text" name="telepon" placeholder="Nomor Telepon" required>
                
                <select name="status" required>
                    <option value="">Status Pengiriman</option>
                    <option value="Proses">Proses</option>
                    <option value="Terkirim">Terkirim</option>
                </select>
                
                <button type="submit" class="btn-save">Simpan Supplier</button>
                <a href="{{ route('admin.supplier.index') }}" class="btn-cancel">Batal</a>
            </form>
        </div>
    </div>
</body>
</html>