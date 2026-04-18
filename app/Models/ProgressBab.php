<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgressBab extends Model
{
    use HasFactory;

    protected $fillable = ['mahasiswa_id','bab','status','tanggal_update','catatan'];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }
}
