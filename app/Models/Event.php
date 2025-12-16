<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory ;

    /**
     * Nama tabel (opsional, bisa dihapus jika sama dengan nama model plural).
     */
    protected $table = 'events';

    /**
     * Kolom yang dapat diisi secara mass-assignment.
     */
    protected $fillable = [
        'nama_kegiatan',
        'deskripsi',
        'tanggal',
        'waktu_mulai',
        'waktu_selesai',
        'lokasi',
        'kategori',
        'sasaran',
        'foto',
        'kapasitas',
        'butuh_pendaftaran',
        'status',
        'reminder_at',
        'created_by',
    ];

    /**
     * Tipe data cast otomatis.
     */
    protected $casts = [
        'tanggal' => 'date',
        'waktu_mulai' => 'datetime:H:i',
        'waktu_selesai' => 'datetime:H:i',
        'butuh_pendaftaran' => 'boolean',
        'reminder_at' => 'datetime',
    ];

    /**
     * Relasi: event dibuat oleh user tertentu.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Accessor: kembalikan URL foto agar langsung bisa dipakai di Blade.
     */
    public function getFotoUrlAttribute()
    {
        if (!$this->foto) {
            return asset('images/no-image.jpg'); // fallback jika belum ada foto
        }

        return asset('storage/' . $this->foto);
    }

    /**
     * Scope: untuk filter event berdasarkan status.
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope: untuk event mendatang.
     */
    public function scopeUpcoming($query)
    {
        return $query->whereDate('tanggal', '>=', now());
    }
}
