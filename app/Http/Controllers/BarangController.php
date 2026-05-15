<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        return response()->json(Barang::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'stok' => 'required',
            'harga' => 'required'
        ]);

        $barang = Barang::create([
            'nama_barang' => $request->nama_barang,
            'stok' => $request->stok,
            'harga' => $request->harga
        ]);

        return response()->json([
            'message' => 'Data berhasil ditambahkan',
            'data' => $barang
        ], 201);
    }

    public function show(string $id)
    {
        return response()->json(Barang::findOrFail($id));
    }

    public function update(Request $request, string $id)
    {
        $barang = Barang::findOrFail($id);

        $barang->update($request->all());

        return response()->json([
            'message' => 'Data berhasil diupdate',
            'data' => $barang
        ]);
    }

    public function destroy(string $id)
    {
        Barang::destroy($id);

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }
}