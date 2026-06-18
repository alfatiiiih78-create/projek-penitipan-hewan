<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder 
{
    public function run(): void
    {
        // 1. Buat/Update User Admin 1
        $admin1 = User::updateOrCreate([
            'email' => 'admin1@gmail.com'
        ], [
            'name' => 'Admin Satu',
            'password' => Hash::make('password'),
        ]);
        $admin1->assignRole('admin');

        // 2. Buat/Update User Admin 2
        $admin2 = User::updateOrCreate([
            'email' => 'admin2@gmail.com'
        ], [
            'name' => 'Admin Dua',
            'password' => Hash::make('password'),
        ]);
        $admin2->assignRole('admin');

        // 3. Buat/Update User Admin 3
        $admin3 = User::updateOrCreate([
            'email' => 'admin3@gmail.com'
        ], [
            'name' => 'Admin Tiga',
            'password' => Hash::make('password'),
        ]);
        $admin3->assignRole('admin');

        // 4. Buat User Biasa (Untuk Test RBAC)
        $pateh = User::updateOrCreate([
            'email' => 'pateh@gmail.com'
        ], [
            'name' => 'Upateh',
            'password' => Hash::make('password'),
        ]);
        $pateh->assignRole('user');
    }
}