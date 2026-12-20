<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporan';

    protected $primaryKey = 'id_laporan';

    protected $fillable = [
        'id_siswa',
        'id_kebiasaan',
        'aktivitas',
        'foto_bukti',
        'jam_lapor',
        'status_verifikasi',
        'catatan_guru',
        'tanggal_verifikasi'
    ];

    public function siswa()
    {
        return $this->belongsTo(
            Siswa::class,
            'id_siswa',
            'id_siswa'
        );
    }

    public function kebiasaan()
    {
        return $this->belongsTo(
            Kebiasaan::class,
            'id_kebiasaan',
            'id_kebiasaan'
        );
}
}