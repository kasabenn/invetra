<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Barang;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BarangApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test getting list of barang through API.
     */
    public function test_api_can_get_all_barang(): void
    {
        $user = User::factory()->create([
            'username' => 'testuser',
            'role' => 'admin'
        ]);
        
        Barang::create([
            'nama_barang' => 'Test Item',
            'stok' => 5,
            'harga' => 1000
        ]);

        $response = $this->actingAs($user, 'sanctum')
                         ->getJson('/api/barang');

        $response->assertStatus(200)
                 ->assertJsonCount(1);
    }

    /**
     * Test creating barang through API.
     */
    public function test_api_can_create_barang(): void
    {
        $user = User::factory()->create([
            'username' => 'adminuser',
            'role' => 'admin'
        ]);

        $response = $this->actingAs($user, 'sanctum')
                         ->postJson('/api/barang', [
                             'nama_barang' => 'New Product',
                             'stok' => 20,
                             'harga' => 50000
                         ]);

        $response->assertStatus(201)
                 ->assertJsonPath('data.nama_barang', 'New Product');
        
        $this->assertDatabaseHas('barangs', [
            'nama_barang' => 'New Product'
        ]);
    }
}
