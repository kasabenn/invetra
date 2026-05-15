<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invetra - Tambah Barang</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { display: flex; background-color: #f4f7fe; min-height: 100vh; }
        .sidebar { width: 260px; background-color: #1a233b; color: white; display: flex; flex-direction: column; padding: 40px 20px; position: fixed; height: 100%; }
        .logo h1 { color: #f6ad55; font-size: 24px; }
        .logo p { font-size: 12px; color: #a0aec0; margin-bottom: 50px; }
        .nav-item { padding: 12px 20px; color: #a0aec0; text-decoration: none; border-radius: 10px; margin-bottom: 10px; display: block; }
        .nav-item.active { background-color: rgba(255,255,255,0.1); color: white; }
        .logout-btn { background-color: #f56565; color: white; border: none; padding: 15px; border-radius: 10px; cursor: pointer; width: 100%; font-weight: bold; margin-top: auto; }
        .main { margin-left: 260px; flex: 1; padding: 50px; }
        .card { background: white; border-radius: 25px; padding: 40px; box-shadow: 0 10px 25px rgba(0,0,0,0.03); max-width: 700px; margin: 0 auto; }
        .header h2 { font-size: 28px; color: #1a233b; margin-bottom: 5px; }
        .header p { color: #718096; margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: #4a5568; font-weight: 600; font-size: 14px; }
        input, select { width: 100%; padding: 12px 15px; border: 1px solid #e2e8f0; border-radius: 10px; outline: none; transition: 0.3s; }
        input:focus { border-color: #1a233b; }
        .btn-submit { background: #1a233b; color: white; padding: 15px 30px; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; width: 100%; margin-top: 10px; }
        .btn-submit:hover { background: #2d3748; }
        .btn-back { display: block; text-align: center; margin-top: 15px; color: #718096; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo">
            <h1>Invetra</h1>
            <p>Logistics Admin Panel</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="nav-item">Dashboard</a>
        <a href="{{ route('admin.barang.index') }}" class="nav-item active">Data Barang</a>
        <a href="{{ route('admin.barang-masuk') }}" class="nav-item">Barang Masuk</a>
        <a href="{{ route('admin.barang-keluar') }}" class="nav-item">Barang Keluar</a>
        <a href="{{ route('admin.supplier.index') }}" class="nav-item">Supplier</a>
        
        <form action="{{ route('logout') }}" method="POST" style="margin-top: auto;">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>

    <div class="main">
        <div class="card">
            <div class="header">
                <h2>Tambah Barang Baru</h2>
                <p>Masukkan detail data barang untuk inventaris gudang.</p>
            </div>

            <form action="{{ route('admin.barang.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Nama Barang</label>
                    <input type="text" name="nama_barang" placeholder="Contoh: Laptop MacBook Pro" required>
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Elektronik">Elektronik</option>
                        <option value="Furniture">Furniture</option>
                        <option value="Alat Tulis">Alat Tulis</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label>Stok Awal</label>
                        <input type="number" name="stok" placeholder="0" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Harga Satuan (Rp)</label>
                        <input type="number" name="harga" placeholder="0" min="0" required>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Simpan Barang</button>
                <a href="{{ route('admin.barang.index') }}" class="btn-back">Kembali ke Daftar</a>
            </form>
        </div>
    </div>
</body>
</html>
