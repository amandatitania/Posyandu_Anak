<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penimbangan extends Model
{
    use HasFactory;

    // Supaya pasti pakai tabel "penimbangans"
    protected $table = 'penimbangans';

    // Kolom yang boleh diisi mass-assignment
    protected $fillable = [
        'anak_id',
        'tanggal',
        'usia_bulan',

        // Antropometri dasar
        'berat_badan',
        'tinggi_badan',
        'lingkar_kepala',
        'lila',
        'suhu_tubuh',

        // Status umum
        'status_gizi',
        'petugas',
        'catatan',

        // ===== Tambahan Standar Kemenkes / WHO =====
        // Z-Score WHO
        'z_bb_u',
        'z_tb_u',
        'z_bb_tb',

        // Kategori WHO (BB/U, TB/U, BB/TB)
        'bb_u',
        'tb_u',
        'bb_tb',

        // SDIDTK – Perkembangan Anak
        'motorik_kasar',
        'motorik_halus',
        'bahasa',
        'sosial',
    ];

    protected $casts = [
        'tanggal'        => 'date',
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

    // Auto-eagerload anak agar data tampil otomatis
    protected $with = ['anak'];

    // Kolom virtual untuk ditampilkan langsung di JSON/Blade
    protected $appends = ['nama_anak', 'tgl_lahir', 'jenis_kelamin', 'nama_ibu'];

    public function getNamaAnakAttribute()
    {
        return $this->anak->nama ?? '-';
    }

    public function getTglLahirAttribute()
    {
        // sesuaikan dengan nama kolom di tabel anak (tgl_lahir / tanggal_lahir)
        return $this->anak->tgl_lahir ?? null;
    }

    public function getJenisKelaminAttribute()
    {
        return $this->anak->jenis_kelamin ?? '-';
    }

    public function getNamaIbuAttribute()
    {
        return $this->anak->nama_ibu ?? '-';
    }
}
