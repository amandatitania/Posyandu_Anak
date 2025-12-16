<?php

namespace App\Http\Controllers;

use App\Models\Anak;
use App\Models\Penimbangan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PenimbanganController extends Controller
{
    /**
     * Tampilkan daftar penimbangan (dengan filter opsional).
     * Query param yang didukung:
     * - anak_id
     * - dari (YYYY-MM-DD)
     * - sampai (YYYY-MM-DD)
     */
    public function index(Request $request)
    {
        $query = Penimbangan::with('anak')->orderByDesc('tanggal');

        // Filter berdasarkan anak
        if ($request->filled('anak_id')) {
            $query->where('anak_id', $request->anak_id);
        }

        // Filter tanggal dari
        if ($request->filled('dari')) {
            $query->whereDate('tanggal', '>=', $request->dari);
        }

        // Filter tanggal sampai
        if ($request->filled('sampai')) {
            $query->whereDate('tanggal', '<=', $request->sampai);
        }

        $penimbangans = $query->paginate(15)->withQueryString();

        // Data anak untuk dropdown filter
        $anakList = Anak::orderBy('nama_lengkap')->get(['id', 'nama_lengkap']);

        return view('penimbangan.index', compact('penimbangans', 'anakList'));
    }

    /**
     * Form tambah penimbangan.
     */
    public function create()
    {
        // Data anak untuk dropdown di form
        $anakList = Anak::orderBy('nama_lengkap')
            ->get(['id', 'nama_lengkap', 'tanggal_lahir', 'jenis_kelamin', 'nama_ibu']);

        // Opsi status gizi
        $statusOptions = [
            'Normal',
            'Gizi Kurang',
            'Gizi Buruk',
            'Stunting',
            'Risiko Stunting',
        ];

        return view('penimbangan.create', compact('anakList', 'statusOptions'));
    }

    /**
     * Simpan penimbangan baru.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'anak_id'        => ['required', 'exists:anaks,id'],
            'tanggal'        => ['required', 'date'],

            // sesuai kolom di tabel & name di form
            'berat_badan'    => ['nullable', 'numeric', 'between:0,200'],
            'tinggi_badan'   => ['nullable', 'numeric', 'between:0,250'],
            'lingkar_kepala' => ['nullable', 'numeric', 'between:0,80'],
            'lila'           => ['nullable', 'numeric', 'between:0,60'],
            'suhu_tubuh'     => ['nullable', 'numeric', 'between:30,45'],

            'status_gizi'    => ['nullable', 'string', 'max:50'],
            'petugas'        => ['nullable', 'string', 'max:100'],
            'catatan'        => ['nullable', 'string'],
        ]);

        // Hitung usia (bulan) dari tanggal lahir anak
        $anak = Anak::findOrFail($data['anak_id']);

        // Sesuaikan nama kolom tanggal lahir di tabel anaks (di kamu: 'tanggal_lahir')
        $tglLahir = $anak->tanggal_lahir ?? null;

        $data['usia_bulan'] = $this->hitungUsiaBulan($tglLahir, $data['tanggal']);

        Penimbangan::create($data);

        return redirect()
            ->route('penimbangan.index')
            ->with('success', 'Data penimbangan berhasil ditambahkan.');
    }

    /**
     * Detail satu penimbangan.
     */
    public function show(Penimbangan $penimbangan)
    {
        $penimbangan->load('anak');

        return view('penimbangan.show', compact('penimbangan'));
    }

    /**
     * Form edit penimbangan.
     */
    public function edit(Penimbangan $penimbangan)
    {
        $penimbangan->load('anak');

        $anakList = Anak::orderBy('nama_lengkap')
            ->get(['id', 'nama_lengkap', 'tanggal_lahir', 'jenis_kelamin', 'nama_ibu']);

        $statusOptions = [
            'Normal',
            'Gizi Kurang',
            'Gizi Buruk',
            'Stunting',
            'Risiko Stunting',
        ];

        return view('penimbangan.edit', compact('penimbangan', 'anakList', 'statusOptions'));
    }

    /**
     * Update penimbangan.
     */
    public function update(Request $request, Penimbangan $penimbangan)
    {
        $data = $request->validate([
            'anak_id'        => ['required', 'exists:anaks,id'],
            'tanggal'        => ['required', 'date'],

            'berat_badan'    => ['nullable', 'numeric', 'between:0,200'],
            'tinggi_badan'   => ['nullable', 'numeric', 'between:0,250'],
            'lingkar_kepala' => ['nullable', 'numeric', 'between:0,80'],
            'lila'           => ['nullable', 'numeric', 'between:0,60'],
            'suhu_tubuh'     => ['nullable', 'numeric', 'between:30,45'],

            'status_gizi'    => ['nullable', 'string', 'max:50'],
            'petugas'        => ['nullable', 'string', 'max:100'],
            'catatan'        => ['nullable', 'string'],
        ]);

        $anak = Anak::findOrFail($data['anak_id']);
        $tglLahir = $anak->tanggal_lahir ?? null;

        $data['usia_bulan'] = $this->hitungUsiaBulan($tglLahir, $data['tanggal']);

        $penimbangan->update($data);

        return redirect()
            ->route('penimbangan.index')
            ->with('success', 'Data penimbangan berhasil diperbarui.');
    }

    /**
     * Hapus penimbangan.
     */
    public function destroy(Penimbangan $penimbangan)
    {
        $penimbangan->delete();

        return redirect()
            ->route('penimbangan.index')
            ->with('success', 'Data penimbangan berhasil dihapus.');
    }

    /**
     * Util: hitung usia (bulan) dari tgl lahir & tgl pemeriksaan.
     */
    private function hitungUsiaBulan($tglLahir, $tglPeriksa): ?int
    {
        if (!$tglLahir || !$tglPeriksa) {
            return null;
        }

        $lahir   = Carbon::parse($tglLahir);
        $periksa = Carbon::parse($tglPeriksa);

        $months  = $lahir->diffInMonths($periksa);

        return max($months, 0);
    }
}
