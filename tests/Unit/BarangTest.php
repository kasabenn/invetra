<?php

namespace Tests\Unit;

use App\Models\Barang;
use PHPUnit\Framework\TestCase;

class BarangTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_barang_has_attributes(): void
    {
        $barang = new Barang([
            'nama_barang' => 'Laptop ASUS',
            'stok' => 10,
            'harga' => 15000000
        ]);

        $this->assertEquals('Laptop ASUS', $barang->nama_barang);
        $this->assertEquals(10, $barang->stok);
        $this->assertEquals(15000000, $barang->harga);
    }
}
