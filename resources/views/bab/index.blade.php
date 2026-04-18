@extends('layouts.admin')
@section('title','Monitoring BAB')

@section('content')
<h3 class="mb-4 fw-bold text-primary">Monitoring Progress BAB</h3>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="d-flex gap-3 mb-3">
    <form method="GET" class="d-flex gap-2">
        <select name="bab" class="form-select">
            <option value="">-- Semua BAB --</option>
            @foreach($listBab as $bab)
                <option value="{{ $bab }}" {{ $filterBab == $bab ? 'selected' : '' }}>
                    {{ $bab }}
                </option>
            @endforeach
        </select>
        <button class="btn btn-primary">Filter</button>
    </form>
</div>

<div class="card p-3 shadow-sm rounded-4">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>Mahasiswa</th>
                <th>Progress BAB</th>
                <th>Status</th>
                <th>Tanggal Update</th>
                <th>Catatan</th>
                <th width="140">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($progress as $p)
            <tr>
                <td>
                    <b>{{ $p->mahasiswa->nama }}</b><br>
                    <small class="text-muted">{{ $p->mahasiswa->nim }}</small>
                </td>

                <td>
                    <form method="POST" action="{{ route('bab.update', $p->id) }}">
                        @csrf
                        <select name="bab" class="form-select form-select-sm">
                            @foreach($listBab as $bab)
                                <option value="{{ $bab }}" {{ $p->bab == $bab ? 'selected' : '' }}>
                                    {{ $bab }}
                                </option>
                            @endforeach
                        </select>
                </td>

                <td>
                        <select name="status" class="form-select form-select-sm">
                            <option value="proses" {{ $p->status == 'proses' ? 'selected' : '' }}>PROSES</option>
                            <option value="selesai" {{ $p->status == 'selesai' ? 'selected' : '' }}>SELESAI</option>
                        </select>
                </td>

                <td>
                    <small class="text-muted">{{ $p->tanggal_update ?? '-' }}</small>
                </td>

                <td>
                        <input type="text" name="catatan" value="{{ $p->catatan }}" class="form-control form-control-sm" placeholder="Catatan...">
                </td>

                <td>
                        <button class="btn btn-success btn-sm w-100">Update</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center text-muted">Belum ada data progress BAB</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
