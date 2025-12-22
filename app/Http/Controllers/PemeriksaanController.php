<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anak;
use App\Models\Penimbangan;
use Carbon\Carbon;

class PemeriksaanController extends Controller
{
    public function imunisasi()
    {
        return view('pemeriksaan.imunisasi');
    }

    /**
     * GET: tampil tabel + form
     */
    public function penimbangan()
    {
        $penimbangans = Penimbangan::with('anak')
            ->orderBy('tanggal', 'desc')
            ->get();

        $anakList = Anak::orderBy('nama_lengkap')
            ->get(['id', 'nama_lengkap', 'tanggal_lahir', 'jenis_kelamin', 'nama_ibu']);

        $statusOptions = [
            'Normal',
            'Gizi Kurang',
            'Gizi Buruk',
            'Stunting',
            'Risiko Stunting',
        ];

        $sdidtkOptions = [
            'S' => 'Sesuai',
            'M' => 'Meragukan',
            'P' => 'Penyimpangan',
        ];

        return view('pemeriksaan.penimbangan', compact(
            'penimbangans',
            'anakList',
            'statusOptions',
            'sdidtkOptions'
        ));
    }

    /**
     * POST: simpan penimbangan baru dari form di halaman yang sama
     */
    public function simpanPenimbangan(Request $request)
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

            // Status SDIDTK (S/M/P)
            'motorik_kasar'  => ['nullable', 'string', 'max:50'],
            'motorik_halus'  => ['nullable', 'string', 'max:50'],
            'bahasa'         => ['nullable', 'string', 'max:50'],
            'sosial'=> ['nullable', 'string', 'max:50'],


            // Detail SDIDTK (tidak disimpan sebagai kolom sendiri)
            'ket_motorik_kasar' => ['nullable', 'string'],
            'ket_motorik_halus' => ['nullable', 'string'],
            'ket_bahasa'        => ['nullable', 'string'],
            'ket_sosial' => ['nullable', 'string'],

                        // ===== WHO Z-Score & Kategori =====
            'z_bb_u'   => ['nullable', 'numeric'],
            'z_tb_u'   => ['nullable', 'numeric'],
            'z_bb_tb'  => ['nullable', 'numeric'],
            'bb_u'     => ['nullable', 'string', 'max:50'],
            'tb_u'     => ['nullable', 'string', 'max:50'],
            'bb_tb'    => ['nullable', 'string', 'max:50'],


        ]);



        // Hitung usia (bulan)
        $anak = Anak::findOrFail($data['anak_id']);
        $tglLahir = $anak->tanggal_lahir ?? null;
        $data['usia_bulan'] = $this->hitungUsiaBulan($tglLahir, $data['tanggal']);

        // Rangkai catatan detail perkembangan
        $catatanParts = [];

        if (!empty($data['catatan'])) {
            $catatanParts[] = "Catatan Umum: ".$data['catatan'];
        }

        if ($request->filled('ket_motorik_kasar')) {
            $catatanParts[] = "Motorik Kasar: ".$request->ket_motorik_kasar;
        }
        if ($request->filled('ket_motorik_halus')) {
            $catatanParts[] = "Motorik Halus: ".$request->ket_motorik_halus;
        }
        if ($request->filled('ket_bahasa')) {
            $catatanParts[] = "Bahasa: ".$request->ket_bahasa;
        }
        if ($request->filled('ket_sosial')) {
            $catatanParts[] = "Sosial & Kemandirian: ".$request->ket_sosial;
        }

        $data['catatan'] = $catatanParts ? implode("\n", $catatanParts) : null;

        Penimbangan::create($data);

        return redirect()
            ->route('pemeriksaan.penimbangan')
            ->with('success', 'Data penimbangan berhasil ditambahkan.');
    }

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
