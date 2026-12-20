<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class TestWaController extends Controller
{
    public function kirim()
    {
        $response = Http::withHeaders([
            'Authorization' => env('FONNTE_TOKEN')
        ])->post(
            'https://api.fonnte.com/send',
            [
                'target' => '6285722108629',
                'message' => 'Halo, ini pesan percobaan dari Sistem Monitoring 7 Kebiasaan Anak Hebat Indonesia.'
            ]
        );

        return $response->body();
    }
}