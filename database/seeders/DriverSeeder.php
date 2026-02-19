<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Driver;

class DriverSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Driver 1
        $driver1 = User::create([
            'name' => 'Agus Setiawan',
            'email' => 'agus.driver@nasiasia.com',
            'password' => Hash::make('driver123'),
            'role' => 'driver',
            'phone' => '086789012345',
            'address' => 'Jl. Cibaduyut No. 12, Bandung',
            'city' => 'Bandung',
            'is_active' => true,
        ]);

        Driver::create([
            'user_id' => $driver1->id,
            'license_number' => 'B1234ABC',
            'vehicle_type' => 'motor',
            'vehicle_brand' => 'Honda Vario 150',
            'vehicle_number' => 'D 1234 XYZ',
            'vehicle_color' => 'Hitam',
            'status' => 'available',
            'rating' => 4.8,
            'total_deliveries' => 234,
            'current_latitude' => -6.914744,
            'current_longitude' => 107.609810,
            'is_verified' => true,
            'is_active' => true,
        ]);

        // Driver 2
        $driver2 = User::create([
            'name' => 'Dedi Kurniawan',
            'email' => 'dedi.driver@nasiasia.com',
            'password' => Hash::make('driver123'),
            'role' => 'driver',
            'phone' => '087890123456',
            'address' => 'Jl. Soekarno Hatta No. 45, Bandung',
            'city' => 'Bandung',
            'is_active' => true,
        ]);

        Driver::create([
            'user_id' => $driver2->id,
            'license_number' => 'B5678DEF',
            'vehicle_type' => 'motor',
            'vehicle_brand' => 'Yamaha Nmax',
            'vehicle_number' => 'D 5678 ABC',
            'vehicle_color' => 'Merah',
            'status' => 'available',
            'rating' => 4.9,
            'total_deliveries' => 189,
            'current_latitude' => -6.903149,
            'current_longitude' => 107.618698,
            'is_verified' => true,
            'is_active' => true,
        ]);

        // Driver 3
        $driver3 = User::create([
            'name' => 'Eko Prasetyo',
            'email' => 'eko.driver@nasiasia.com',
            'password' => Hash::make('driver123'),
            'role' => 'driver',
            'phone' => '088901234567',
            'address' => 'Jl. Buah Batu No. 78, Bandung',
            'city' => 'Bandung',
            'is_active' => true,
        ]);

        Driver::create([
            'user_id' => $driver3->id,
            'license_number' => 'B9012GHI',
            'vehicle_type' => 'mobil',
            'vehicle_brand' => 'Toyota Avanza',
            'vehicle_number' => 'D 9012 DEF',
            'vehicle_color' => 'Putih',
            'status' => 'offline',
            'rating' => 4.7,
            'total_deliveries' => 145,
            'current_latitude' => null,
            'current_longitude' => null,
            'is_verified' => true,
            'is_active' => true,
        ]);
    }
}
