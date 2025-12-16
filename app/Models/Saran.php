<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Saran extends Model
{
    use HasFactory;

    // Nama tabel (sebenarnya boleh tidak ditulis, default-nya 'sarans')
    protected $table = 'sarans';

    // Kolom yang boleh diisi mass assignment
    protected $fillable = [
        'user_id',
        'nama',
        'isi',
        'status',
    ];

    // Relasi ke user (warga yang mengirim saran)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
