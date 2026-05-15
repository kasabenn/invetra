<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invetra - Barang Masuk</title>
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
        .card { background: white; border-radius: 30px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); margin-bottom: 30px; }
        .card-header { margin-bottom: 30px; }
        .card-header h2 { color: #1a202c; font-size: 24px; font-weight: 700; }
        
        /* Form Styles */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px; }
        input, select { background: #f8fafc; border: 1px solid #edf2f7; padding: 18px 25px; border-radius: 15px; font-size: 14px; color: #4a5568; outline: none; width: 100%; }
        input::placeholder { color: #a0aec0; }
        
        .btn-save { background: #1a233b; color: white; padding: 18px; border-radius: 15px; font-weight: 700; border: none; cursor: pointer; font-size: 14px; width: 100%; transition: 0.3s; }
        .btn-save:hover { background: #2d375a; }

        /* Table Section */
        .history-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 35px; }
        .history-header h3 { font-size: 24px; color: #1a202c; font-weight: 700; }
        .btn-pdf { background: #22c55e; color: white; padding: 12px 30px; border-radius: 12px; font-weight: 700; border: none; cursor: pointer; font-size: 14px; }
        
        table { width: 100%; border-collapse: collapse; }
        table th { text-align: left; color: #a0aec0; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; padding: 15px; border-bottom: 1px solid #f7fafc; }
        table td { padding: 20px 15px; color: #2d3748; font-size: 13px; border-bottom: 1px solid #f7fafc; }
        .empty-text { text-align: center; padding: 80px; color: #cbd5e0; font-style: italic; font-size: 14px; }
    </style>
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
                <a href="{{ route('admin.barang.index') }}">Data Barang</a>
                <a href="{{ route('admin.barang-masuk') }}" class="active">Barang Masuk</a>
                <a href="{{ route('admin.barang-keluar') }}">Barang Keluar</a>
                <a href="{{ route('admin.supplier.index') }}">Supplier</a>
            @else
                <a href="{{ route('staff.dashboard') }}">Dashboard</a>
                <a href="{{ route('staff.data-barang') }}">Data Barang</a>
                <a href="{{ route('staff.barang-masuk') }}" class="active">Barang Masuk</a>
                <a href="{{ route('staff.barang-keluar') }}">Barang Keluar</a>
            @endif
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>

    <div class="main">
        @if(session('success'))
            <div style="background: #dcfce7; color: #166534; padding: 20px; border-radius: 15px; margin-bottom: 25px; font-weight: 600;">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div style="background: #fee2e2; color: #991b1b; padding: 20px; border-radius: 15px; margin-bottom: 25px; font-weight: 600;">
                {{ session('error') }}
            </div>
        @endif

        <!-- Form Card -->
        <div class="card">
            <div class="card-header">
                <h2>Form Barang Masuk</h2>
            </div>
            @php $storeRoute = Auth::user()->role === 'admin' ? 'admin.barang-masuk.store' : 'staff.barang-masuk.store'; @endphp
            <form action="{{ route($storeRoute) }}" method="POST">
                @csrf
                <div class="form-grid">
                    <select name="barang_id" required>
                        <option value="">Nama Barang</option>
                        @foreach($listBarang as $b)
                            <option value="{{ $b->id }}">{{ $b->nama_barang }}</option>
                        @endforeach
                    </select>
                    <input type="number" name="jumlah" placeholder="Jumlah Barang" required>
                    <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required>
                    <button type="submit" class="btn-save">Simpan Barang Masuk</button>
                </div>
            </form>
        </div>

        <!-- History Card -->
        <div class="card">
            <div class="history-header">
                <h3>Riwayat Barang Masuk</h3>
                <div style="display: flex; gap: 15px; align-items: center;">
                    <input type="date" style="width: auto; padding: 12px 20px; border-radius: 12px; font-size: 13px;">
                    <button class="btn-pdf">Cetak PDF</button>
                </div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Barang</th>
                        <th style="text-align: right;">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayat as $item)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                        <td style="font-weight: 600;">{{ $item->nama_barang }}</td>
                        <td style="text-align: right; font-weight: 600;">{{ $item->jumlah }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="empty-text">Belum ada data riwayat barang masuk hari ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>