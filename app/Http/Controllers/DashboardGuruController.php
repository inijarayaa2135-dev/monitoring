<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kebiasaan;
use App\Models\Laporan;
use Illuminate\Support\Facades\DB;

class DashboardGuruController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::count();

        $totalKebiasaan = Kebiasaan::count();

        $laporanHariIni = Laporan::whereDate(
            'jam_lapor',
            today()
        )->count();

        $laporanTerbaru = Laporan::with([
            'siswa',
            'kebiasaan'
        ])
        ->whereDate('jam_lapor', today())
        ->latest()
        ->take(10)
        ->get();

        $menunggu = Laporan::where(
            'status_verifikasi',
            'Menunggu Verifikasi'
        )
        ->whereDate('jam_lapor', today())
        ->count();

        $terverifikasi = Laporan::where(
            'status_verifikasi',
            'Terverifikasi'
        )
        ->whereDate('jam_lapor', today())
        ->count();

        $perluPerbaikan = Laporan::where(
            'status_verifikasi',
            'Perlu Perbaikan'
        )
        ->whereDate('jam_lapor', today())
        ->count();

        $grafikLaporan = [];

        foreach (Kebiasaan::all() as $kebiasaan) {

            $grafikLaporan[] = (object)[
                'nama_kebiasaan' => $kebiasaan->nama_kebiasaan,
                'total' => Laporan::where(
                    'id_kebiasaan',
                    $kebiasaan->id_kebiasaan
                )
                ->whereDate('jam_lapor', today())
                ->count()
            ];
        }

        $grafikJam = [];

        for ($jam = 4; $jam <= 22; $jam++) {

            $grafikJam[] = (object)[
                'jam' => $jam,
                'total' => Laporan::whereDate(
                    'jam_lapor',
                    today()
                )
                ->whereRaw(
                    'HOUR(jam_lapor) = ?',
                    [$jam]
                )
                ->count()
            ];
        }

        return view(
            'dashboard.guru',
            compact(
                'totalSiswa',
                'totalKebiasaan',
                'laporanHariIni',
                'menunggu',
                'terverifikasi',
                'perluPerbaikan',
                'laporanTerbaru',
                'grafikLaporan',
                'grafikJam'
            )
        );
    }
}