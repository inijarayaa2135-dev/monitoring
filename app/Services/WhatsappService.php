Http::withHeaders([
    'Authorization' => env('FONNTE_TOKEN')
])->post(
    'https://api.fonnte.com/send',
    [
        'target' => $nomor,
        'message' => $pesan
    ]
);