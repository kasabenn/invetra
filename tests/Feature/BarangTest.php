<?php

namespace Tests\Feature;

use Tests\TestCase;

class BarangTest extends TestCase
{
    public function test_barang_without_login()
    {
        $response = $this->get('/api/barang');

        $response->assertRedirect('/login');
    }
}