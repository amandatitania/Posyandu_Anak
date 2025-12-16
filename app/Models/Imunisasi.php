<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Imunisasi extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi (mass assignable)
     */
    protected $fillable = [
        'anak_id',
        'tanggal',
        'petugas',
        'jenis',
        'status',
        'keterangan',
        'foto_bukti',
    ];

    /**
     * Relasi ke tabel Anak
     * Setiap imunisasi milik satu anak
     */
    public function anak()
    {
        return $this->belongsTo(Anak::class);
    }

    /**
     * Relasi ke tabel DataImunisasi (master jenis imunisasi)
     * Setiap imunisasi merujuk ke satu jenis imunisasi
     */
    public function dataImunisasi()
    {
        return $this->belongsTo(DataImunisasi::class, 'data_imunisasi_id');
    }

    /**
     * Akses URL foto bukti jika tersedia
     */
    public function getFotoUrlAttribute()
    {
        return $this->foto_bukti
            ? asset('storage/' . $this->foto_bukti)
            : asset('images/no-image.png'); // fallback image jika tidak ada foto
    }
}
