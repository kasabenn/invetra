<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil UserSeeder yang sudah kita buat tadi
        $this->call([
            UserSeeder::class,
        ]);
        
        // JANGAN pakai User::factory()->create() bawaan kalau belum update Factory-nya
    }
}