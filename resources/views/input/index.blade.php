@extends('layouts.admin')
@section('title','Input Data')

@section('content')
<h3 class="mb-4 fw-bold text-primary">Input Data Monitoring KP</h3>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row g-4">
    <div class="col-md-6">
        <div class="card p-4 shadow-sm rounded-4">
            <h5 class="fw-bold mb-3 text-primary">Tambah Lokasi</h5>
            <form method="POST" action="{{ route('input.lokasi.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Lokasi</label>
                    <input type="text" name="nama_lokasi" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <input type="text" name="alamat" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Pembimbing Lapangan</label>
                    <input type="text" name="pembimbing_lapangan" class="form-control">
                </div>
                <button class="btn btn-primary w-100">Simpan Lokasi</button>
            </form>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-4 shadow-sm rounded-4">
            <h5 class="fw-bold mb-3 text-primary">Tambah Mahasiswa</h5>
            <form method="POST" action="{{ route('input.mahasiswa.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">NIM</label>
                    <input type="text" name="nim" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Angkatan</label>
                    <input type="text" name="angkatan" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Lokasi</label>
                    <select name="lokasi_id" class="form-select">
                        <option value="">-- Pilih Lokasi --</option>
                        @foreach($lokasis as $l)
                            <option value="{{ $l->id }}">{{ $l->nama_lokasi }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn btn-success w-100">Simpan Mahasiswa</button>
            </form>
        </div>
    </div>
</div>
@endsection
