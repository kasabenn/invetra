<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $table = 'suppliers'; // Pastikan nama tabel sesuai di database

    protected $fillable = [
        'nama_supplier',
        'barang_supply',
        'alamat',
        'telepon',
        'status',
    ];
}