<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'nik_warga', // ✅ PENTING
    ];


    protected $hidden = [
        'password',
        'remember_token',
    ];


    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi: 1 warga bisa punya banyak anak
     */
    public function anak()
    {
        return $this->hasMany(
            Anak::class,
            'nik_ibu',   // kolom di tabel anak
            'nik_warga'   // kolom di tabel users
        );
    }
}
