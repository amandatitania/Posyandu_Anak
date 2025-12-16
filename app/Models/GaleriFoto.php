<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class GaleriFoto extends Model
{
    use HasFactory;

    // Nama tabel (sebenarnya bisa di-skip karena default-nya sudah 'galeri_fotos')
    protected $table = 'galeri_fotos';

    // Kolom yang boleh diisi mass-assignment (create/update)
    protected $fillable = [
        'judul',
        'deskripsi',
        'path_foto',
        'tanggal',
        'is_published',
        'user_id',
    ];

    // Casting tipe data
    protected $casts = [
        'tanggal'      => 'date',
        'is_published' => 'boolean',
    ];

    // Relasi ke user (admin) yang mengunggah foto
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
