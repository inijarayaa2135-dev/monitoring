<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class HapusFotoLama extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:hapus-foto-lama';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $laporan = \App\Models\Laporan::whereNotNull('foto_bukti')
            ->where('status_verifikasi', 'Terverifikasi')
            ->get();

        foreach ($laporan as $item) {

            if (
                \Carbon\Carbon::parse($item->jam_lapor)
                ->lt(now()->subDay())
            ) {

                if (
                    \Storage::disk('public')
                    ->exists($item->foto_bukti)
                ) {

                    \Storage::disk('public')
                        ->delete($item->foto_bukti);
                }

                $item->update([
                    'foto_bukti' => null
                ]);
            }
        }

        $this->info('Foto lama berhasil dibersihkan.');

        return Command::SUCCESS;
    }
}
