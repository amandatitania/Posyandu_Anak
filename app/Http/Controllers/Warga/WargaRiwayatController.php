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
     * Tampilkan riwayat pemeriksaan (penimbangan & imunisasi) untuk anak warga.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Ambil semua anak milik user
        $anaks = Anak::where('user_id', $user->id)
            ->orderBy('nama_lengkap')
            ->get();

        $anakAktif = null;
        $riwayatPenimbangan = collect();
        $riwayatImunisasi   = collect();

        if ($anaks->isNotEmpty()) {
            // Jika ada anak_id di query, gunakan itu. Kalau tidak, pakai anak pertama.
            $anakAktif = $anaks->where('id', $request->get('anak_id'))->first()
                ?? $anaks->first();

            // Riwayat penimbangan
            $riwayatPenimbangan = Penimbangan::where('anak_id', $anakAktif->id)
                ->orderByDesc('tanggal')
                ->get();

            // Riwayat imunisasi
            $riwayatImunisasi = Imunisasi::where('anak_id', $anakAktif->id)
                ->orderByDesc('tanggal')
                ->get();
        }

        return view('warga.riwayat.index', [
            'anaks'              => $anaks,
            'anakAktif'          => $anakAktif,
            'riwayatPenimbangan' => $riwayatPenimbangan,
            'riwayatImunisasi'   => $riwayatImunisasi,
        ]);
    }
}
