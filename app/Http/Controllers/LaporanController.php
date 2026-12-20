<?php

namespace App\Http\Controllers;

use App\Models\Kebiasaan;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    public function create($id)
    {
        $kebiasaan = Kebiasaan::findOrFail($id);

        if (
            now()->format('H:i:s')
            > $kebiasaan->jam_tenggat
        )
        {
            return redirect('/dashboard-siswa')
                ->with(
                    'error',
                    'Waktu pelaporan untuk kegiatan ini sudah berakhir.'
                );
        }

        return view(
            'laporan.create',
            compact('kebiasaan')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kebiasaan' => 'required',
            'aktivitas' => 'required',
            'foto_bukti' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $kebiasaan = Kebiasaan::findOrFail(
            $request->id_kebiasaan
        );

        if (
            now()->format('H:i:s')
            > $kebiasaan->jam_tenggat
        )
        {
            return back()->with(
                'error',
                'Waktu pelaporan sudah berakhir.'
            );
        }

        $path = $request->file('foto_bukti')
                ->store('bukti', 'public');

        $cekLaporan = Laporan::where('id_siswa', session('id_siswa'))
                ->where('id_kebiasaan', $request->id_kebiasaan)
                ->whereDate('jam_lapor', today())
                ->first();

        if (
            $cekLaporan &&
            $cekLaporan->status_verifikasi != 'Perlu Perbaikan'
        )
        {
            return back()->with(
                'error',
                'Kegiatan ini sudah dilaporkan hari ini.'
            );
        }

        if (
            $cekLaporan &&
            $cekLaporan->status_verifikasi == 'Perlu Perbaikan'
        )
        {
            $cekLaporan->update([
                'deskripsi' => $request->deskripsi,
                'foto_bukti' => $path,
                'jam_lapor' => now(),
                'status_verifikasi' => 'Menunggu Verifikasi',
                'catatan_guru' => null
            ]);

            return redirect('/dashboard-siswa')
                 ->with('success', 'Laporan berhasil dikirim.');
        }

        Laporan::create([
            'id_siswa' => session('id_siswa'),
            'id_kebiasaan' => $request->id_kebiasaan,
            'aktivitas' => $request->aktivitas,
            'foto_bukti' => $path,
            'jam_lapor' => now(),
            'status_verifikasi' => 'Menunggu Verifikasi'
        ]);

        return redirect('/dashboard-siswa')
        ->with('success', 'Laporan berhasil dikirim.');
        }

    public function edit($id)
    {
        $laporan = Laporan::with('kebiasaan')
    ->findOrFail($id);

        return view(
            'laporan.edit',
            compact('laporan')
        );
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'aktivitas' => 'required',
            'foto_bukti' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $laporan = Laporan::findOrFail($id);

        if (
            $laporan->foto_bukti &&
            Storage::disk('public')->exists($laporan->foto_bukti)
        )
        {
            Storage::disk('public')
                ->delete($laporan->foto_bukti);
        }

        $path = $request->file('foto_bukti')
            ->store('bukti', 'public');

        $laporan->update([
            'aktivitas' => $request->aktivitas,
            'foto_bukti' => $path,
            'jam_lapor' => now(),
            'status_verifikasi' => 'Menunggu Verifikasi',
            'catatan_guru' => null
        ]);
        return redirect('/dashboard-siswa')
        ->with('success', 'Perbaikan laporan berhasil dikirim.');
        }

}