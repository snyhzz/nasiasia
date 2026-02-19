<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin default
        User::create([
            'name' => 'Admin NASIASIA',
            'email' => 'admin@nasiasia.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone' => '081234567890',
            'address' => 'Jl. Asia Afrika No. 8, Bandung',
            'city' => 'Bandung',
            'is_active' => true,
        ]);

        // Customer dummy 1
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '082345678901',
            'address' => 'Jl. Dipatiukur No. 10, Bandung',
            'city' => 'Bandung',
            'is_active' => true,
        ]);

        // Customer dummy 2
        User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '083456789012',
            'address' => 'Jl. Dago No. 25, Bandung',
            'city' => 'Bandung',
            'is_active' => true,
        ]);

        // Customer dummy 3
        User::create([
            'name' => 'Andi Wijaya',
            'email' => 'andi@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '084567890123',
            'address' => 'Jl. Setiabudhi No. 30, Bandung',
            'city' => 'Bandung',
            'is_active' => true,
        ]);

        // Customer dummy 4
        User::create([
            'name' => 'Rina Melati',
            'email' => 'rina@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '085678901234',
            'address' => 'Jl. Cihampelas No. 45, Bandung',
            'city' => 'Bandung',
            'is_active' => true,
        ]);

        // Driver dummy akan di-seed di DriverSeeder
    }
}
