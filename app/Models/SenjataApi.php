<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SenjataApi extends Model
{
    protected $table = 'senjata_api';
    protected $fillable = [
        'nama',
        'merk',
        'harga',
        'stock',
        'kaliber',
        'jenis',
        'asal',
        'jumlahPeluru',
    ];
}
