<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Tambahkan ini untuk keamanan

class WebBarangController extends Controller
{
    // Menampilkan Halaman Data Barang (Staff)
    public function index() {
        $barangs = Barang::all();
        return view('staff.data-barang', compact('barangs'));
    }

    // Menampilkan Halaman Barang Masuk
    public function barangMasuk() {
        $listBarang = Barang::all(); 
        
        // Menggunakan join agar kategori barang muncul di tabel riwayat
        $riwayat = BarangMasuk::leftJoin('barangs', 'barang_masuks.barang_id', '=', 'barangs.id')
            ->select('barang_masuks.*', 'barangs.kategori as kategori_barang')
            ->orderBy('barang_masuks.created_at', 'desc')
            ->get();

        return view('staff.barang-masuk', compact('riwayat', 'listBarang'));
    }

    // Proses Simpan Data & Update Stok Otomatis
    public function storeMasuk(Request $request) {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|numeric|min:1',
            'tanggal' => 'required|date',
            'supplier' => 'nullable',
        ]);

        $barang = Barang::find($request->barang_id);
        
        if ($barang) {
            // Update stok di tabel barangs
            $barang->increment('stok', $request->jumlah); 

            // Simpan ke riwayat barang masuk
            BarangMasuk::create([
                'barang_id'   => $request->barang_id,
                'nama_barang' => $barang->nama_barang,
                'jumlah'      => $request->jumlah,
                'tanggal'     => $request->tanggal,
                'supplier'    => $request->supplier ?? 'Umum',
            ]);

            return redirect()->back()->with('success', 'Stok barang berhasil diperbarui!');
        }
        
        return redirect()->back()->with('error', 'Data barang tidak ditemukan!');
    }

    // Menampilkan Halaman Barang Keluar
    public function barangKeluar() {
        $listBarang = Barang::all();
        $riwayat = \App\Models\BarangKeluar::with('barang')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('staff.barang-keluar', compact('riwayat', 'listBarang'));
    }

    // Proses Simpan Barang Keluar & Update Stok
    public function storeKeluar(Request $request) {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|numeric|min:1',
            'tanggal' => 'required|date',
            'penerima' => 'nullable',
        ]);

        $barang = Barang::find($request->barang_id);
        
        if ($barang) {
            if ($barang->stok < $request->jumlah) {
                return redirect()->back()->with('error', 'Stok tidak mencukupi!');
            }

            // Update stok
            $barang->decrement('stok', $request->jumlah); 

            // Simpan ke riwayat
            \App\Models\BarangKeluar::create([
                'barang_id' => $request->barang_id,
                'jumlah'    => $request->jumlah,
                'tanggal'   => $request->tanggal,
                'penerima'  => $request->penerima ?? 'Internal',
            ]);

            return redirect()->back()->with('success', 'Transaksi barang keluar berhasil!');
        }
        
        return redirect()->back()->with('error', 'Data barang tidak ditemukan!');
    }

    // [ADMIN] Menampilkan Form Tambah Barang Baru
    public function create() {
        return view('admin.tambah-barang');
    }

    // [ADMIN] Simpan Data Barang Baru
    public function store(Request $request) {
        $request->validate([
            'nama_barang' => 'required',
            'kategori' => 'required',
            'stok' => 'required|numeric|min:0',
            'harga' => 'required|numeric|min:0',
        ]);

        Barang::create($request->all());

        return redirect()->route('admin.barang.index')->with('success', 'Barang baru berhasil ditambahkan!');
    }
}