<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kebiasaan extends Model
{
    protected $table = 'kebiasaan';

    protected $primaryKey = 'id_kebiasaan';

    protected $fillable = [
        'nama_kebiasaan',
        'deskripsi',
        'jam_tenggat',
        'gambar_contoh',
        'pilihan_aktivitas'
    ];

    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'id_kebiasaan');
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class, 'id_kebiasaan');
    }
}