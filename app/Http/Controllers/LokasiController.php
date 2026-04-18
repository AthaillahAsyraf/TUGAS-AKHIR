<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use App\Models\Mahasiswa;

class LokasiController extends Controller
{
    public function index()
    {
        $lokasis = Lokasi::withCount('mahasiswas')->latest()->get();
        return view('lokasi.index', compact('lokasis'));
    }

    public function show($id)
    {
        $lokasi = Lokasi::findOrFail($id);
        $mahasiswas = Mahasiswa::where('lokasi_id', $id)->latest()->get();

        return view('lokasi.show', compact('lokasi', 'mahasiswas'));
    }
}
