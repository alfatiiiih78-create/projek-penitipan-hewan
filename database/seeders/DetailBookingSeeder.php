<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DetailBookingSeeder extends Seeder
{
    public function run(): void
    {
        // Nonaktifkan foreign key agar truncate berhasil
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('bookings')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        DB::table('bookings')->insert([
            [
                'hewan_id' => 1,           // ID Hewan yang dibooking
                'tgl_booking' => '2026-06-20',
                'status' => 'Diterima',    // Status: Pending, Diterima, Selesai
                'keterangan' => 'Booking untuk grooming rutin'
            ],
            [
                'hewan_id' => 2,
                'tgl_booking' => '2026-06-22',
                'status' => 'Pending',
                'keterangan' => 'Penitipan harian'
            ],
            [
                'hewan_id' => 1,
                'tgl_booking' => '2026-06-25',
                'status' => 'Diterima',
                'keterangan' => 'Vaksinasi lengkap'
            ]
        ]);
    }
}