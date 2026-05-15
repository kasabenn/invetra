<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    use HasFactory;

    // Tambahkan baris ini agar data bisa disimpan lewat Controller
    protected $fillable = [
        'barang_id',
        'nama_barang',
        'jumlah',
        'tanggal',
        'supplier'
    ];
    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}