<?php

namespace App\Http\Controllers;

use App\Models\ProgressBab;
use Illuminate\Http\Request;

class BabController extends Controller
{
    public function index(Request $request)
    {
        $filterBab = $request->get('bab');

        $query = ProgressBab::with('mahasiswa')->latest();

        if ($filterBab) {
            $query->where('bab', $filterBab);
        }

        $progress = $query->get();

        $listBab = ['BAB I','BAB II','BAB III','BAB IV','BAB V','LAPORAN LENGKAP'];

        return view('bab.index', compact('progress','listBab','filterBab'));
    }

    public function update(Request $request, $id)
    {
        $listBab = ['BAB I','BAB II','BAB III','BAB IV','BAB V','LAPORAN LENGKAP'];

        $request->validate([
            'bab' => 'required|in:' . implode(',', $listBab),
            'status' => 'required|in:proses,selesai',
            'catatan' => 'nullable|string',
        ]);

        $progress = ProgressBab::findOrFail($id);

        $progress->update([
            'bab' => $request->bab,
            'status' => $request->status,
            'catatan' => $request->catatan,
            'tanggal_update' => now()->toDateString(),
        ]);

        return back()->with('success', 'Progress BAB berhasil diupdate!');
    }
}
