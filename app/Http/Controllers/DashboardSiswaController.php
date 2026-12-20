<?php

namespace App\Http\Controllers;

use App\Models\Kebiasaan;
use App\Models\Laporan;

class DashboardSiswaController extends Controller
{
    public function index()
    {
        $kebiasaan = Kebiasaan::all();

        $laporan = Laporan::where(
            'id_siswa',
            session('id_siswa')
        )
        ->whereDate('jam_lapor', today())
        ->get();

        $totalKebiasaan = $kebiasaan->count();

        $sudahLapor = $laporan->count();

        $belumLapor = $totalKebiasaan - $sudahLapor;

        $selesai = $laporan
            ->where(
                'status_verifikasi',
                'Terverifikasi'
            )
            ->count();

        $persen = $totalKebiasaan > 0
            ? ($selesai / $totalKebiasaan) * 100
            : 0;


        $dataGame = Kebiasaan::whereNotNull('gambar_contoh')
            ->get();

        $soal = null;
        $gambarGame = null;

        if ($dataGame->count() > 0)
        {
            $index =
                now()->dayOfYear %
                $dataGame->count();

            $soal =
                $dataGame
                ->values()
                ->get($index);

            if ($soal && $soal->gambar_contoh)
            {
                $gambarList = array_filter(
                    array_map(
                        'trim',
                        explode(',', $soal->gambar_contoh)
                    )
                );

                if (count($gambarList) > 0)
                {
                    $gambarIndex =
                        now()->dayOfYear %
                        count($gambarList);

                    $gambarGame =
                        $gambarList[$gambarIndex];
                }
            }
        }

        $opsiGame = $kebiasaan
            ->shuffle()
            ->take(6);

        if (!$opsiGame->contains('id_kebiasaan', $soal->id_kebiasaan)) {
            $opsiGame->pop();
            $opsiGame->push($soal);
        }

        $opsiGame = $opsiGame->shuffle();

        return view(
            'dashboard.siswa',
            compact(
                'kebiasaan',
                'laporan',
                'totalKebiasaan',
                'selesai',
                'persen',
                'belumLapor',
                'soal',
                'opsiGame',
                'gambarGame'
            )
        );
    }
}