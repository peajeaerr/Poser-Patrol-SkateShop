<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@poserpatrol.com'],
            ['name' => 'Admin Poser Patrol', 'password' => Hash::make('password123'), 'role' => 'admin']
        );

        $customer = User::updateOrCreate(
            ['email' => 'customer@gmail.com'],
            ['name' => 'Customer Poser', 'password' => Hash::make('password123'), 'role' => 'customer', 'phone' => '081200000001']
        );

        // Alamat contoh untuk akun demo (agar fitur alamat tersimpan langsung terlihat)
        \App\Models\Address::updateOrCreate(
            ['user_id' => $customer->id, 'label' => 'Rumah'],
            ['recipient' => 'Customer Poser', 'phone' => '081200000001', 'city' => 'surabaya',
             'address' => 'Jl. Contoh No. 10, Kecamatan Contoh', 'postal_code' => '60111', 'is_default' => true]
        );

        $this->call(ProductSeeder::class);
    }
}
