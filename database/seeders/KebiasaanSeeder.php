<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KebiasaanSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kebiasaan')->insert([
            [
                'nama_kebiasaan' => 'Bangun Pagi',
                'deskripsi' => 'Membiasakan bangun pagi sebelum memulai aktivitas.',
                'jam_tenggat' => '07:00:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kebiasaan' => 'Beribadah',
                'deskripsi' => 'Melaksanakan ibadah sesuai agama masing-masing.',
                'jam_tenggat' => '19:00:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kebiasaan' => 'Berolahraga',
                'deskripsi' => 'Melakukan aktivitas olahraga untuk menjaga kesehatan.',
                'jam_tenggat' => '18:00:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kebiasaan' => 'Makan Sehat dan Bergizi',
                'deskripsi' => 'Mengonsumsi makanan sehat dan bergizi.',
                'jam_tenggat' => '20:00:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kebiasaan' => 'Gemar Belajar',
                'deskripsi' => 'Membiasakan belajar secara rutin setiap hari.',
                'jam_tenggat' => '20:00:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kebiasaan' => 'Bermasyarakat',
                'deskripsi' => 'Berinteraksi dan berperilaku baik di lingkungan sekitar.',
                'jam_tenggat' => '21:00:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kebiasaan' => 'Tidur Cepat',
                'deskripsi' => 'Tidur tepat waktu untuk menjaga kesehatan.',
                'jam_tenggat' => '22:00:00',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}