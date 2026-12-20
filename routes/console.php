<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schedule;

Schedule::command('reminder:wa')
    ->everyMinute();

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {

    $laporanLama = Laporan::whereNotNull('foto_bukti')
        ->where('jam_lapor', '<', now()->subMinutes(2))
        ->get();

    foreach ($laporanLama as $laporan) {

        if (Storage::disk('public')->exists($laporan->foto_bukti)) {
            Storage::disk('public')->delete($laporan->foto_bukti);
        }

        $laporan->update([
            'foto_bukti' => null
        ]);
    }

})->hourly();
