@extends('layouts.admin')
@section('title','Seminar')

@section('content')
<h3 class="mb-4 fw-bold text-primary">Monitoring Seminar</h3>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="d-flex gap-2 mb-3">
    <a href="{{ route('seminar.index', ['status' => 'proses']) }}"
       class="btn {{ $status == 'proses' ? 'btn-primary' : 'btn-outline-primary' }}">
        Proses
    </a>

    <a href="{{ route('seminar.index', ['status' => 'selesai']) }}"
       class="btn {{ $status == 'selesai' ? 'btn-success' : 'btn-outline-success' }}">
        Selesai
    </a>
</div>

<div class="card p-3 shadow-sm rounded-4">
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>Mahasiswa</th>
                <th width="180">Tanggal</th>
                <th width="180">Ruangan</th>
                <th width="140">Status</th>
                <th width="120">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($seminars as $s)
            <tr>
                <td>
                    <b>{{ $s->mahasiswa->nama }}</b><br>
                    <small class="text-muted">{{ $s->mahasiswa->nim }}</small>
                </td>

                <form method="POST" action="{{ route('seminar.update', $s->id) }}">
                    @csrf

                    <td>
                        <input type="date" name="tanggal" value="{{ $s->tanggal }}" class="form-control form-control-sm">
                    </td>

                    <td>
                        <input type="text" name="ruangan" value="{{ $s->ruangan }}" class="form-control form-control-sm" placeholder="Ruangan...">
                    </td>

                    <td>
                        <select name="status" class="form-select form-select-sm">
                            <option value="proses" {{ $s->status == 'proses' ? 'selected' : '' }}>PROSES</option>
                            <option value="selesai" {{ $s->status == 'selesai' ? 'selected' : '' }}>SELESAI</option>
                        </select>
                    </td>

                    <td>
                        <button class="btn btn-success btn-sm w-100">Update</button>
                    </td>
                </form>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center text-muted">
                    Belum ada data seminar ({{ strtoupper($status) }})
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
