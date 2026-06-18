<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JenisLayananSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan nama tabelnya adalah 'jenis_layanans' (atau sesuai tabel di database Anda)
        DB::table('jenis_layanans')->truncate();

        DB::table('jenis_layanans')->insert([
            ['nama_layanan' => 'Grooming', 'deskripsi' => 'Mandi dan potong bulu'],
            ['nama_layanan' => 'Vaksin', 'deskripsi' => 'Pemberian vaksin rutin'],
            ['nama_layanan' => 'Check-up', 'deskripsi' => 'Pemeriksaan kesehatan dasar'],
            ['nama_layanan' => 'Penitipan Harian', 'deskripsi' => 'Penitipan untuk durasi 1 hari'],
        ]);
    }
}