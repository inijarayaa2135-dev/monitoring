<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';

    protected $primaryKey = 'id_notifikasi';

    protected $fillable = [
        'id_siswa',
        'id_kebiasaan',
        'pesan',
        'waktu_kirim',
        'status_kirim'
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }

    public function kebiasaan()
    {
        return $this->belongsTo(Kebiasaan::class, 'id_kebiasaan');
    }
}