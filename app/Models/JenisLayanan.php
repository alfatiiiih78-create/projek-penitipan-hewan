<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisLayanan extends Model
{
    // Mengizinkan kolom untuk diisi
    protected $fillable = [
        'nama_layanan', 
        'deskripsi'
    ];

    // Relasi: Satu jenis layanan bisa ada di banyak detail booking
    public function detailBookings(): HasMany
    {
        return $this->hasMany(DetailBooking::class);
    }
}