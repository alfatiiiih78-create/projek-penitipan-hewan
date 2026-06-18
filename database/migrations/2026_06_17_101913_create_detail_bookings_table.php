<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('detail_bookings', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel bookings
            $table->foreignId('booking_id')
                ->constrained('bookings')
                ->cascadeOnDelete();
            
            // Menghubungkan ke tabel jenis_layanans
            $table->foreignId('jenis_layanan_id')
                ->constrained('jenis_layanans')
                ->cascadeOnDelete();
            
            // Status layanan
            $table->enum('status', ['Proses', 'Selesai', 'Batal']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_bookings');
    }
};