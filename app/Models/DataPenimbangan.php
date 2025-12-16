<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class DataPenimbangan extends Model
{
    use HasFactory;

    /**
     * Tabel master indikator penimbangan.
     */
    protected $table = 'data_penimbangans';

    /**
     * Field yang boleh diisi mass-assignment.
     */
    protected $fillable = [
        'kode_penimbangan',
        'nama_penimbangan',
        'kategori',
        'satuan',
        'batas_normal_min',
        'batas_normal_max',
        'wajib',
        'deskripsi',
        'created_by',
    ];

    /**
     * Casting tipe data.
     */
    protected $casts = [
        'wajib'             => 'boolean',
        'batas_normal_min'  => 'float',
        'batas_normal_max'  => 'float',
    ];

    /**
     * Pembuat indikator (petugas/admin).
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relasi ke penimbangan hasil (opsional).
     * Dipertahankan untuk masa depan,
     * tetapi TIDAK digunakan dalam master.
     */
    public function penimbangans()
    {
        return $this->hasMany(\App\Models\Penimbangan::class, 'data_penimbangan_id');
    }

    /**
     * Accessor: Format batas normal (misal: "10 – 15 kg").
     */
    public function getBatasNormalLabelAttribute()
    {
        if (is_null($this->batas_normal_min) || is_null($this->batas_normal_max)) {
            return '—';
        }

        return "{$this->batas_normal_min} – {$this->batas_normal_max} {$this->satuan}";
    }

    /**
     * Accessor: Label wajib / opsional, untuk tampilan.
     */
    public function getWajibLabelAttribute()
    {
        return $this->wajib ? 'Wajib' : 'Opsional';
    }

    /**
     * Accessor: Nama & kategori digabung (misal untuk dropdown).
     */
    public function getNamaLengkapAttribute()
    {
        if ($this->kategori) {
            return "{$this->nama_penimbangan} ({$this->kategori})";
        }
        return $this->nama_penimbangan;
    }
}
