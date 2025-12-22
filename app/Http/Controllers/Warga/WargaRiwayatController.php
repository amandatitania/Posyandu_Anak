<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Anak;
use App\Models\Penimbangan;
use App\Models\Imunisasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WargaRiwayatController extends Controller
{
    /**
     * Tampilkan riwayat pemeriksaan (penimbangan & imunisasi)
     * untuk anak warga berdasarkan ANAK AKTIF (SESSION).
     */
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

        /**
         * ==================================================
         * 2. SIMPAN ANAK AKTIF KE SESSION (JIKA ADA DI QUERY)
         * ==================================================
         */
        if ($request->filled('anak_id')) {
            // Pastikan anak yang dipilih memang milik warga
            if ($anaks->contains('id', (int) $request->anak_id)) {
                session(['anak_aktif_id' => (int) $request->anak_id]);
            }
        }

        /**
         * ==================================================
         * 3. TENTUKAN ANAK AKTIF (SESSION → DEFAULT)
         * ==================================================
         */
        $anakAktif = null;

        if ($anaks->isNotEmpty()) {
            $anakAktif =
                $anaks->firstWhere('id', session('anak_aktif_id'))
                ?? $anaks->first();
        }

        /**
         * ==================================================
         * 4. AMBIL RIWAYAT BERDASARKAN ANAK AKTIF
         * ==================================================
         */
        $riwayatPenimbangan = collect();
        $riwayatImunisasi   = collect();

        if ($anakAktif) {
            $riwayatPenimbangan = Penimbangan::where('anak_id', $anakAktif->id)
                ->orderByDesc('tanggal')
                ->get();

            $riwayatImunisasi = Imunisasi::where('anak_id', $anakAktif->id)
                ->orderByDesc('tanggal')
                ->get();
        }

        /**
         * ==================================================
         * RETURN VIEW
         * ==================================================
         */
        return view('warga.riwayat.index', [
            'anaks'              => $anaks,
            'anakAktif'          => $anakAktif,
            'riwayatPenimbangan' => $riwayatPenimbangan,
            'riwayatImunisasi'   => $riwayatImunisasi,
        ]);
    }
}
