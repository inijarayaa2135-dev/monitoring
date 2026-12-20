<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Siswa;
use App\Models\Kebiasaan;
use Illuminate\Support\Facades\DB;

class LaporanGuruController extends Controller
{
   public function index(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $laporan = Siswa::leftJoin(
        'laporan',
        'siswa.id_siswa',
        '=',
        'laporan.id_siswa'
    )
    ->select(
        'siswa.id_siswa',
        'siswa.nis',
        'siswa.nama_siswa',
        DB::raw("
            COUNT(
                CASE
                    WHEN laporan.status_verifikasi = 'Terverifikasi'
                    THEN 1
                END
            ) as total_selesai
        ")
    );

if ($bulan) {
    $laporan->whereMonth('laporan.jam_lapor', $bulan);
}

if ($tahun) {
    $laporan->whereYear('laporan.jam_lapor', $tahun);
}

$laporan = $laporan
    ->groupBy(
        'siswa.id_siswa',
        'siswa.nis',
        'siswa.nama_siswa'
    )
    ->orderBy('siswa.nama_siswa')
    ->get();

    $jumlahKebiasaan = Kebiasaan::count();

    if ($bulan && $tahun) {

    $jumlahHari = cal_days_in_month(
        CAL_GREGORIAN,
        $bulan,
        $tahun
    );

} else {

    $jumlahHari = now()->daysInMonth;
}

$totalTarget = $jumlahKebiasaan * $jumlahHari;

    $queryStat = Laporan::query();

if ($bulan) {
    $queryStat->whereMonth('jam_lapor', $bulan);
}

if ($tahun) {
    $queryStat->whereYear('jam_lapor', $tahun);
}

$totalLaporan = (clone $queryStat)->count();

$terverifikasi = (clone $queryStat)
    ->where('status_verifikasi', 'Terverifikasi')
    ->count();

$menunggu = (clone $queryStat)
    ->where('status_verifikasi', 'Menunggu Verifikasi')
    ->count();

$perluPerbaikan = (clone $queryStat)
    ->where('status_verifikasi', 'Perlu Perbaikan')
    ->count();

        return view(
            'laporan.index',
compact(
    'laporan',
    'bulan',
    'tahun',
    'totalLaporan',
    'terverifikasi',
    'menunggu',
    'perluPerbaikan',
    'totalTarget'
)
        );
    }

public function exportPdf(Request $request)
{
    $laporan = Siswa::leftJoin(
        'laporan',
        'siswa.id_siswa',
        '=',
        'laporan.id_siswa'
    )
    ->select(
        'siswa.id_siswa',
        'siswa.nis',
        'siswa.nama_siswa',
        DB::raw("
            COUNT(
                CASE
                    WHEN laporan.status_verifikasi = 'Terverifikasi'
                    THEN 1
                END
            ) as total_selesai
        ")
    );

    if ($request->bulan) {
        $laporan->whereMonth(
            'laporan.jam_lapor',
            $request->bulan
        );
    }

    if ($request->tahun) {
        $laporan->whereYear(
            'laporan.jam_lapor',
            $request->tahun
        );
    }

    $laporan = $laporan
        ->groupBy(
            'siswa.id_siswa',
            'siswa.nis',
            'siswa.nama_siswa'
        )
        ->orderBy('siswa.nama_siswa')
        ->get();

    $jumlahKebiasaan = Kebiasaan::count();

    if ($request->bulan && $request->tahun) {

        $jumlahHari = cal_days_in_month(
            CAL_GREGORIAN,
            $request->bulan,
            $request->tahun
        );

    } else {

        $jumlahHari = now()->daysInMonth;
    }

    $totalTarget = $jumlahKebiasaan * $jumlahHari;

    $pdf = Pdf::loadView(
        'laporan.pdf',
        compact(
            'laporan',
            'totalTarget'
        )
    );

    return $pdf->download('laporan.pdf');
}
}