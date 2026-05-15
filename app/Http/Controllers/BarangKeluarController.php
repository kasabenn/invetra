<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use Illuminate\Http\Request;

class BarangKeluarController extends Controller
{
    public function index()
    {
        return response()->json(
            BarangKeluar::with('barang')->get()
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required',
            'jumlah' => 'required',
            'tanggal' => 'required'
        ]);

        $barang = Barang::find($request->barang_id);

        if ($barang->stok < $request->jumlah) {
            return response()->json([
                'message' => 'Stok tidak cukup'
            ], 400);
        }

        $barangKeluar = BarangKeluar::create([
            'barang_id' => $request->barang_id,
            'jumlah' => $request->jumlah,
            'tanggal' => $request->tanggal
        ]);

        $barang->stok -= $request->jumlah;
        $barang->save();

        return response()->json([
            'message' => 'Barang keluar berhasil',
            'data' => $barangKeluar
        ], 201);
    }

    public function show(string $id)
    {
        return response()->json(
            BarangKeluar::with('barang')->findOrFail($id)
        );
    }

    public function destroy(string $id)
    {
        BarangKeluar::destroy($id);

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }
}