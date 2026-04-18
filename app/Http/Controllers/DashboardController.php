<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Lokasi;

class DashboardController extends Controller
{
    public function index()
    {
        // KPI
        $totalMahasiswa = Mahasiswa::count();
        $totalProses = Mahasiswa::where('status', 'proses')->count();
        $totalSeminar = Mahasiswa::where('status', 'seminar')->count();
        $totalSelesai = Mahasiswa::where('status', 'selesai')->count();

        // BAB Distribution
        $babStats = [
            'BAB I' => Mahasiswa::whereHas('progressBabs', fn($q) => $q->where('bab', 'BAB I'))->count(),
            'BAB II' => Mahasiswa::whereHas('progressBabs', fn($q) => $q->where('bab', 'BAB II'))->count(),
            'BAB III' => Mahasiswa::whereHas('progressBabs', fn($q) => $q->where('bab', 'BAB III'))->count(),
            'BAB IV' => Mahasiswa::whereHas('progressBabs', fn($q) => $q->where('bab', 'BAB IV'))->count(),
            'BAB V' => Mahasiswa::whereHas('progressBabs', fn($q) => $q->where('bab', 'BAB V'))->count(),
            'Laporan Lengkap' => Mahasiswa::whereHas('progressBabs', fn($q) => $q->where('bab', 'LAPORAN LENGKAP'))->count(),
        ];

        // Lokasi Terpadat
        $topLokasi = Lokasi::withCount('mahasiswas')
            ->orderByDesc('mahasiswas_count')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalMahasiswa',
            'totalProses',
            'totalSeminar',
            'totalSelesai',
            'babStats',
            'topLokasi'
        ));
    }
}
