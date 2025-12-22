<?php

namespace App\Http\Controllers;

use App\Models\Imunisasi;
use App\Models\Anak;
use App\Models\DataImunisasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImunisasiController extends Controller
{
    /**
     * Halaman utama imunisasi (Blade sudah punya query sendiri)
     */
    public function index(Request $request)
    {
        return view('pemeriksaan.imunisasi');
    }


    /**
     * ================================
     * SIMPAN DATA IMUNISASI BARU
     * ================================
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'anak_id'           => ['required', 'exists:anaks,id'],
            'data_imunisasi_id' => ['required', 'exists:data_imunisasis,id'],
            'tanggal'           => ['required', 'date'],
            'petugas'           => ['nullable', 'string', 'max:100'],
            'status'            => ['required', 'in:diberikan,ditunda,terlewat'],
            'keterangan'        => ['nullable', 'string', 'max:500'],
            'foto_bukti'        => ['nullable', 'image', 'max:2048'],
        ]);

        // 🔹 Ambil nama dari tabel master (sesuai pilihan user)
        $master = DataImunisasi::find($data['data_imunisasi_id']);

        if (!$master) {
            return back()->with('error', 'Jenis imunisasi tidak ditemukan di tabel master.');
        }

        // Isi kolom jenis
        $data['jenis'] = $master->nama_imunisasi;

        // Hapus data_imunisasi_id karena tidak ada di fillable
        unset($data['data_imunisasi_id']);

        // 🔹 Upload foto jika ada
        if ($request->hasFile('foto_bukti')) {
            $data['foto_bukti'] = $request->file('foto_bukti')->store('imunisasi', 'public');
        }

        // 🔹 Simpan
        Imunisasi::create($data);

        return redirect()
            ->route('imunisasi.index')
            ->with('success', 'Data imunisasi berhasil ditambahkan.');
    }


    /**
     * ================================
     * HALAMAN DETAIL/SHOW
     * ================================
     */
    public function show(Imunisasi $imunisasi)
    {
        return view('imunisasi.show', compact('imunisasi'));
    }

    /**
     * ================================
     * HALAMAN EDIT
     * ================================
     */
    public function edit(Imunisasi $imunisasi)
    {
        $anakList = Anak::orderBy('nama_lengkap')->get(['id', 'nama_lengkap', 'nik']);

        $masterJenis = DataImunisasi::orderBy('usia_anjuran')
            ->orderBy('nama_imunisasi')
            ->get();

        return view('imunisasi.edit', compact('imunisasi', 'anakList', 'masterJenis'));
    }


    /**
     * ================================
     * UPDATE IMUNISASI
     * ================================
     */
    public function update(Request $request, Imunisasi $imunisasi)
    {
        $data = $request->validate([
            'anak_id'           => ['required', 'exists:anaks,id'],
            'data_imunisasi_id' => ['required', 'exists:data_imunisasis,id'],
            'tanggal'           => ['required', 'date'],
            'petugas'           => ['nullable', 'string', 'max:100'],
            'status'            => ['required', 'in:diberikan,ditunda,terlewat'],
            'keterangan'        => ['nullable', 'string', 'max:500'],
            'ganti_foto'        => ['nullable', 'boolean'],
            'foto_bukti'        => ['nullable', 'image', 'max:2048'],
        ]);

        // 🔹 Ambil nama imunisasi & simpan ke kolom `jenis`
        $master = DataImunisasi::findOrFail($data['data_imunisasi_id']);
        $data['jenis'] = $master->nama_imunisasi;

        unset($data['data_imunisasi_id']);

        // 🔹 Jika user mengganti foto
        if ($request->boolean('ganti_foto') && $request->hasFile('foto_bukti')) {

            // Hapus foto lama
            if ($imunisasi->foto_bukti) {
                Storage::disk('public')->delete($imunisasi->foto_bukti);
            }

            // Upload baru
            $data['foto_bukti'] = $request->file('foto_bukti')->store('imunisasi', 'public');

        } else {
            // Jangan hapus foto lama jika user tidak upload baru
            unset($data['foto_bukti']);
        }

        $imunisasi->update($data);

        return redirect()
            ->route('imunisasi.index')
            ->with('success', 'Data imunisasi berhasil diperbarui.');
    }


    /**
     * ================================
     * HAPUS IMUNISASI
     * ================================
     */
    public function destroy(Imunisasi $imunisasi)
    {
        if ($imunisasi->foto_bukti) {
            Storage::disk('public')->delete($imunisasi->foto_bukti);
        }

        $imunisasi->delete();

        return redirect()
            ->route('imunisasi.index')
            ->with('success', 'Data imunisasi berhasil dihapus.');
    }
}
