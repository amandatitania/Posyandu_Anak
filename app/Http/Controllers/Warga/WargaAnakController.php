<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Anak;
use Illuminate\Support\Facades\Auth;

class WargaAnakController extends Controller
{
    /**
     * Tampilkan semua data anak milik warga yang sedang login.
     */
    public function index()
    {
        $user = Auth::user();

        /**
         * ==================================================
         * 🔗 AUTO-LINK ANAK KE USER (JIKA BELUM)
         * ==================================================
         */
        if ($user->role === 'warga' && !empty($user->nik_warga)) {
            Anak::where('nik_ibu', $user->nik_warga)
                ->whereNull('user_id')
                ->update([
                    'user_id' => $user->id
                ]);
        }

        /**
         * ==================================================
         * 1. AMBIL SEMUA ANAK BERDASARKAN NIK IBU
         * ==================================================
         */
        $anaks = Anak::where('nik_ibu', $user->nik_warga)
            ->orderBy('nama_lengkap', 'asc')
            ->get();

        /**
         * ==================================================
         * 2. RINGKASAN DATA
         * ==================================================
         */
        $totalAnak  = $anaks->count();
        $totalLaki  = $anaks->where('jenis_kelamin', 'L')->count();
        $totalPerem = $anaks->where('jenis_kelamin', 'P')->count();

        return view('warga.anak.index', [
            'anaks'       => $anaks,
            'totalAnak'   => $totalAnak,
            'totalLaki'   => $totalLaki,
            'totalPerem'  => $totalPerem,
        ]);
    }
}
