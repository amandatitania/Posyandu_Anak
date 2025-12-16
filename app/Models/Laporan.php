<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Laporan extends Model
{
    use SoftDeletes;

    /**
     * Kolom yang bisa diisi (mass assignment)
     */
    protected $fillable = [
        'judul',
        'kategori',
        'ringkasan',
        'periode_mulai',
        'periode_selesai',
        'file_path',
        'file_ext',
        'file_size',
        'created_by',
    ];

    /**
     * Kolom yang otomatis dikonversi ke tipe data tertentu
     */
    protected $casts = [
        'periode_mulai'   => 'date',
        'periode_selesai' => 'date',
    ];

    /**
     * Relasi ke pengguna (user) yang membuat laporan
     */
    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    /**
     * Akses URL file publik (otomatis)
     */
    public function getFileUrlAttribute(): ?string
    {
        return $this->file_path ? asset('storage/' . $this->file_path) : null;
    }

    /**
     * Dapatkan ukuran file dalam format KB/MB yang mudah dibaca
     */
    public function getReadableSizeAttribute(): ?string
    {
        if (!$this->file_size) return null;

        $size = $this->file_size;
        if ($size < 1024) {
            return $size . ' B';
        } elseif ($size < 1048576) {
            return round($size / 1024, 1) . ' KB';
        }
        return round($size / 1048576, 2) . ' MB';
    }

    /**
     * Hapus file fisik saat data laporan dihapus permanen
     */
    protected static function booted()
    {
        static::deleted(function ($laporan) {
            if ($laporan->isForceDeleting() && $laporan->file_path) {
                Storage::disk('public')->delete($laporan->file_path);
            }
        });
    }
}
