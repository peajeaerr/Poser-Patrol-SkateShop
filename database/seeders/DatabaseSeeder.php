<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Default
        User::create([
            'name'     => 'Admin Poser Patrol',
            'email'    => 'admin@poserpatrol.com',
            'password' => Hash::make('password123'),
            'role'     => 'admin',
        ]);

        // 2. Akun Customer Default
        User::create([
            'name'     => 'Customer Poser',
            'email'    => 'customer@gmail.com',
            'password' => Hash::make('password123'),
            'role'     => 'customer',
        ]);

        // 3. Sample Produk Awal
        Product::create([
            'name'        => 'Deck Baker Logo Red 8.0 Inch',
            'brand'       => 'Baker Skateboard',
            'price'       => 850000,
            'stock'       => 10,
            'description' => 'Original deck Baker Skateboard 7-ply Canadian Maple wood. Ukuran 8.0 inch cocok untuk street & park.',
            'image'       => null,
        ]);

        Product::create([
            'name'        => 'Trucks Independent Stage 11 Hollow 139mm',
            'brand'       => 'Independent',
            'price'       => 950000,
            'stock'       => 5,
            'description' => 'Trucks durable dan ringan dengan hollow kingpin. Pas untuk deck ukuran 7.75 - 8.25 inch.',
            'image'       => null,
        ]);

        Product::create([
            'name'        => 'Roda Spitfire Formula Four Conical Full 52mm',
            'brand'       => 'Spitfire Wheels',
            'price'       => 650000,
            'stock'       => 2,
            'description' => 'Urethane formula premium 99d, tahan flatspot untuk trik meluncur di beton kasar.',
            'image'       => null,
        ]);
    }
}