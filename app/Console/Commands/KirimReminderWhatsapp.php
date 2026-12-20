<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Siswa;
use App\Models\Kebiasaan;
use App\Models\ReminderLog;
use App\Models\Laporan;

class KirimReminderWhatsapp extends Command
{
    protected $signature = 'reminder:wa';

    protected $description =
        'Kirim reminder WhatsApp';

    public function handle()
    {
        $this->info('Reminder dijalankan: '.now());
        $semuaSiswa = Siswa::all();

        $jamReminder = now()
            ->addMinutes(30)
            ->format('H:i');

        $kebiasaanReminder = Kebiasaan::get()
            ->filter(function ($kebiasaan) use ($jamReminder) {
                return substr($kebiasaan->jam_tenggat, 0, 5) == $jamReminder;
            });

            $this->info('Jumlah kebiasaan: '.$kebiasaanReminder->count());

    foreach ($kebiasaanReminder as $kebiasaan)
{
        foreach ($semuaSiswa as $siswa)
        {

            $sudahKirim = ReminderLog::where(
                'id_siswa',
                $siswa->id_siswa
            )
            ->where(
                'id_kebiasaan',
                $kebiasaan->id_kebiasaan
            )
            ->whereDate(
                'tanggal',
                today()
            )
            ->exists();

        if ($sudahKirim)
        {
            continue;
        }
                $kelasOrtu = [
                'TK',
                'TK A',
                'TK B',
                '1',
                '2',
                '3',
                '4'
            ];

            $sudahLapor =
            Laporan::where(
                'id_siswa',
                $siswa->id_siswa
            )
            ->where(
                'id_kebiasaan',
                $kebiasaan->id_kebiasaan
            )
            ->whereDate(
                'jam_lapor',
                today()
            )
            ->exists();

            if ($sudahLapor)
            {
                continue;
            }

            if (in_array($siswa->kelas, $kelasOrtu))
            {
                $pesan =
                "Halo Ayah/Bunda 👋\n\n".
                "Ananda belum melaporkan kegiatan:\n\n".
                "• ".$kebiasaan->nama_kebiasaan."\n\n".
                "Tenggat pelaporan pukul ".
                substr($kebiasaan->jam_tenggat,0,5).
                " WIB.\n\n".
                "Mohon segera melakukan pelaporan.";
            }
            else
            {
                $pesan =
                "Halo ".$siswa->nama_siswa." 👋\n\n".
                "Masih ada kegiatan yang belum kamu laporkan:\n\n".
                "• ".$kebiasaan->nama_kebiasaan."\n\n".
                "Tenggat pelaporan pukul ".
                substr($kebiasaan->jam_tenggat,0,5).
                " WIB.\n\n".
                "Yuk segera lengkapi 🚀";
            }

            Http::withHeaders([
                'Authorization' => env('FONNTE_TOKEN')
            ])->post(
                'https://api.fonnte.com/send',
                [
                    'target' => $siswa->no_whatsapp,
                    'message' => $pesan
                ]
            );

            ReminderLog::create([
                'id_siswa' => $siswa->id_siswa,
                'id_kebiasaan' => $kebiasaan->id_kebiasaan,
                'tanggal' => today()
            ]);
            }
        }

        return Command::SUCCESS;
    }
}