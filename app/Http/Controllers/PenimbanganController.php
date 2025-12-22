<?php

namespace App\Http\Controllers;

use App\Models\Anak;
use App\Models\Penimbangan;
use App\Models\Perkembangan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PenimbanganController extends Controller
{
    /**
     * Daftar penimbangan
     */
    public function index(Request $request)
    {
        $query = Penimbangan::with('anak')->orderByDesc('tanggal');


        if ($request->filled('anak_id')) {
            $query->where('anak_id', $request->anak_id);
        }


        if ($request->filled('dari')) {
            $query->whereDate('tanggal', '>=', $request->dari);
        }


        if ($request->filled('sampai')) {
            $query->whereDate('tanggal', '<=', $request->sampai);
        }


        $penimbangans = $query->paginate(15)->withQueryString();

        $anakList = Anak::orderBy('nama_lengkap')->get(['id', 'nama_lengkap']);


        return view('penimbangan.index', compact('penimbangans', 'anakList'));
    }

    /**
     * Form tambah
     */
    public function create()
    {

        $anakList = Anak::orderBy('nama_lengkap')
            ->get(['id', 'nama_lengkap', 'tanggal_lahir', 'jenis_kelamin', 'nama_ibu']);


        $statusOptions = [
            'Normal', 'Gizi Kurang', 'Gizi Buruk', 'Stunting', 'Risiko Stunting'
        ];

        return view('penimbangan.create', compact('anakList', 'statusOptions'));
    }

    /**
 * Detail penimbangan
 */
public function show(Penimbangan $penimbangan)
{
    $penimbangan->load('anak');

    return view('penimbangan.show', compact('penimbangan'));
}

/**
 * Form edit penimbangan
 */
public function edit(Penimbangan $penimbangan)
{
    $anakList = Anak::orderBy('nama_lengkap')
        ->get(['id', 'nama_lengkap', 'tanggal_lahir', 'jenis_kelamin', 'nama_ibu']);

    $statusOptions = [
        'Normal', 'Gizi Kurang', 'Gizi Buruk', 'Stunting', 'Risiko Stunting'
    ];

    return view('penimbangan.edit', compact(
        'penimbangan',
        'anakList',
        'statusOptions'
    ));
}


    /**
     * SIMPAN PENIMBANGAN + PERKEMBANGAN (SDIDTK)
     */
    public function store(Request $request)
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

            // ===== SDIDTK =====
            'motorik_kasar'  => ['nullable', 'string', 'max:50'],
            'motorik_halus'  => ['nullable', 'string', 'max:50'],
            'bahasa'         => ['nullable', 'string', 'max:50'],
            'sosial'         => ['nullable', 'string', 'max:50'],
            'catatan_perkembangan' => ['nullable', 'string'],

            'z_bb_u'  => ['nullable', 'numeric'],
'z_tb_u'  => ['nullable', 'numeric'],
'z_bb_tb' => ['nullable', 'numeric'],

        ]);

        // Hitung usia bulan
        $anak = Anak::findOrFail($data['anak_id']);
        $data['usia_bulan'] = $this->hitungUsiaBulan(
            $anak->tanggal_lahir,
            $data['tanggal']
        );

        // Hitung status gizi
        $data['bb_u']  = $this->statusBBU($data['berat_badan'], $data['usia_bulan']);
        $data['tb_u']  = $this->statusTBU($data['tinggi_badan'], $data['usia_bulan']);
        $data['bb_tb'] = $this->statusBBTB($data['berat_badan'], $data['tinggi_badan']);

        // ===== SIMPAN PENIMBANGAN =====
        Penimbangan::create($data);

        // ===== SIMPAN PERKEMBANGAN (SDIDTK) =====
        if (
            $request->filled('motorik_kasar') ||
            $request->filled('motorik_halus') ||
            $request->filled('bahasa') ||
            $request->filled('sosial')
        ) {
            Perkembangan::create([
                'anak_id'       => $data['anak_id'],
                'tanggal'       => $data['tanggal'],
                'motorik_kasar' => $request->motorik_kasar,
                'motorik_halus' => $request->motorik_halus,
                'bahasa'        => $request->bahasa,
                'sosial'        => $request->sosial,
                'catatan'       => $request->catatan_perkembangan,
            ]);
        }

        return redirect()
            ->route('pemeriksaan.penimbangan')
            ->with('success', 'Data penimbangan & perkembangan berhasil ditambahkan.');
    }

    /**
     * Update penimbangan + SDIDTK
     */
    public function update(Request $request, Penimbangan $penimbangan)
    {
        $data = $request->validate([
            'anak_id'        => ['required', 'exists:anaks,id'],
            'tanggal'        => ['required', 'date'],

            'berat_badan'    => ['nullable', 'numeric'],
            'tinggi_badan'   => ['nullable', 'numeric'],
            'lingkar_kepala' => ['nullable', 'numeric'],
            'lila'           => ['nullable', 'numeric'],
            'suhu_tubuh'     => ['nullable', 'numeric'],

            'status_gizi'    => ['nullable', 'string'],
            'petugas'        => ['nullable', 'string'],
            'catatan'        => ['nullable', 'string'],

            'motorik_kasar'  => ['nullable', 'string'],
            'motorik_halus'  => ['nullable', 'string'],
            'bahasa'         => ['nullable', 'string'],
            'sosial'         => ['nullable', 'string'],
            'catatan_perkembangan' => ['nullable', 'string'],
        ]);

        $anak = Anak::findOrFail($data['anak_id']);
        $data['usia_bulan'] = $this->hitungUsiaBulan(
            $anak->tanggal_lahir,
            $data['tanggal']
        );

        $data['bb_u']  = $this->statusBBU($data['berat_badan'], $data['usia_bulan']);
        $data['tb_u']  = $this->statusTBU($data['tinggi_badan'], $data['usia_bulan']);
        $data['bb_tb'] = $this->statusBBTB($data['berat_badan'], $data['tinggi_badan']);

        $penimbangan->update($data);

        // UPDATE / CREATE PERKEMBANGAN
        Perkembangan::updateOrCreate(
            [
                'anak_id' => $data['anak_id'],
                'tanggal' => $data['tanggal'],
            ],
            [

                'motorik_kasar' => $request->motorik_kasar,
                'motorik_halus' => $request->motorik_halus,
                'bahasa'        => $request->bahasa,
                'sosial'        => $request->sosial,
                'catatan'       => $request->catatan_perkembangan,
            ]
        );

        return redirect()
            ->route('pemeriksaan.penimbangan')
            ->with('success', 'Data penimbangan & perkembangan berhasil diperbarui.');
    }

    /**
     * Hapus penimbangan
     */
    public function destroy(Penimbangan $penimbangan)
    {
        $penimbangan->delete();

        return redirect()
            ->route('pemeriksaan.penimbangan')
            ->with('success', 'Data penimbangan berhasil dihapus.');
    }

    /* ================= UTIL ================= */

    private function hitungUsiaBulan($tglLahir, $tglPeriksa): ?int
    {
        if (!$tglLahir || !$tglPeriksa) return null;
        return Carbon::parse($tglLahir)->diffInMonths(Carbon::parse($tglPeriksa));
    }

    private function statusBBU($bb, $usia)
    {
        if ($bb === null || $usia === null) return null;
        return $bb < 10 ? 'Gizi Kurang' : 'Normal';
    }

    private function statusTBU($tb, $usia)
    {
        if ($tb === null || $usia === null) return null;
        return $tb < 80 ? 'Pendek' : 'Normal';
    }

    private function statusBBTB($bb, $tb)
    {
        if ($bb === null || $tb === null) return null;
        $imt = $bb / pow($tb / 100, 2);
        return $imt < 14 ? 'Kurus' : 'Normal';
    }
}
