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

        // 1. Ambil semua anak milik user
        $anak = Anak::where('user_id', $user->id)
            ->orderBy('nama_lengkap')
            ->get();

        $anakAktif = $anak->first();

        $tanggal        = [];
        $berat          = [];
        $tinggi         = [];
        $lastCheck      = null;
        $riwayatCount   = 0;
        $totalImunisasi = 0;

        if ($anakAktif) {
            // 2. Riwayat penimbangan anak aktif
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

            $berat  = $riwayat->pluck('bb')->toArray();
            $tinggi = $riwayat->pluck('tb')->toArray();

            $lastCheck = $riwayat->last();

            // 3. Total imunisasi anak aktif
            $totalImunisasi = Imunisasi::where('anak_id', $anakAktif->id)->count();
        }

        // 4. Event untuk kalender
        $events = Event::orderBy('tanggal', 'asc')->get();

        $calendarEvents = $events->map(function ($e) {
            $tanggal = $e->tanggal instanceof Carbon
                ? $e->tanggal
                : Carbon::parse($e->tanggal);

            // === Fallback judul: pakai field yang ada ===
            $judulEvent =
                $e->judul
                ?? $e->nama_kegiatan
                ?? $e->title
                ?? 'Kegiatan Posyandu';

            $deskripsi =
                $e->deskripsi
                ?? $e->keterangan
                ?? null;

            return [
                'date'        => $tanggal->format('Y-m-d'),
                'title'       => $judulEvent,
                'description' => $deskripsi,
            ];
        })->values();

        // 5. Event terdekat untuk list di samping kalender
        $upcomingEvents = Event::whereDate('tanggal', '>=', now()->toDateString())
            ->orderBy('tanggal', 'asc')
            ->take(3)
            ->get();

        return view('warga.dashboard', [
            'anak'            => $anak,
            'anakAktif'       => $anakAktif,
            'tanggal'         => $tanggal,
            'berat'           => $berat,
            'tinggi'          => $tinggi,
            'lastCheck'       => $lastCheck,
            'riwayatCount'    => $riwayatCount,
            'totalImunisasi'  => $totalImunisasi,
            'calendarEvents'  => $calendarEvents,
            'upcomingEvents'  => $upcomingEvents,
        ]);
    }
}
