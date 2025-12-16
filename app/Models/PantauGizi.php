<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PantauGizi extends Model
{
    use HasFactory;

    protected $table = 'pantau_gizi';

    protected $fillable = [
        'anak_id',
        'penimbangan_id',
        'tanggal',
        'usia_bulan',
        'bb',
        'tb',
        'lila',
        'lingkar_kepala',
        'z_bbu',
        'z_tbu',
        'z_bbtb',
        'status_pertumbuhan',
        'status_bbu',
        'status_tbu',
        'status_bbtb',
        'asi_eksklusif',
        'kontak_tb',
        'kejadian_sakit',
        'catatan',
    ];

    // Relasi ke Anak
    public function anak()
    {
        return $this->belongsTo(Anak::class);
    }

    // Relasi ke Penimbangan (opsional)
    public function penimbangan()
    {
        return $this->belongsTo(Penimbangan::class);
    }

    /**
     * Accessor supaya di Blade bisa pakai $g->nama_anak
     * meskipun kolom aslinya adalah anak->nama_lengkap
     */
    public function getNamaAnakAttribute()
    {
        return $this->anak->nama_lengkap ?? null;
    }

    /**
     * Accessor supaya di Blade bisa pakai $g->usia
     * tapi datanya diambil dari kolom usia_bulan
     */
    public function getUsiaAttribute()
    {
        return $this->usia_bulan;
    }
}
