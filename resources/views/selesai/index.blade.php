@extends('layouts.admin')
@section('title','Selesai')

@section('content')
<h3 class="mb-4 fw-bold text-primary">Mahasiswa Selesai KP</h3>

<div class="card p-3 shadow-sm rounded-4">
    <table class="table table-bordered align-middle">
        <thead>
            <tr>
                <th>Mahasiswa</th>
                <th>Tanggal Selesai</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($selesais as $s)
            <tr>
                <td>
                    <b>{{ $s->mahasiswa->nama }}</b><br>
                    <small class="text-muted">{{ $s->mahasiswa->nim }}</small>
                </td>
                <td>{{ $s->tanggal_selesai ?? '-' }}</td>
                <td>{{ $s->keterangan ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center text-muted">Belum ada mahasiswa selesai</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
