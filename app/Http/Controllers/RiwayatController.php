<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anak;
use App\Models\Penimbangan;
use Carbon\Carbon;

class RiwayatController extends Controller
{
    /**
     * Menampilkan riwayat perkembangan anak (grafik & tabel)
     */
    public function perkembangan(Request $request)
    {
        // Daftar anak untuk dropdown
        $anak = Anak::orderBy('nama_lengkap', 'asc')->get();

        $selectedId    = $request->input('anak_id');
        $selectedAnak  = null;
        $riwayat       = collect();

        // Data untuk grafik
        $labels    = [];
        $bbSeries  = [];
        $tbSeries  = [];
        $lkSeries  = [];

        if ($selectedId) {
            // Ambil data anak yang dipilih
            $selectedAnak = Anak::find($selectedId);

            // Ambil riwayat penimbangan anak tsb
            $riwayat = Penimbangan::where('anak_id', $selectedId)
                ->orderBy('tanggal', 'asc')
                ->get();

            // Label tanggal (untuk Chart.js), format: 01 Jan 2025
            $labels = $riwayat->map(function ($row) {
                return optional($row->tanggal)->format('d M Y');
            });

            // Series data antropometri
            $bbSeries = $riwayat->pluck('berat_badan');
            $tbSeries = $riwayat->pluck('tinggi_badan');
            $lkSeries = $riwayat->pluck('lingkar_kepala');
        }

        return view('riwayat.perkembangan', compact(
            'anak',
            'selectedId',
            'selectedAnak',
            'riwayat',
            'labels',
            'bbSeries',
            'tbSeries',
            'lkSeries'
        ));
    }

    /**
     * Menampilkan pantauan gizi anak berdasarkan data penimbangan terakhir.
     * Versi sederhana (indikator BB/U, TB/U, BB/TB secara kasar).
     */
    public function gizi()
    {
        // Ambil semua anak beserta penimbangan (diurutkan dari terbaru)
        $anak = Anak::with(['penimbangan' => function ($q) {
            $q->orderByDesc('tanggal');
        }])->get();

        $gizi = [];

        foreach ($anak as $a) {
            $last = $a->penimbangan->first(); // penimbangan terakhir

            if ($last) {
                // Usia dalam bulan:
                // 1) coba pakai usia_bulan di tabel penimbangan
                // 2) kalau null, hitung dari tanggal_lahir anak
                $usiaBulan = $last->usia_bulan;

                if (is_null($usiaBulan) && !empty($a->tanggal_lahir)) {
                    try {
                        $usiaBulan = Carbon::parse($a->tanggal_lahir)
                            ->diffInMonths($last->tanggal);
                    } catch (\Throwable $e) {
                        $usiaBulan = null;
                    }
                }

                // Hitung status gizi sederhana (placeholder),
                // nanti bisa diganti pakai Z-score WHO
                $status_bbu  = $this->statusBBU($last->berat_badan, $usiaBulan);
                $status_tbu  = $this->statusTBU($last->tinggi_badan, $usiaBulan);
                $status_bbtb = $this->statusBBTB($last->berat_badan, $last->tinggi_badan);

                // Sesuaikan nama properti dengan yang dipakai di Blade:
                // - gunakan 'usia' (bukan 'umur_bulan')
                $gizi[] = (object) [
                    'nama_anak'    => $a->nama_lengkap ?? $a->nama,
                    'usia'         => $a->umur ?? $usiaBulan,               // <--- dipakai di Blade
                    'bb'           => $last->berat_badan,
                    'tb'           => $last->tinggi_badan,
                    'status_bbu'   => $status_bbu,
                    'status_tbu'   => $status_tbu,
                    'status_bbtb'  => $status_bbtb,
                    'status_gizi'  => $last->status_gizi,
                ];
            }
        }

        return view('riwayat.gizi', compact('gizi'));
    }

    /* ----------------------------------------------------
     | Fungsi pembantu: hitung status gizi sederhana
     | (sementara; bisa diganti memakai Z-score WHO)
     ---------------------------------------------------- */

    private function statusBBU($bb, $usiaBulan)
    {
        if (is_null($bb) || is_null($usiaBulan)) {
            return '-';
        }

        // Contoh logika kasar (bukan standar resmi WHO)
        if ($usiaBulan <= 12 && $bb < 7) {
            return 'Gizi Kurang';
        }

        if ($usiaBulan <= 12 && $bb >= 7 && $bb <= 10) {
            return 'Gizi Baik';
        }

        if ($usiaBulan > 12 && $bb < 9) {
            return 'Gizi Kurang';
        }

        if ($bb > 20) {
            return 'Gizi Lebih';
        }

        return 'Gizi Baik';
    }

    private function statusTBU($tb, $usiaBulan)
    {
        if (is_null($tb) || is_null($usiaBulan)) {
            return '-';
        }

        // Contoh logika kasar
        if ($usiaBulan <= 12 && $tb < 65) {
            return 'Pendek';
        }

        if ($tb >= 65 && $tb <= 80) {
            return 'Normal';
        }

        return 'Tinggi';
    }

    private function statusBBTB($bb, $tb)
    {
        if (empty($bb) || empty($tb)) {
            return '-';
        }

        $imt = $bb / pow($tb / 100, 2); // IMT = kg/m2

        if ($imt < 14) {
            return 'Gizi Kurang';
        }

        if ($imt >= 14 && $imt <= 18) {
            return 'Gizi Baik';
        }

        return 'Gizi Lebih';
    }
}
