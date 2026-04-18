@extends('layouts.admin')
@section('title','Dashboard')

@section('content')

<h3 class="fw-bold mb-4 text-primary">Dashboard Monitoring Kuliah Praktik</h3>

{{-- KPI --}}
<div class="row g-4">
    <div class="col-md-3">
        <div class="card shadow-sm rounded-4 p-4">
            <small class="text-muted">Total Mahasiswa</small>
            <h2 class="fw-bold">{{ $totalMahasiswa }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm rounded-4 p-4">
            <small class="text-muted">Proses KP</small>
            <h2 class="fw-bold text-warning">{{ $totalProses }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm rounded-4 p-4">
            <small class="text-muted">Seminar</small>
            <h2 class="fw-bold text-info">{{ $totalSeminar }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm rounded-4 p-4">
            <small class="text-muted">Selesai</small>
            <h2 class="fw-bold text-success">{{ $totalSelesai }}</h2>
        </div>
    </div>
</div>

{{-- PROGRESS BAB --}}
<div class="card shadow-sm rounded-4 p-4 mt-5">
    <h5 class="fw-bold mb-3">Distribusi Progress BAB</h5>

    @foreach($babStats as $bab => $jumlah)
        <div class="mb-3">
            <div class="d-flex justify-content-between">
                <span>{{ $bab }}</span>
                <span class="fw-semibold">{{ $jumlah }}</span>
            </div>
            <div class="progress">
                <div class="progress-bar bg-primary" style="width: {{ $totalMahasiswa > 0 ? ($jumlah/$totalMahasiswa*100) : 0 }}%"></div>
            </div>
        </div>
    @endforeach
</div>

{{-- TOP LOKASI --}}
<div class="card shadow-sm rounded-4 p-4 mt-5">
    <h5 class="fw-bold mb-3">Lokasi KP Terbanyak</h5>

    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>Lokasi</th>
                <th>Total Mahasiswa</th>
            </tr>
        </thead>
        <tbody>
            @foreach($topLokasi as $lokasi)
            <tr>
                <td>{{ $lokasi->nama_lokasi }}</td>
                <td class="fw-bold">{{ $lokasi->mahasiswas_count }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
