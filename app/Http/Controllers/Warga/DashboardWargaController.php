<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Anak;
use App\Models\Penimbangan;
use App\Models\Imunisasi;
use App\Models\Event;
use Carbon\Carbon;

class DashboardWargaController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        /**
         * ==================================================
         * 🔗 AUTO-LINK DATA ANAK KE USER (BERDASARKAN NIK IBU)
         * ==================================================
         */
        if ($user->role === 'warga' && !empty($user->nik_warga)) {
            Anak::where('nik_ibu', $user->nik_warga)
                ->whereNull('user_id')
                ->update(['user_id' => $user->id]);
        }

        /**
         * ==================================================
         * 1. AMBIL SEMUA ANAK MILIK WARGA
         * ==================================================
         */
        $anak = Anak::where('nik_ibu', $user->nik_warga)
            ->orderBy('nama_lengkap', 'asc')
            ->get();

        /**
         * ==================================================
         * 2. SIMPAN ANAK AKTIF KE SESSION (DARI DROPDOWN)
         * ==================================================
         */
        if (request()->filled('anak_id')) {
            session(['anak_aktif_id' => request('anak_id')]);
        }

        /**
         * ==================================================
         * 3. TENTUKAN ANAK AKTIF (SESSION → DEFAULT)
         * ==================================================
         */
        $anakAktif = null;

        if ($anak->count() > 0) {
            $anakAktif =
                $anak->firstWhere('id', session('anak_aktif_id'))
                ?? $anak->first();
        }

        /**
         * ==================================================
         * INIT DEFAULT VALUE
         * ==================================================
         */
        $tanggal        = [];
        $berat          = [];
        $tinggi         = [];
        $lastCheck      = null;
        $riwayatCount   = 0;
        $totalImunisasi = 0;

        /**
         * ==================================================
         * 4. DATA PENIMBANGAN ANAK AKTIF
         * ==================================================
         */
        if ($anakAktif) {

            $riwayat = Penimbangan::where('anak_id', $anakAktif->id)
                ->orderBy('tanggal', 'asc')
                ->get();

            $riwayatCount = $riwayat->count();

            $tanggal = $riwayat->pluck('tanggal')
                ->map(function ($t) {
                    return $t instanceof Carbon
                        ? $t->format('d M')
                        : Carbon::parse($t)->format('d M');
                })
                ->toArray();

            $berat  = $riwayat->pluck('berat_badan')->toArray();
            $tinggi = $riwayat->pluck('tinggi_badan')->toArray();

            $lastCheck = $riwayat->last();

            $totalImunisasi = Imunisasi::where('anak_id', $anakAktif->id)->count();
        }

        /**
         * ==================================================
         * 5. EVENT UNTUK KALENDER
         * ==================================================
         */
        $calendarEvents = Event::orderBy('tanggal', 'asc')
            ->get()
            ->map(function ($e) {
                $tanggal = $e->tanggal instanceof Carbon
                    ? $e->tanggal
                    : Carbon::parse($e->tanggal);

                return [
                    'date'        => $tanggal->format('Y-m-d'),
                    'title'       => $e->judul
                        ?? $e->nama_kegiatan
                        ?? 'Kegiatan Posyandu',
                    'description' => $e->deskripsi
                        ?? $e->keterangan
                        ?? null,
                ];
            });

        /**
         * ==================================================
         * 6. EVENT TERDEKAT
         * ==================================================
         */
        $upcomingEvents = Event::whereDate('tanggal', '>=', now()->toDateString())
            ->orderBy('tanggal', 'asc')
            ->limit(3)
            ->get();

        /**
         * ==================================================
         * RETURN VIEW
         * ==================================================
         */
        return view('warga.dashboard', compact(
            'anak',
            'anakAktif',
            'tanggal',
            'berat',
            'tinggi',
            'lastCheck',
            'riwayatCount',
            'totalImunisasi',
            'calendarEvents',
            'upcomingEvents'
        ));
    }
}
