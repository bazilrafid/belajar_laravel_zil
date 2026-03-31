<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlatTulis extends Model
{
    protected $table = 'alat_tulis';
    protected $fillable = ['nama', 'merk', 'harga', 'stock'];
}
