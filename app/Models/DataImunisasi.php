<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataImunisasi extends Model
{
    protected $table = 'data_imunisasis';

    protected $fillable = [
        'kode_imunisasi',
        'nama_imunisasi',
        'jenis_vaksin',
        'dosis',
        'usia_anjuran',
        'wajib',
        'interval_pemberian',
        'deskripsi',
        'sumber_program',
        'catatan_khusus',
    ];

    protected $casts = [
        'wajib' => 'boolean',
    ];
}
