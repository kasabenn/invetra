<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WebBarangController;
use App\Http\Controllers\SupplierController;
use App\Models\Barang;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ==========================================
// ROUTE UNTUK ADMIN / OWNER
// ==========================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    
    Route::get('/dashboard', function () {
        $totalBarang = Barang::count();
        $totalStok = Barang::sum('stok');
        $suppliers = \App\Models\Supplier::latest()->take(5)->get();
        return view('dashboard', compact('totalBarang', 'totalStok', 'suppliers'));
    })->name('admin.dashboard');

    Route::get('/barang', [WebBarangController::class, 'index'])->name('admin.barang.index');
    Route::get('/barang/tambah', [WebBarangController::class, 'create'])->name('admin.barang.create');
    Route::post('/barang/simpan', [WebBarangController::class, 'store'])->name('admin.barang.store');
    
    // Barang Masuk
    Route::get('/barang-masuk', [WebBarangController::class, 'barangMasuk'])->name('admin.barang-masuk');
    Route::post('/barang-masuk/store', [WebBarangController::class, 'storeMasuk'])->name('admin.barang-masuk.store');

    // Barang Keluar
    Route::get('/barang-keluar', [WebBarangController::class, 'barangKeluar'])->name('admin.barang-keluar');
    Route::post('/barang-keluar/store', [WebBarangController::class, 'storeKeluar'])->name('admin.barang-keluar.store');

    // Route Supplier
    Route::get('/supplier', [SupplierController::class, 'index'])->name('admin.supplier.index');
    Route::get('/supplier/tambah', [SupplierController::class, 'create'])->name('admin.supplier.create');
    Route::post('/supplier/simpan', [SupplierController::class, 'store'])->name('admin.supplier.store');
    Route::delete('/supplier/{id}', [SupplierController::class, 'destroy'])->name('admin.supplier.destroy');
});

// ==========================================
// ROUTE KHUSUS STAFF
// ==========================================
Route::middleware(['auth', 'role:staff'])->prefix('staff')->group(function () {
    
    Route::get('/dashboard', function () {
        // Ambil data untuk dashboard staff
        $totalBarang = Barang::count();
        $totalStok = Barang::sum('stok');
        $suppliers = \App\Models\Supplier::latest()->take(5)->get();
        $stokMenipis = Barang::where('stok', '<', 10)->count();
        $barangKritis = Barang::where('stok', '<', 10)->get();
        
        return view('staff.dashboard', compact('totalBarang', 'totalStok', 'suppliers', 'stokMenipis', 'barangKritis'));
    })->name('staff.dashboard');

    Route::get('/data-barang', [WebBarangController::class, 'index'])->name('staff.data-barang');

    // Barang Masuk
    Route::get('/barang-masuk', [WebBarangController::class, 'barangMasuk'])->name('staff.barang-masuk');
    Route::post('/barang-masuk/store', [WebBarangController::class, 'storeMasuk'])->name('staff.barang-masuk.store');

    // Barang Keluar
    Route::get('/barang-keluar', [WebBarangController::class, 'barangKeluar'])->name('staff.barang-keluar');
    Route::post('/barang-keluar/store', [WebBarangController::class, 'storeKeluar'])->name('staff.barang-keluar.store');
});

require __DIR__.'/auth.php';