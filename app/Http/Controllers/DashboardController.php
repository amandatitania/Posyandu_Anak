<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anak;
use App\Models\Event;
use App\Models\Penimbangan;
use App\Models\Imunisasi;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // ==========================================
        // 1. STATISTIK UTAMA
        // ==========================================
        $totalAnak      = Anak::count();
        $totalLaki      = Anak::where('jenis_kelamin','L')->count();
        $totalPerempuan = Anak::where('jenis_kelamin','P')->count();

        // Anak stunting unik
        $stunting = Penimbangan::where('status_gizi','Stunting')
            ->distinct('anak_id')
            ->count('anak_id');

        $totalEvent =  Event::count();



        // ==========================================
        // 2. GRAFIK STUNTING – 6 BULAN TERAKHIR
        // ==========================================

        $awal  = now()->subMonths(5)->startOfMonth();
        $akhir = now()->endOfMonth();

        // Ambil data mentah dari DB
        $rawGrafik = Penimbangan::selectRaw('DATE_FORMAT(tanggal,"%Y-%m") as ym, COUNT(DISTINCT anak_id) as jml')
            ->where('status_gizi','Stunting')
            ->whereBetween('tanggal', [$awal, $akhir])
            ->groupBy('ym')
            ->orderBy('ym')
            ->pluck('jml','ym');

        // Susun 6 bulan terakhir sebagai key referensi
        $bulanKeys = collect(range(5,0))->map(fn($i) => now()->subMonths($i)->format('Y-m'));

        // Hasil final grafik stunting
        $grafikStunting = $bulanKeys->map(fn($k) => $rawGrafik[$k] ?? 0)->values();

        // LABEL bulan (Jan, Feb, dst)
        $labelsStunting = collect(range(5,0))
            ->map(fn($i) => now()->subMonths($i)->translatedFormat('M'));


        // ==========================================
        // 3. DONUT STATUS GIZI
        // ==========================================
        $statusDistribusi = [
            'Normal'      => Penimbangan::where('status_gizi','Normal')->count(),
            'Gizi Kurang' => Penimbangan::where('status_gizi','Gizi Kurang')->count(),
            'Gizi Buruk'  => Penimbangan::where('status_gizi','Gizi Buruk')->count(),
            'Stunting'    => Penimbangan::where('status_gizi','Stunting')->count(),
        ];


        // ==========================================
        // 4. GRAFIK STUNTING BERDASARKAN JENIS KELAMIN
        // ==========================================
        $stuntingGender = [
            'L' => Penimbangan::where('status_gizi','Stunting')
                    ->whereHas('anak', fn($q)=> $q->where('jenis_kelamin','L'))
                    ->distinct('anak_id')
                    ->count(),

            'P' => Penimbangan::where('status_gizi','Stunting')
                    ->whereHas('anak', fn($q)=> $q->where('jenis_kelamin','P'))
                    ->distinct('anak_id')
                    ->count(),
        ];


        // ==========================================
        // 5. RECENT EVENT
        // ==========================================
        $recentEvent = Event::orderByDesc('tanggal')
            ->limit(5)
            ->get();


        // ==========================================
        // 6. ANALISIS & REKOMENDASI
        // ==========================================

        // Prevalensi (%) = anak stunting / total anak
        $prevalensiStunting = $totalAnak > 0
            ? round(($stunting / $totalAnak) * 100, 1)
            : 0;

        // Cakupan timbang bulan ini
        $anakDitimbangBulanIni = Penimbangan::whereBetween('tanggal',
                [now()->startOfMonth(), now()->endOfMonth()]
            )
            ->distinct('anak_id')
            ->count();

        $cakupanTimbang = $totalAnak > 0
            ? round(($anakDitimbangBulanIni / $totalAnak) * 100, 1)
            : 0;

        // Cakupan imunisasi
        $anakSudahImunisasi = Imunisasi::distinct('anak_id')->count();

        $imunisasiLengkap = $totalAnak > 0
            ? round(($anakSudahImunisasi / $totalAnak) * 100, 1)
            : 0;

        // Buat rekomendasi otomatis
        $rekomendasi = $this->buatRekomendasi(
            $prevalensiStunting,
            $cakupanTimbang,
            $imunisasiLengkap
        );


        // ==========================================
        // RETURN VIEW
        // ==========================================
        return view('dashboard.index', compact(
            'totalAnak',
            'totalLaki',
            'totalPerempuan',
            'stunting',
            'totalEvent',
            'grafikStunting',
            'labelsStunting',
            'statusDistribusi',
            'stuntingGender',
            'recentEvent',
            'prevalensiStunting',
            'cakupanTimbang',
            'imunisasiLengkap',
            'rekomendasi'
        ));
    }


    // =====================================================
    //  FUNGSI PEMBUAT REKOMENDASI OTOMATIS
    // =====================================================
    protected function buatRekomendasi($prev, $cakupan, $imunisasi)
    {
        $r = [];

        // Prevalensi
        if ($prev > 20) {
            $r[] = "Prevalensi stunting tinggi, lakukan konseling gizi dan PMT intensif.";
        } elseif ($prev > 10) {
            $r[] = "Pantau anak berisiko stunting dan lakukan kunjungan rumah.";
        } else {
            $r[] = "Prevalensi stunting terkendali.";
        }

        // Cakupan timbang
        if ($cakupan < 80) {
            $r[] = "Cakupan timbang rendah, perkuat sosialisasi jadwal posyandu.";
        } elseif ($cakupan < 95) {
            $r[] = "Dorong anak yang tidak rutin hadir agar cakupan mencapai 95%.";
        } else {
            $r[] = "Cakupan timbang sangat baik.";
        }

        // Cakupan imunisasi
        if ($imunisasi < 80) {
            $r[] = "Segera lakukan sweeping imunisasi.";
        } elseif ($imunisasi < 95) {
            $r[] = "Lengkapi imunisasi anak yang belum lengkap.";
        } else {
            $r[] = "Cakupan imunisasi sudah optimal.";
        }

        return implode(' ', $r);
    }
}
