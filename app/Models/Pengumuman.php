<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Pengumuman extends Model
{
    use HasFactory;

    // Nama tabel (opsional, tapi kita tulis biar eksplisit)
    protected $table = 'pengumuman';

    // Kolom yang boleh diisi lewat create() / update()
    protected $fillable = [
        'judul',
        'isi',
        'tanggal_publikasi',
        'is_published',
        'user_id',
    ];

    // Casting tipe data
    protected $casts = [
        'tanggal_publikasi' => 'date',
        'is_published'      => 'boolean',
    ];

    // Relasi ke user (admin) yang membuat pengumuman
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
