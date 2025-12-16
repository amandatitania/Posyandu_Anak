<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Anak extends Model
{
    use HasFactory;

    protected $table = 'anaks';

    protected $fillable = [
        'user_id',          // relasi ke user orang tua
        'nik',
        'nama_lengkap',
        'tempat_lahir',
        'tanggal_lahir',
        'umur',
        'jenis_kelamin',
        'anak_ke',
        'nama_ibu',
        'nama_ayah',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'anak_ke'       => 'integer',
    ];

    /**
     * ================
     * HITUNG UMUR OTOMATIS
     * ================
     */
    public function getUmurAttribute($value)
    {
        // kalau diset manual, pakai manual
        if (!is_null($value) && $value !== '') {
            return $value;
        }

        if (empty($this->tanggal_lahir)) {
            return null;
        }

        $lahir = $this->tanggal_lahir instanceof Carbon
            ? $this->tanggal_lahir
            : Carbon::parse($this->tanggal_lahir);

        $now = now();

        if ($lahir->greaterThan($now)) {
            return null;
        }

        $tahun = $lahir->diffInYears($now);
        $bulan = $lahir->copy()->addYears($tahun)->diffInMonths($now);

        return "{$tahun} tahun {$bulan} bulan";
    }

    /**
     * ================
     * RELASI KE USER (ORANG TUA)
     * ================
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * ================
     * RELASI PENIMBANGAN
     * Setiap anak punya banyak pemeriksaan
     * ================
     */
    public function penimbangan()
    {
        return $this->hasMany(Penimbangan::class, 'anak_id', 'id');
    }
}
