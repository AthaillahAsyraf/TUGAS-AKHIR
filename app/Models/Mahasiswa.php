<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswas';

    protected $fillable = [
        'nim',
        'nama',
        'angkatan',
        'lokasi_id',
        'status', // proses | selesai
    ];

    /**
     * ======================
     * RELATIONSHIP
     * ======================
     */

    // Lokasi KP
    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class);
    }

    // Progress BAB (bab 1 - laporan lengkap)
    public function progressBabs()
    {
        return $this->hasMany(ProgressBab::class);
    }

    // Seminar KP
    public function seminar()
    {
        return $this->hasOne(Seminar::class);
    }

    /**
     * ======================
     * HELPER / SCOPE
     * ======================
     */

    // Ambil progress BAB tertentu
    public function bab($bab)
    {
        return $this->progressBabs()->where('bab', $bab)->first();
    }

    // Scope mahasiswa aktif
    public function scopeProses($query)
    {
        return $query->where('status', 'proses');
    }

    // Scope mahasiswa selesai
    public function scopeSelesai($query)
    {
        return $query->where('status', 'selesai');
    }
}
