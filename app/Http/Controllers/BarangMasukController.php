<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use Illuminate\Http\Request;

class BarangMasukController extends Controller
{
    public function index()
    {
        return response()->json(
            BarangMasuk::with('barang')->get()
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required',
            'jumlah' => 'required',
            'tanggal' => 'required'
        ]);

        $barangMasuk = BarangMasuk::create([
            'barang_id' => $request->barang_id,
            'jumlah' => $request->jumlah,
            'tanggal' => $request->tanggal
        ]);

        $barang = Barang::find($request->barang_id);

        $barang->stok += $request->jumlah;
        $barang->save();

        return response()->json([
            'message' => 'Barang masuk berhasil',
            'data' => $barangMasuk
        ], 201);
    }

    public function show(string $id)
    {
        return response()->json(
            BarangMasuk::with('barang')->findOrFail($id)
        );
    }

    public function destroy(string $id)
    {
        BarangMasuk::destroy($id);

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }
}