<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penimbangan extends Model
{
    use HasFactory;


    protected $table = 'penimbangans';

    
    protected $fillable = [
        'anak_id',
        'tanggal',
        'usia_bulan',

        // Antropometri
        'berat_badan',
        'tinggi_badan',
        'lingkar_kepala',
        'lila',
        'suhu_tubuh',

        // Status gizi
        'status_gizi',

        // Kategori WHO
        'bb_u',
        'tb_u',
        'bb_tb',

        // Z-score WHO
        'z_bb_u',
        'z_tb_u',
        'z_bb_tb',

        // Metadata
        'petugas',
        'catatan',
    ];

    protected $casts = [
        'tanggal'        => 'date',
        'usia_bulan'     => 'integer',
        'berat_badan'    => 'float',
        'tinggi_badan'   => 'float',
        'lingkar_kepala' => 'float',
        'lila'           => 'float',
        'suhu_tubuh'     => 'float',
        'z_bb_u'         => 'float',
        'z_tb_u'         => 'float',
        'z_bb_tb'        => 'float',
    ];



    public function anak()
    {
        return $this->belongsTo(Anak::class);
    }

}

