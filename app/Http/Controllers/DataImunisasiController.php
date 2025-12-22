<?php

namespace App\Http\Controllers;

use App\Models\DataImunisasi;
use Illuminate\Http\Request;

class DataImunisasiController extends Controller
{
    /**
     * Tampilkan daftar semua data imunisasi (master).
     */
    public function index(Request $request)
    {
        $q = $request->query('q');
        $perPage = (int) $request->query('per', 10);

        $dataImunisasis = DataImunisasi::query()
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('kode_imunisasi', 'like', "%{$q}%")
                        ->orWhere('nama_imunisasi', 'like', "%{$q}%")
                        ->orWhere('usia_anjuran', 'like', "%{$q}%");
                });
            })
            ->orderBy('usia_anjuran', 'asc')
            ->paginate($perPage)
            ->withQueryString();

        return view('dataimunisasi.index', compact('dataImunisasis', 'q'));
    }

    /**
     * Tampilkan form tambah data imunisasi baru.
     */
    public function create()
    {
        return view('dataimunisasi.create');
    }

    /**
     * Simpan data imunisasi baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_imunisasi'     => 'required|string|max:20|unique:data_imunisasis,kode_imunisasi',
            'nama_imunisasi'     => 'required|string|max:100',
            'jenis_vaksin'       => 'nullable|string|max:100',
            'dosis'              => 'nullable|string|max:50',
            'usia_anjuran'       => 'nullable|string|max:50',
            // pakai boolean, view sudah kirim 0/1
            'wajib'              => 'nullable|boolean',
            'interval_pemberian' => 'nullable|string|max:100',
            'deskripsi'          => 'nullable|string',
            'sumber_program'     => 'nullable|string|max:100',
            'catatan_khusus'     => 'nullable|string|max:150',
        ]);

        // pastikan tersimpan sebagai 0/1 boolean
        $validated['wajib'] = $request->boolean('wajib');

        try {
            DataImunisasi::create($validated);

            return redirect()
                ->route('dataimunisasi.index')
                ->with('success', 'Data imunisasi berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    /**
     * Tampilkan detail data imunisasi tertentu.
     */
    public function show($id)
    {
        try {
            $dataImunisasi = DataImunisasi::findOrFail($id);
            return view('dataimunisasi.show', compact('dataImunisasi'));
        } catch (\Exception $e) {
            return redirect()
                ->route('dataimunisasi.index')
                ->with('error', 'Data imunisasi tidak ditemukan.');
        }
    }

    /**
     * Tampilkan form untuk mengedit data imunisasi.
     */
    public function edit($id)
    {
        try {
            $dataImunisasi = DataImunisasi::findOrFail($id);
            return view('dataimunisasi.edit', compact('dataImunisasi'));
        } catch (\Exception $e) {
            return redirect()
                ->route('dataimunisasi.index')
                ->with('error', 'Data imunisasi tidak ditemukan.');
        }
    }

    /**
     * Update data imunisasi di database.
     */
    public function update(Request $request, $id)
    {
        try {
            $dataImunisasi = DataImunisasi::findOrFail($id);

            $validated = $request->validate([
                'kode_imunisasi'     => 'required|string|max:20|unique:data_imunisasis,kode_imunisasi,' . $id,
                'nama_imunisasi'     => 'required|string|max:100',
                'jenis_vaksin'       => 'nullable|string|max:100',
                'dosis'              => 'nullable|string|max:50',
                'usia_anjuran'       => 'nullable|string|max:50',
                'wajib'              => 'nullable|boolean',
                'interval_pemberian' => 'nullable|string|max:100',
                'deskripsi'          => 'nullable|string',
                'sumber_program'     => 'nullable|string|max:100',
                'catatan_khusus'     => 'nullable|string|max:150',
            ]);

            $validated['wajib'] = $request->boolean('wajib');

            $dataImunisasi->update($validated);

            return redirect()
                ->route('dataimunisasi.index')
                ->with('success', 'Data imunisasi berhasil diperbarui.');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()
                ->route('dataimunisasi.index')
                ->with('error', 'Data imunisasi tidak ditemukan.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    /**
     * Hapus data imunisasi dari database.
     */
    public function destroy($id)
    {
        try {
            $dataImunisasi = DataImunisasi::findOrFail($id);
            $dataImunisasi->delete();

            return redirect()
                ->route('dataimunisasi.index')
                ->with('success', 'Data imunisasi berhasil dihapus.');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()
                ->route('dataimunisasi.index')
                ->with('error', 'Data imunisasi tidak ditemukan.');
        } catch (\Exception $e) {
            return redirect()
                ->route('dataimunisasi.index')
                ->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
