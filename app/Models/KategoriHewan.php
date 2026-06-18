<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriHewan extends Model
{
    protected $table = 'kategori_hewans';
    protected $fillable = ['nama_hewans'];

    public function hewans()
    {
        return $this->hasMany(Hewan::class);
    }

}