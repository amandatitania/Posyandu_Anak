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

        // Ambil semua anak yang dimiliki user ini
        $anaks = Anak::where('user_id', $user->id)
            ->orderBy('nama_lengkap')
            ->get();

        // Beberapa ringkasan sederhana
        $totalAnak    = $anaks->count();
        $totalLaki    = $anaks->where('jenis_kelamin', 'L')->count();
        $totalPerem   = $anaks->where('jenis_kelamin', 'P')->count();

        return view('warga.anak.index', [
            'anaks'         => $anaks,
            'totalAnak'     => $totalAnak,
            'totalLaki'     => $totalLaki,
            'totalPerem'    => $totalPerem,
        ]);
    }
}
