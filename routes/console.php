<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


// Reset / buat akun demo bila login gagal: php artisan admin:reset
Artisan::command('admin:reset {password=password123}', function (string $password) {
    $admin = \App\Models\User::updateOrCreate(
        ['email' => 'admin@poserpatrol.com'],
        ['name' => 'Admin Poser Patrol', 'password' => \Illuminate\Support\Facades\Hash::make($password), 'role' => 'admin']
    );
    \App\Models\User::updateOrCreate(
        ['email' => 'customer@gmail.com'],
        ['name' => 'Customer Poser', 'password' => \Illuminate\Support\Facades\Hash::make($password), 'role' => 'customer']
    );
    $this->info("OK. Login admin: {$admin->email} / {$password}  (total user: " . \App\Models\User::count() . ')');
})->purpose('Buat atau reset akun admin dan customer demo');
