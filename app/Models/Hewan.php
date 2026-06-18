<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hewan extends Model
{
    // Nama tabel di database
    protected $table = 'hewans';

    // Kolom yang bisa diisi (Mass Assignment)
    protected $fillable = [
        'user_id',          // ID pemilik (Customer)
        'nama_hewan',       // Nama hewan
        'jenis_hewan',      // Kucing/Anjing/dll
        'ras',              // Ras hewan
        'kategori_hewan_id',// Referensi ke kategori (sebelumnya divisi)
        'tipe_kandang_id',  // Referensi ke tipe kandang (sebelumnya jabatan)
        'umur',             // Umur hewan
        'hp_pemilik',       // Kontak pemilik
        'alamat_pemilik',   // Alamat pemilik
        'foto'              // Foto hewan
    ];
    
    // Relasi ke User (Pemilik)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Kategori Hewan (sebelumnya Divisi)
    public function kategoriHewan()
    {
        return $this->belongsTo(KategoriHewan::class, 'kategori_hewan_id');
    }

    // Relasi ke Tipe Kandang (sebelumnya Jabatan)
    public function tipeKandang()
    {
        return $this->belongsTo(TipeKandang::class, 'tipe_kandang_id');
    }
    
    // Relasi ke Booking (sebelumnya Trainings)
    public function bookings()
    {
        // Relasi many-to-many jika satu hewan bisa punya banyak riwayat booking/layanan
        return $this->belongsToMany(Booking::class, 'hewan_booking')
                    ->withPivot('status')
                    ->withTimestamps();
    }
}