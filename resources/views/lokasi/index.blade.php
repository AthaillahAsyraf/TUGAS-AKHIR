@extends('layouts.admin')
@section('title','Lokasi')

@section('content')
<h3 class="mb-4 fw-bold text-primary">Daftar Lokasi Kuliah Praktik</h3>

<div class="card p-3 shadow-sm rounded-4">
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>Nama Lokasi</th>
                <th>Alamat</th>
                <th>Pembimbing Lapangan</th>
                <th>Total Mahasiswa</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($lokasis as $l)
            <tr>
                <td>{{ $l->nama_lokasi }}</td>
                <td>{{ $l->alamat ?? '-' }}</td>
                <td>{{ $l->pembimbing_lapangan ?? '-' }}</td>
                <td><b>{{ $l->mahasiswas_count }}</b></td>
                <td>
                    <a href="{{ route('lokasi.show',$l->id) }}" class="btn btn-sm btn-primary">
                        Lihat Mahasiswa
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
