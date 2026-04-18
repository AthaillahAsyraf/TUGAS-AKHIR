@extends('layouts.admin')
@section('title','Detail Lokasi')

@section('content')
<h3 class="mb-2 fw-bold text-primary">{{ $lokasi->nama_lokasi }}</h3>
<p class="text-muted mb-4">
    Alamat: {{ $lokasi->alamat ?? '-' }} <br>
    Pembimbing Lapangan: {{ $lokasi->pembimbing_lapangan ?? '-' }}
</p>

<div class="card p-3 shadow-sm rounded-4">
    <h5 class="fw-bold mb-3">Mahasiswa di Lokasi Ini</h5>

    <table class="table table-bordered align-middle">
        <thead>
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mahasiswas as $m)
            <tr>
                <td>{{ $m->nim }}</td>
                <td>{{ $m->nama }}</td>
                <td>
                    <span class="badge bg-info">{{ strtoupper($m->status) }}</span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center text-muted">Belum ada mahasiswa</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
