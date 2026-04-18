<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Selesai extends Model
{
    use HasFactory;

    protected $fillable = ['mahasiswa_id','tanggal_selesai','keterangan'];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }
}
