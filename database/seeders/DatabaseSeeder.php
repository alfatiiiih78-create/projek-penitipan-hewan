<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Matikan pengecekan Foreign Key agar bisa truncate tabel yang berelasi
        Schema::disableForeignKeyConstraints();

        $this->call([
            RolePermissionSeeder::class, // Tambahkan ini di paling atas
            UserSeeder::class,
            KategoriHewanSeeder::class,
            TipeKandangSeeder::class,
            JenisLayananSeeder::class,
            HewanSeeder::class,
            BookingSeeder::class,
            DetailBookingSeeder::class,
        ]);

        // Aktifkan kembali pengecekan Foreign Key
        Schema::enableForeignKeyConstraints();
    }
}