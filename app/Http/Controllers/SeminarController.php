<?php

namespace App\Http\Controllers;

use App\Models\Seminar;
use App\Models\Selesai;
use Illuminate\Http\Request;

class SeminarController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'proses'); // default proses

        $seminars = Seminar::with('mahasiswa')
            ->where('status', $status)
            ->latest()
            ->get();

        return view('seminar.index', compact('seminars', 'status'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'nullable|date',
            'ruangan' => 'nullable|string|max:255',
            'status' => 'required|in:proses,selesai',
        ]);

        $seminar = Seminar::with('mahasiswa')->findOrFail($id);

        $seminar->update([
            'tanggal' => $request->tanggal,
            'ruangan' => $request->ruangan,
            'status' => $request->status,
        ]);

        // kalau status selesai → masukkan ke tabel selesai
        if ($request->status === 'selesai') {

            Selesai::firstOrCreate(
                ['mahasiswa_id' => $seminar->mahasiswa_id],
                [
                    'tanggal_selesai' => now()->toDateString(),
                    'keterangan' => 'Selesai setelah seminar',
                ]
            );

            // update status mahasiswa juga
            $seminar->mahasiswa->update([
                'status' => 'selesai'
            ]);
        }

        return back()->with('success', 'Data seminar berhasil diupdate!');
    }
}
