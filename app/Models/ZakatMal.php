<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ZakatMal extends Model
{
    protected $table = 'zakat_mal';

    protected $fillable = [
        'user_id',
        'nama',
        'jumlah_harta',
        'jumlah_zakat',
        'catatan',
        'harga_emas',
        'jumlah_muzakki',
    ];
}
