<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Anak;
use App\Models\Penimbangan;
use App\Models\Imunisasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class WargaLaporanController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        /**
         * ==================================================
         * 1. AMBIL SEMUA ANAK MILIK WARGA (BERDASARKAN NIK IBU)
         * ==================================================
         */
        $anaks = Anak::where('nik_ibu', $user->nik_warga)
            ->orderBy('nama_lengkap', 'asc')
            ->get();

        if ($anaks->isEmpty()) {
            return view('warga.laporan.index', [
                'anaks'       => collect(),
                'anakAktif'   => null,
                'ringkasan'   => [],
                'riwayat'     => collect(),
                'tanggal'     => [],
                'berat_badan'       => [],
                'tinggi_badan'      => [],
            ]);
        }

        /**
         * ==================================================
         * 2. TENTUKAN ANAK AKTIF (DARI DROPDOWN)
         * ==================================================
         */
        $anakAktif = $anaks->first(); // default

        if ($request->filled('anak_id')) {
            $selected = $anaks->where('id', $request->anak_id)->first();
            if ($selected) {
                $anakAktif = $selected;
            }
        }

        /**
         * ==================================================
         * 3. DATA RIWAYAT PENIMBANGAN ANAK AKTIF
         * ==================================================
         */
        $riwayat = Penimbangan::where('anak_id', $anakAktif->id)
            ->orderBy('tanggal', 'asc')
            ->get();

        /**
         * ==================================================
         * 4. DATA UNTUK GRAFIK
         * ==================================================
         */
        $tanggal = $riwayat->pluck('tanggal')
            ->map(fn ($t) =>
                $t instanceof Carbon
                    ? $t->format('d M')
                    : Carbon::parse($t)->format('d M')
            )
            ->toArray();

        $berat  = $riwayat->pluck('berat_badan')->toArray();
        $tinggi = $riwayat->pluck('tinggi_badan')->toArray();

        /**
         * ==================================================
         * 5. RINGKASAN ANAK AKTIF
         * ==================================================
         */
        $lastCheck = $riwayat->last();

        $ringkasan = [[
            'anak'             => $anakAktif,
            'lastCheck'        => $lastCheck,
            'totalPenimbangan' => $riwayat->count(),
            'totalImunisasi'   => Imunisasi::where('anak_id', $anakAktif->id)->count(),
        ]];

        /**
         * ==================================================
         * 6. RETURN KE VIEW
         * ==================================================
         */
        return view('warga.laporan.index', [
            'anaks'     => $anaks,
            'anakAktif' => $anakAktif,
            'ringkasan' => $ringkasan,
            'riwayat'   => $riwayat,
            'tanggal'   => $tanggal,
            'berat_badan'     => $berat,
            'tinggi_badan'    => $tinggi,
        ]);
    }
}
