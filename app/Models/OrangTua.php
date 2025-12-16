<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrangTua extends Model
{
    use HasFactory;

    protected $table = 'orang_tuas';

    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    // 🔥 WAJIB untuk route model binding
    public function getRouteKeyName()
    {
        return 'id';
    }

    protected $fillable = [
        'no_kk',
        'nik_ibu',
        'nama_ibu',
        'golongan_darah_ibu',
        'tempat_lahir_ibu',
        'tanggal_lahir_ibu',
        'nik_ayah',
        'nama_ayah',
        'alamat',
        'no_telp',
    ];

    public function anak()
    {
        return $this->hasMany(Anak::class);
    }
}
