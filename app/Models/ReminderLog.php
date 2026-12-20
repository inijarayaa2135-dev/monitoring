<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReminderLog extends Model
{
    protected $fillable = [
        'id_siswa',
        'id_kebiasaan',
        'tanggal'
    ];
}