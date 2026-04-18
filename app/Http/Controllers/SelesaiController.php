<?php

namespace App\Http\Controllers;

use App\Models\Selesai;

class SelesaiController extends Controller
{
    public function index()
    {
        $selesais = Selesai::with('mahasiswa')->latest()->get();
        return view('selesai.index', compact('selesais'));
    }
}
