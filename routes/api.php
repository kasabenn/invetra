<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('barang', BarangController::class);
    Route::apiResource('supplier', SupplierController::class);
    Route::apiResource('barangmasuk', BarangMasukController::class);
    Route::apiResource('barangkeluar', BarangKeluarController::class);

    Route::get('/laporan/stok', function () {
        return Barang::all();
    });

    Route::get('/laporan/barangmasuk', function () {
        return BarangMasuk::with('barang')->get();
    });

    Route::get('/laporan/barangkeluar', function () {
        return BarangKeluar::with('barang')->get();
    });

});