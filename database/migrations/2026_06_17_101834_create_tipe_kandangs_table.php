<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah nama tabel dari 'jabatans' menjadi 'tipe_kandangs'
        Schema::create('tipe_kandangs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tipe'); // Contoh: VIP, Standar, Luxury
            $table->decimal('harga', 10, 2); // Menambah kolom harga
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tipe_kandangs');
    }
};