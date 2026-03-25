<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fidyah extends Model
{
    protected $fillable = [
        'nama',
        'jenis_bayar',
        'jumlah_hari',
        'jumlah_beras',
        'jumlah_uang',
        'catatan',
        'jumlah_orang',
    ];
}

