<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailBooking extends Model
{
    // Mengizinkan kolom untuk diisi
    protected $fillable = [
        'booking_id', 
        'jenis_layanan_id', 
        'status',
        'catatan_tambahan'
    ];

    // Relasi: Detail ini milik satu booking utama
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    // Relasi: Detail ini merujuk ke satu jenis layanan
    public function jenisLayanan(): BelongsTo
    {
        return $this->belongsTo(JenisLayanan::class);
    }
}