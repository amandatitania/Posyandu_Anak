<?php

namespace App\Http\Controllers;

use App\Models\GaleriFoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class GaleriFotoController extends Controller
{
    /**
     * Display a listing of the resource.
     * (Halaman daftar galeri untuk admin)
     */
    public function index()
    {
        // Tampilkan galeri terbaru di atas
        $galeri = GaleriFoto::orderByDesc('tanggal')
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('galeri.index', compact('galeri'));
    }

    /**
     * Show the form for creating a new resource.
     * (Form tambah foto galeri)
     */
    public function create()
    {
        return view('galeri.create');
    }

    /**
     * Store a newly created resource in storage.
     * (Proses simpan data galeri baru)
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'judul'        => 'required|string|max:255',
            'deskripsi'    => 'nullable|string',
            'tanggal'      => 'nullable|date',
            'path_foto'    => 'required|image|mimes:jpg,jpeg,png|max:2048',
            // jangan pakai rule boolean lagi, kita pakai $request->boolean()
            'is_published' => 'nullable',
        ]);

        // Upload file
        if ($request->hasFile('path_foto')) {
            $path = $request->file('path_foto')->store('galeri', 'public');
            $validated['path_foto'] = $path;
        }

        // Checkbox publish → selalu boolean (true / false)
        $validated['is_published'] = $request->boolean('is_published');

        // Simpan user admin yang input (kalau pakai auth)
        $validated['user_id'] = Auth::id();

        GaleriFoto::create($validated);

        return redirect()
            ->route('galeri-foto.index')
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     * (Opsional: detail satu foto galeri)
     */
    public function show(GaleriFoto $galeriFoto)
    {
        return view('galeri.show', compact('galeriFoto'));
    }

    /**
     * Show the form for editing the specified resource.
     * (Form edit galeri)
     */
    public function edit(GaleriFoto $galeriFoto)
    {
        return view('galeri.edit', compact('galeriFoto'));
    }

    /**
     * Update the specified resource in storage.
     * (Proses update data galeri)
     */
    public function update(Request $request, GaleriFoto $galeriFoto)
    {
        // Validasi
        $validated = $request->validate([
            'judul'        => 'required|string|max:255',
            'deskripsi'    => 'nullable|string',
            'tanggal'      => 'nullable|date',
            'path_foto'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'is_published' => 'nullable',
        ]);

        // Kalau ada foto baru di-upload
        if ($request->hasFile('path_foto')) {
            // Hapus file lama kalau ada
            if ($galeriFoto->path_foto && Storage::disk('public')->exists($galeriFoto->path_foto)) {
                Storage::disk('public')->delete($galeriFoto->path_foto);
            }

            // Simpan file baru
            $path = $request->file('path_foto')->store('galeri', 'public');
            $validated['path_foto'] = $path;
        }

        // Set publish dalam bentuk boolean
        $validated['is_published'] = $request->boolean('is_published');

        $galeriFoto->update($validated);

        return redirect()
            ->route('galeri-foto.index')
            ->with('success', 'Foto galeri berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     * (Hapus data galeri + file fotonya)
     */
    public function destroy(GaleriFoto $galeriFoto)
    {
        // Hapus file fisik
        if ($galeriFoto->path_foto && Storage::disk('public')->exists($galeriFoto->path_foto)) {
            Storage::disk('public')->delete($galeriFoto->path_foto);
        }

        $galeriFoto->delete();

        return redirect()
            ->route('galeri-foto.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }
}
