<?php

namespace App\Http\Controllers;

use App\Models\Anak;
use App\Models\Perkembangan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PerkembanganController extends Controller
{
    public function index(Request $request)
    {
        $query = Perkembangan::with('anak')
            ->orderByDesc('tanggal');

        if ($request->filled('anak_id')) {
            $query->where('anak_id', $request->anak_id);
        }

        $perkembangans = $query->paginate(15)->withQueryString();

        $anakList = Anak::orderBy('nama_lengkap')->get(['id', 'nama_lengkap']);

        return view('perkembangan.index', compact('perkembangans', 'anakList'));
    }

    public function create()
    {
        $anakList = Anak::orderBy('nama_lengkap')
            ->get(['id', 'nama_lengkap', 'tanggal_lahir']);

        return view('perkembangan.create', compact('anakList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'anak_id'        => ['required', 'exists:anaks,id'],
            'tanggal'        => ['required', 'date'],
            'motorik_kasar'  => ['nullable', 'string', 'max:50'],
            'motorik_halus'  => ['nullable', 'string', 'max:50'],
            'bahasa'         => ['nullable', 'string', 'max:50'],
            'sosial'         => ['nullable', 'string', 'max:50'],
            'catatan'        => ['nullable', 'string'],
        ]);

        $anak = Anak::findOrFail($data['anak_id']);
        $data['usia_bulan'] = $this->hitungUsiaBulan(
            $anak->tanggal_lahir,
            $data['tanggal']
        );

        Perkembangan::create($data);

        return redirect()
            ->route('perkembangan.index')
            ->with('success', 'Data perkembangan berhasil ditambahkan.');
    }

    public function edit(Perkembangan $perkembangan)
    {
        $perkembangan->load('anak');

        $anakList = Anak::orderBy('nama_lengkap')
            ->get(['id', 'nama_lengkap', 'tanggal_lahir']);

        return view('perkembangan.edit', compact('perkembangan', 'anakList'));
    }

    public function update(Request $request, Perkembangan $perkembangan)
    {
        $data = $request->validate([
            'anak_id'        => ['required', 'exists:anaks,id'],
            'tanggal'        => ['required', 'date'],
            'motorik_kasar'  => ['nullable', 'string', 'max:50'],
            'motorik_halus'  => ['nullable', 'string', 'max:50'],
            'bahasa'         => ['nullable', 'string', 'max:50'],
            'sosial'         => ['nullable', 'string', 'max:50'],
            'catatan'        => ['nullable', 'string'],
        ]);

        $anak = Anak::findOrFail($data['anak_id']);
        $data['usia_bulan'] = $this->hitungUsiaBulan(
            $anak->tanggal_lahir,
            $data['tanggal']
        );

        $perkembangan->update($data);

        return redirect()
            ->route('perkembangan.index')
            ->with('success', 'Data perkembangan berhasil diperbarui.');
    }

    public function destroy(Perkembangan $perkembangan)
    {
        $perkembangan->delete();

        return redirect()
            ->route('perkembangan.index')
            ->with('success', 'Data perkembangan berhasil dihapus.');
    }

    private function hitungUsiaBulan($tglLahir, $tglPeriksa): ?int
    {
        if (!$tglLahir || !$tglPeriksa) return null;

        return max(
            Carbon::parse($tglLahir)->diffInMonths(Carbon::parse($tglPeriksa)),
            0
        );
    }
}
