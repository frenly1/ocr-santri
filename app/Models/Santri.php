<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Santri extends Model
{
    protected $table = 'santri';

    protected $fillable = [
        'nama',
        'niup',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat'
    ];
}