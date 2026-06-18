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
        Schema::create('hewans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('kategori_hewan_id')->constrained('kategori_hewans')->cascadeOnDelete();
            // Sudah diperbaiki: tipe_kandang_id (tanpa 's' di tengah)
            $table->foreignId('tipe_kandang_id')->constrained('tipe_kandangs')->cascadeOnDelete();
            $table->string('nama_hewan');
            $table->string('jenis_hewan');
            $table->string('ras');
            $table->integer('umur');
            $table->string('alamat_pemilik')->nullable();
            $table->string('hp_pemilik')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hewans');
    }
};