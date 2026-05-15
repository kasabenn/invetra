<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    // Tampil Halaman Tabel Supplier
    public function index()
    {
        $suppliers = Supplier::all(); // Ambil semua data dari database
        return view('supplier.index', compact('suppliers'));
    }

    // Tampil Halaman Form Tambah
    public function create()
    {
        return view('supplier.create');
    }

    // Simpan Data dari Form ke Database
    public function store(Request $request)
    {
        $request->validate([
            'nama_supplier' => 'required',
            'barang_supply' => 'required',
            'alamat'        => 'required',
            'telepon'       => 'required',
            'status'        => 'required'
        ]);

        Supplier::create([
            'nama_supplier' => $request->nama_supplier,
            'barang_supply' => $request->barang_supply,
            'alamat'        => $request->alamat,
            'telepon'       => $request->telepon,
            'status'        => $request->status,
        ]);

        return redirect()->route('admin.supplier.index')->with('success', 'Supplier berhasil ditambahkan!');
    }

    // Hapus Data
    public function destroy(string $id)
    {
        Supplier::destroy($id);
        return redirect()->route('admin.supplier.index');
    }
}