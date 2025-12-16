<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Anak;
use App\Models\Penimbangan;
use App\Models\Imunisasi;
use Illuminate\Support\Facades\Auth;

class WargaLaporanController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // ============================
        // 1. Ambil semua anak milik user ini
        // ============================
        $anaks = Anak::where('user_id', $user->id)
            ->orderBy('nama_lengkap')
            ->get();

        // ============================
        // 2. Ringkasan per anak
        // ============================
        $ringkasan = [];

        foreach ($anaks as $anak) {
            $lastCheck = Penimbangan::where('anak_id', $anak->id)
                ->orderByDesc('tanggal')
                ->first();

            $totalPenimbangan = Penimbangan::where('anak_id', $anak->id)->count();
            $totalImunisasi   = Imunisasi::where('anak_id', $anak->id)->count();

            $ringkasan[] = [
                'anak'             => $anak,
                'lastCheck'        => $lastCheck,
                'totalPenimbangan' => $totalPenimbangan,
                'totalImunisasi'   => $totalImunisasi,
            ];
        }

        // ============================
        // 3. (Opsional) Data seperti laporan admin,
        //    tapi khusus anak milik user ini
        // ============================
        $query = Penimbangan::with('anak')
            ->whereHas('anak', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });

        $chartData = (clone $query)
            ->orderBy('tanggal', 'asc')
            ->get();

        // Distribusi status gizi khusus anak user ini
        $chartGizi = [
            $chartData->where('status_gizi','Normal')->count(),
            $chartData->where('status_gizi','Gizi Kurang')->count(),
            $chartData->where('status_gizi','Gizi Buruk')->count(),
            $chartData->where('status_gizi','Stunting')->count(),
        ];

        $malePoints   = [];
        $femalePoints = [];

        foreach ($chartData as $row) {
            if (is_null($row->usia_bulan) || is_null($row->berat_badan) || is_null($row->tinggi_badan)) {
                continue;
            }

            $usia = round($row->usia_bulan, 1);

            if (optional($row->anak)->jenis_kelamin === 'L') {
                $malePoints[] = [
                    'usia' => $usia,
                    'bb'   => $row->berat_badan,
                    'tb'   => $row->tinggi_badan,
                ];
            } elseif (optional($row->anak)->jenis_kelamin === 'P') {
                $femalePoints[] = [
                    'usia' => $usia,
                    'bb'   => $row->berat_badan,
                    'tb'   => $row->tinggi_badan,
                ];
            }
        }

        return view('warga.laporan.index', [
            'ringkasan'    => $ringkasan,
            'chartGizi'    => $chartGizi,
            'malePoints'   => $malePoints,
            'femalePoints' => $femalePoints,
        ]);
    }
}
