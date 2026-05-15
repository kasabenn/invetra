<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Admin Invetra',
            'username' => 'adminven',
            'email' => 'admin@invetra.com',
            'password' => \Illuminate\Support\Facades\Hash::make('12345'),
            'role' => 'admin',
        ]);

        \App\Models\User::create([
            'name' => 'Staff Invetra',
            'username' => 'staffven',
            'email' => 'staff@invetra.com',
            'password' => \Illuminate\Support\Facades\Hash::make('54321'),
            'role' => 'staff',
        ]);
    }
}