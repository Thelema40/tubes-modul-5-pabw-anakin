<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BuatLaporan extends Model
{
    protected $table = 'buatlaporan';

    protected $fillable = [
        'nama',
        'email',
        'notelp',
        'date',
        'time',
        'foto',
        'deskripsi',
    ];
}

