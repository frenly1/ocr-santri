<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berkas extends Model
{
    protected $table = 'berkas';

    // 🔥 AKTIFKAN TIMESTAMP (WAJIB UNTUK CHART)
    public $timestamps = true;

    protected $fillable = [
        'santri_id',
        'nama_file',
        'hasil_ocr',
        'akurasi' // 🔥 TAMBAHAN PENTING
    ];
}