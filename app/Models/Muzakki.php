<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Muzakki extends Model
{
    protected $table = 'muzakki';

    protected $fillable = [
        'nama',
        'alamat',
        'jumlah_jiwa',
        'jenis_zakat',
        'jumlah_beras',
        'jumlah_uang'
    ];
}

