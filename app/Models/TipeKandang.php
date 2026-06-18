<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipeKandang extends Model
{
    protected $table = 'tipe_kandangs'; // Memberitahu Laravel nama tabelnya
    protected $fillable = ['nama_tipe', 'harga'];
}