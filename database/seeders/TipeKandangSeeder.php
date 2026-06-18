<?php
namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Jabatan;
use Illuminate\Support\Facades\DB;

class TipeKandangSeeder extends Seeder {
    public function run(): void {
        DB::table('tipe_kandangs')->insert([
    ['nama_tipe' => 'VIP', 'harga' => 150000],
    ['nama_tipe' => 'Standar', 'harga' => 75000],
]);
    }
}