<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HewanSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('hewans')->insert([
            [
                'user_id' => 1,
                'nama_hewan' => 'Luna',
                'jenis_hewan' => 'Kucing',
                'ras' => 'Persia',
                'kategori_hewan_id' => 1,
                'tipe_kandang_id' => 1,
                'umur' => 2,
                'hp_pemilik' => '081234567890',
                'alamat_pemilik' => 'Jakarta Selatan',
                'foto' => null
            ],
            [
                'user_id' => 2,
                'nama_hewan' => 'Buddy',
                'jenis_hewan' => 'Anjing',
                'ras' => 'Golden Retriever',
                'kategori_hewan_id' => 1,
                'tipe_kandang_id' => 2,
                'umur' => 3,
                'hp_pemilik' => '081298765432',
                'alamat_pemilik' => 'Bandung',
                'foto' => null
            ]
        ]);
    }
}