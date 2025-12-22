<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anak;
use App\Models\Penimbangan;
use App\Models\Perkembangan;
use Carbon\Carbon;

class RiwayatController extends Controller
{
    /**
     * Menampilkan riwayat perkembangan anak
     * - Grafik & tabel antropometri
     * - Tabel perkembangan (SDIDTK)
     */
    public function perkembangan(Request $request)
    {
        // Dropdown anak
        $anak = Anak::orderBy('nama_lengkap', 'asc')->get();

        $selectedId   = $request->input('anak_id');
        $selectedAnak = null;

        // =============================
        // DATA PENIMBANGAN (ANTROPOMETRI)
        // =============================
        $riwayatPenimbangan = collect();

        // =============================
        // DATA PERKEMBANGAN (SDIDTK)
        // =============================
        $riwayatPerkembangan = collect();

        // Data grafik
        $labels   = [];
        $bbSeries = [];
        $tbSeries = [];
        $lkSeries = [];

        if ($selectedId) {

            $selectedAnak = Anak::find($selectedId);

            // ---- Riwayat Penimbangan ----
            $riwayatPenimbangan = Penimbangan::where('anak_id', $selectedId)
                ->orderBy('tanggal', 'asc')
                ->get();

            // ---- Riwayat Perkembangan (SDIDTK) ----
            $riwayatPerkembangan = Perkembangan::where('anak_id', $selectedId)
                ->orderBy('tanggal', 'asc')
                ->get();

            // ---- Grafik ----
            $labels = $riwayatPenimbangan->map(function ($row) {
                return optional($row->tanggal)->format('d M Y');
            });

            $bbSeries = $riwayatPenimbangan->pluck('berat_badan');
            $tbSeries = $riwayatPenimbangan->pluck('tinggi_badan');
            $lkSeries = $riwayatPenimbangan->pluck('lingkar_kepala');
        }

        return view('riwayat.perkembangan', compact(
            'anak',
            'selectedId',
            'selectedAnak',
            'riwayatPenimbangan',
            'riwayatPerkembangan',
            'labels',
            'bbSeries',
            'tbSeries',
            'lkSeries'
        ));
    }

    /**
     * Pantauan gizi anak (berdasarkan penimbangan terakhir)
     */
    public function gizi()
    {

        $anak = Anak::with(['penimbangan' => function ($q) {
            $q->orderByDesc('tanggal');
        }])->get();

        $gizi = [];

        foreach ($anak as $a) {
            $last = $a->penimbangan->first();


            if ($last) {

                $usiaBulan = $last->usia_bulan;

                if (is_null($usiaBulan) && !empty($a->tanggal_lahir)) {
                    try {
                        $usiaBulan = Carbon::parse($a->tanggal_lahir)
                            ->diffInMonths($last->tanggal);
                    } catch (\Throwable $e) {
                        $usiaBulan = null;
                    }
                }



                $gizi[] = (object) [
                    'nama_anak'   => $a->nama_lengkap ?? '-',
                    'usia'        => $usiaBulan,
                    'bb'          => $last->berat_badan,
                    'tb'          => $last->tinggi_badan,
                    'bb_u'        => $last->bb_u,
                    'tb_u'        => $last->tb_u,
                    'bb_tb'       => $last->bb_tb,
                    'status_gizi' => $last->status_gizi,
                ];
            }
        }

        return view('riwayat.gizi', compact('gizi'));
    }

    
}
