<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use App\Models\Mahasiswa;
use App\Models\ProgressBab;
use App\Models\Seminar;
use Illuminate\Http\Request;

class InputController extends Controller
{
    public function index()
    {
        $lokasis = Lokasi::latest()->get();
        return view('input.index', compact('lokasis'));
    }

    public function storeLokasi(Request $request)
    {
        $request->validate([
            'nama_lokasi' => 'required',
        ]);

        Lokasi::create($request->all());

        return back()->with('success', 'Lokasi berhasil ditambahkan!');
    }

    public function storeMahasiswa(Request $request)
    {
        $request->validate([
            'nim' => 'required|unique:mahasiswas,nim',
            'nama' => 'required',
            'angkatan' => 'nullable',
            'lokasi_id' => 'nullable|exists:lokasis,id'
        ]);

        // 1) simpan mahasiswa
        $mhs = Mahasiswa::create([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'angkatan' => $request->angkatan,
            'lokasi_id' => $request->lokasi_id,
            'status' => 'proses',
        ]);

        // 2) auto buat progress BAB default
        ProgressBab::create([
            'mahasiswa_id' => $mhs->id,
            'bab' => 'BAB I',
            'status' => 'proses',
            'tanggal_update' => now()->toDateString(),
            'catatan' => null,
        ]);

        // 3) auto buat seminar default
        Seminar::create([
            'mahasiswa_id' => $mhs->id,
            'tanggal' => null,
            'ruangan' => null,
            'status' => 'proses',
        ]);

        return back()->with('success', 'Mahasiswa berhasil ditambahkan + otomatis masuk BAB & Seminar!');
    }
}
