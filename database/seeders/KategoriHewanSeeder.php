<?php
namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Divisi;
use Illuminate\Support\Facades\DB;

class KategoriHewanSeeder extends Seeder {
    public function run(): void {
        DB::table('kategori_hewans')->insert([
    ['nama_kategori' => 'Kucing'],
    ['nama_kategori' => 'Anjing'],
    ['nama_kategori' => 'Lainnya'],
        ]);
    }
}