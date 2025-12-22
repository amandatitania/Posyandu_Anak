<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perkembangan extends Model
{
    use HasFactory;

    protected $table = 'perkembangans';

    protected $fillable = [
        'anak_id',
        'tanggal',
        'usia_bulan',

        // SDIDTK
        'motorik_kasar',
        'motorik_halus',
        'bahasa',
        'sosial',

        'catatan',
    ];

    protected $casts = [
        'tanggal'    => 'date',
        'usia_bulan' => 'integer',
    ];

    /**
     * Relasi ke anak
     */
    public function anak()
    {
        return $this->belongsTo(Anak::class);
    }
}
