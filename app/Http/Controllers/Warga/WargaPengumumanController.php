<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;

class WargaPengumumanController extends Controller
{
    public function index()
    {
        // Ambil pengumuman yang dipublish, urut terbaru
        $pengumuman = Pengumuman::where('is_published', true)
            ->orderByDesc('tanggal_publikasi')   // ✅ pakai kolom yang benar
            ->orderByDesc('created_at')          // cadangan urutan kalau tanggal sama / null
            ->paginate(10);

        return view('warga.pengumuman.index', compact('pengumuman'));
    }

    // Opsional: kalau mau halaman detail pengumuman per id/slug
    public function show(Pengumuman $pengumuman)
    {
        // pastikan hanya pengumuman yang sudah dipublish yang bisa diakses warga
        abort_unless($pengumuman->is_published, 404);

        return view('warga.pengumuman.show', compact('pengumuman'));
    }
}
