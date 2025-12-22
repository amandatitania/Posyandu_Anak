<?php

namespace App\Http\Controllers;

use App\Models\DataPenimbangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class DataPenimbanganController extends Controller
{
    /**
     * Daftar kategori standar (bisa dipakai di form).
     */
    private $kategoriList = [
        'Antropometri',
        'Gizi',
        'Perkembangan',
        'Kesehatan',
        'Klinis'
    ];

    /**
     * Daftar satuan standar.
     */
    private $satuanList = [
        'kg',
        'cm',
        'mm',
        'g',
        '°C',
        'z-score',
        'persen',
        'index'
    ];

    /**
     * INDEX – List master indikator.
     */
    public function index(Request $request)
    {
        $q = trim($request->q);

        $dataPenimbangans = DataPenimbangan::query()
            ->when($q, function ($query) use ($q) {
                $query->where('kode_penimbangan', 'like', "%$q%")
                      ->orWhere('nama_penimbangan', 'like', "%$q%")
                      ->orWhere('kategori', 'like', "%$q%");
            })
            ->orderBy('kode_penimbangan')
            ->paginate(15)
            ->withQueryString();

        return view('datapenimbangan.index', [
            'dataPenimbangans' => $dataPenimbangans,
            'q'                 => $q,
        ]);
    }

    /**
     * CREATE – Form tambah indikator.
     */
    public function create()
    {
        return view('datapenimbangan.create', [
            'kategoriList' => $this->kategoriList,
            'satuanList'   => $this->satuanList,
        ]);
    }

    /**
     * STORE – Simpan indikator baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_penimbangan' => ['required', 'max:50', 'unique:data_penimbangans'],
            'nama_penimbangan' => ['required', 'max:150'],
            'kategori'         => ['nullable', Rule::in($this->kategoriList)],
            'satuan'           => ['nullable', Rule::in($this->satuanList)],
            'batas_normal_min' => ['nullable', 'numeric'],
            'batas_normal_max' => ['nullable', 'numeric'],
            'wajib'            => ['nullable', 'boolean'],
            'deskripsi'        => ['nullable', 'string'],
        ]);

        // Logika batas normal
        if (
            !is_null($validated['batas_normal_min'] ?? null) &&
            !is_null($validated['batas_normal_max'] ?? null) &&
            $validated['batas_normal_min'] > $validated['batas_normal_max']
        ) {
            return back()->withErrors(['batas_normal_min' => 'Batas minimal tidak boleh lebih besar dari batas maksimal.'])
                         ->withInput();
        }

        $validated['wajib'] = (bool) ($validated['wajib'] ?? false);
        $validated['created_by'] = Auth::id();

        try {
            DataPenimbangan::create($validated);

            return redirect()
                ->route('datapenimbangan.index')
                ->with('success', 'Indikator berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    /**
     * SHOW – Detail indikator.
     */
    public function show(DataPenimbangan $datapenimbangan)
    {
        return view('datapenimbangan.show', ['data' => $datapenimbangan]);
    }

    /**
     * EDIT – Form edit indikator.
     */
    public function edit(DataPenimbangan $datapenimbangan)
    {
        return view('datapenimbangan.edit', [
            'data'         => $datapenimbangan,
            'kategoriList' => $this->kategoriList,
            'satuanList'   => $this->satuanList,
        ]);
    }

    /**
     * UPDATE – Simpan edit.
     */
    public function update(Request $request, DataPenimbangan $datapenimbangan)
    {
        $validated = $request->validate([
            'kode_penimbangan' => [
                'required',
                'max:50',
                Rule::unique('data_penimbangans')->ignore($datapenimbangan->id)
            ],
            'nama_penimbangan' => ['required', 'max:150'],
            'kategori'         => ['nullable', Rule::in($this->kategoriList)],
            'satuan'           => ['nullable', Rule::in($this->satuanList)],
            'batas_normal_min' => ['nullable', 'numeric'],
            'batas_normal_max' => ['nullable', 'numeric'],
            'wajib'            => ['nullable', 'boolean'],
            'deskripsi'        => ['nullable', 'string'],
        ]);

        if (
            !is_null($validated['batas_normal_min'] ?? null) &&
            !is_null($validated['batas_normal_max'] ?? null) &&
            $validated['batas_normal_min'] > $validated['batas_normal_max']
        ) {
            return back()->withErrors(['batas_normal_min' => 'Batas minimal tidak boleh lebih besar dari batas maksimal.'])
                         ->withInput();
        }

        $validated['wajib'] = (bool) ($validated['wajib'] ?? false);

        try {
            $datapenimbangan->update($validated);

            return redirect()
                ->route('datapenimbangan.index')
                ->with('success', 'Indikator berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    /**
     * DELETE.
     */
    public function destroy(DataPenimbangan $datapenimbangan)
    {
        try {
            $datapenimbangan->delete();

            return redirect()
                ->route('datapenimbangan.index')
                ->with('success', 'Indikator berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()
                ->route('datapenimbangan.index')
                ->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
