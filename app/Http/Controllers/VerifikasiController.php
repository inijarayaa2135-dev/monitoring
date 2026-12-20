<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;

class VerifikasiController extends Controller
{
    public function index()
    {
        $laporan = Laporan::with(['siswa', 'kebiasaan'])
            ->whereDate('jam_lapor', today())
            ->where('status_verifikasi', 'Menunggu Verifikasi')
            ->latest()
            ->get();

        return view('verifikasi.index', compact('laporan'));
    }

        public function show($id)
    {
        $laporan = Laporan::with(
            ['siswa', 'kebiasaan']
        )->findOrFail($id);

        return view(
            'verifikasi.show',
            compact('laporan')
        );
    }

    public function verifikasi($id)
    {
        $laporan = Laporan::findOrFail($id);

        $laporan->update([
            'status_verifikasi' => 'Terverifikasi',
            'tanggal_verifikasi' => now()
        ]);

        return redirect('/verifikasi');
    }

    public function perbaikan(Request $request, $id)
    {
        $laporan = Laporan::findOrFail($id);

        $laporan->update([
            'status_verifikasi' => 'Perlu Perbaikan',
            'catatan_guru' => $request->catatan_guru,
            'tanggal_verifikasi' => now()
        ]);

        return redirect('/verifikasi');
    }
}