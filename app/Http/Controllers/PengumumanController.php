<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengumumanController extends Controller
{
    /**
     * Display a listing of the resource.
     * (Halaman daftar pengumuman untuk admin)
     */
    public function index()
    {
        // Tampilkan pengumuman terbaru di atas
        $pengumuman = Pengumuman::orderByDesc('tanggal_publikasi')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('pengumuman.index', compact('pengumuman'));
    }

    /**
     * Show the form for creating a new resource.
     * (Form tambah pengumuman)
     */
    public function create()
    {
        return view('pengumuman.create');
    }

    /**
     * Store a newly created resource in storage.
     * (Proses simpan pengumuman baru)
     */
    public function store(Request $request)
    {
        // ✅ VALIDASI TANPA is_published
        $validated = $request->validate([
            'judul'             => 'required|string|max:255',
            'isi'               => 'required|string',
            'tanggal_publikasi' => 'nullable|date',
            // 'is_published'    => 'nullable|boolean',  ← DIHAPUS
        ]);

        // Kalau tanggal publikasi kosong, set hari ini
        if (empty($validated['tanggal_publikasi'])) {
            $validated['tanggal_publikasi'] = now()->toDateString();
        }

        // ✅ Checkbox publish: kalau dicentang -> true, kalau tidak -> false
        $validated['is_published'] = $request->has('is_published');

        // Simpan admin yang membuat pengumuman
        $validated['user_id'] = Auth::id();

        Pengumuman::create($validated);

        return redirect()
            ->route('pengumuman.index')
            ->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     * (Opsional: detail 1 pengumuman untuk admin)
     */
    public function show(Pengumuman $pengumuman)
    {
        return view('pengumuman.show', compact('pengumuman'));
    }

    /**
     * Show the form for editing the specified resource.
     * (Form edit pengumuman)
     */
    public function edit(Pengumuman $pengumuman)
    {
        return view('pengumuman.edit', compact('pengumuman'));
    }

    /**
     * Update the specified resource in storage.
     * (Proses update pengumuman)
     */
    public function update(Request $request, Pengumuman $pengumuman)
    {
        // ✅ VALIDASI TANPA is_published
        $validated = $request->validate([
            'judul'             => 'required|string|max:255',
            'isi'               => 'required|string',
            'tanggal_publikasi' => 'nullable|date',
            // 'is_published'    => 'nullable|boolean',  ← DIHAPUS
        ]);

        // Kalau tanggal publikasi dikosongkan saat edit, pakai yg lama / hari ini
        if (empty($validated['tanggal_publikasi'])) {
            $validated['tanggal_publikasi'] = $pengumuman->tanggal_publikasi
                ? $pengumuman->tanggal_publikasi
                : now()->toDateString();
        }

        // ✅ Handle checkbox
        $validated['is_published'] = $request->has('is_published');

        $pengumuman->update($validated);

        return redirect()
            ->route('pengumuman.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     * (Hapus pengumuman)
     */
    public function destroy(Pengumuman $pengumuman)
    {
        $pengumuman->delete();

        return redirect()
            ->route('pengumuman.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }
}
