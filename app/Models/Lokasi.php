<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
    use HasFactory;

    protected $fillable = ['nama_lokasi','alamat','pembimbing_lapangan'];

    public function mahasiswas()
    {
        return $this->hasMany(Mahasiswa::class);
    }
}
