<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangKeluar extends Model
{
    protected $fillable = [
        'barang_id',
        'jumlah',
        'penerima',
        'tanggal'
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}