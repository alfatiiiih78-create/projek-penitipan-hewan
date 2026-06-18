<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    // Mengizinkan kolom-kolom ini untuk diisi (Mass Assignment)
    protected $fillable = [
        'hewan_id', 
        'tgl_booking', 
        'status', 
        'keterangan'
    ];

    // Relasi: Setiap Booking pasti punya satu Hewan
    public function hewan(): BelongsTo
    {
        return $this->belongsTo(Hewan::class);
    }

    // Relasi: Satu Booking bisa punya banyak Detail (Layanan)
    public function details()
    {
        return $this->hasMany(DetailBooking::class);
    }
}