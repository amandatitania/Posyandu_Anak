<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Anak;
use App\Models\Imunisasi;
use App\Models\Penimbangan;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;


class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // ============================
        // FILTER INPUT
        // ============================
        $from = $request->input('from');
        $to   = $request->input('to');
        $jk   = $request->input('jk');
        $gizi = $request->input('gizi');
        $q    = $request->input('q');

        // ============================
        // KPI PERHITUNGAN BALITA
        // ============================
        $totalBalita    = Anak::count();
        $totalLaki      = Anak::where('jenis_kelamin', 'L')->count();
        $totalPerempuan = Anak::where('jenis_kelamin', 'P')->count();
        $totalStunting  = Penimbangan::where('status_gizi', 'Stunting')->count();
        $riwayatPemeriksaan = Penimbangan::count();

        // ============================
        // Query Penimbangan (utama)
        // ============================
        $query = Penimbangan::with('anak');

        if ($from) $query->whereDate('tanggal', '>=', $from);
        if ($to)   $query->whereDate('tanggal', '<=', $to);
        if ($gizi) $query->where('status_gizi', $gizi);

        if ($jk) {
            $query->whereHas('anak', fn($q) => $q->where('jenis_kelamin', $jk));
        }

        if ($q) {
            $query->whereHas('anak', function ($x) use ($q) {
                $x->where('nama_lengkap', 'like', "%$q%")
                  ->orWhere('nik', 'like', "%$q%");
            });
        }

        // ============================
        // Clone untuk chart
        // ============================
        $chartData = (clone $query)
            ->orderBy('tanggal', 'asc')
            ->get();

        // ============================================
        // ★ FIX UTAMA: Hitung ulang usia untuk CHART
        // ============================================
        foreach ($chartData as $row) {
            if ($row->anak && $row->tanggal) {
                $lahir = Carbon::parse($row->anak->tanggal_lahir);
                $periksa = Carbon::parse($row->tanggal);
                $row->usia_bulan = $lahir->diffInMonths($periksa);
            } else {
                $row->usia_bulan = null;
            }
        }

        // ============================
        // Distribusi Status Gizi (Pie)
        // ============================
        $chartGizi = [
            $chartData->where('status_gizi','Normal')->count(),
            $chartData->where('status_gizi','Gizi Kurang')->count(),
            $chartData->where('status_gizi','Gizi Buruk')->count(),
            $chartData->where('status_gizi','Stunting')->count(),
        ];

        // ============================
        // DATA TITIK ANAK (L dan P)
        // ============================
        $malePoints = [];
        $femalePoints = [];

        foreach ($chartData as $row) {
            if ($row->usia_bulan === null) continue;
            if (!$row->berat_badan || !$row->tinggi_badan) continue;

            $usia = round($row->usia_bulan, 1);

            if ($row->anak->jenis_kelamin == 'L') {
                $malePoints[] = [
                    'usia' => $usia,
                    'bb'   => $row->berat_badan,
                    'tb'   => $row->tinggi_badan,
                ];
            } else {
                $femalePoints[] = [
                    'usia' => $usia,
                    'bb'   => $row->berat_badan,
                    'tb'   => $row->tinggi_badan,
                ];
            }
        }

        // ============================
        // WHO CURVE
        // ============================
        include_once base_path('who/who_bbu.php');
        include_once base_path('who/who_tbu.php');

        $maleBBU_M_XY   = $this->makeXY($WHO_BBU['male']['median']);
        $maleBBU_P2_XY  = $this->makeXY($WHO_BBU['male']['plus2sd']);
        $maleBBU_M2_XY  = $this->makeXY($WHO_BBU['male']['minus2sd']);

        $femaleBBU_M_XY   = $this->makeXY($WHO_BBU['female']['median']);
        $femaleBBU_P2_XY  = $this->makeXY($WHO_BBU['female']['plus2sd']);
        $femaleBBU_M2_XY  = $this->makeXY($WHO_BBU['female']['minus2sd']);

        $maleTBU_M_XY   = $this->makeXY($WHO_TBU['male']['median']);
        $maleTBU_P2_XY  = $this->makeXY($WHO_TBU['male']['plus2sd']);
        $maleTBU_M2_XY  = $this->makeXY($WHO_TBU['male']['minus2sd']);

        $femaleTBU_M_XY   = $this->makeXY($WHO_TBU['female']['median']);
        $femaleTBU_P2_XY  = $this->makeXY($WHO_TBU['female']['plus2sd']);
        $femaleTBU_M2_XY  = $this->makeXY($WHO_TBU['female']['minus2sd']);

        // ============================
// TABEL (DATA TERBARU PER ANAK)
// ============================
$data = Penimbangan::with('anak')
    ->whereIn('id', function ($sub) {
        $sub->select(DB::raw('MAX(id)'))
            ->from('penimbangans')
            ->groupBy('anak_id');
    });

// FILTER
if ($from) $data->whereDate('tanggal', '>=', $from);
if ($to)   $data->whereDate('tanggal', '<=', $to);
if ($gizi) $data->where('status_gizi', $gizi);

if ($jk) {
    $data->whereHas('anak', fn($q) =>
        $q->where('jenis_kelamin', $jk)
    );
}

if ($q) {
    $data->whereHas('anak', function ($x) use ($q) {
        $x->where('nama_lengkap', 'like', "%$q%")
          ->orWhere('nik', 'like', "%$q%");
    });
}

// ⭐ pagination TETAP ADA
$data = $data
    ->orderByDesc('updated_at')
    ->paginate(5)
    ->withQueryString();

        // ============================================
        // ★ FIX UTAMA: Hitung ulang usia untuk TABEL
        // ============================================
        foreach ($data as $row) {
            if ($row->anak && $row->tanggal) {
                $lahir = Carbon::parse($row->anak->tanggal_lahir);
                $periksa = Carbon::parse($row->tanggal);
                $row->usia_bulan = $lahir->diffInMonths($periksa);
            } else {
                $row->usia_bulan = null;
            }
        }

        // ============================
        // EVENT & IMUNISASI BULAN INI
        // ============================
        $month = now()->month;
        $year  = now()->year;

        $imunisasiBase = Imunisasi::whereMonth('tanggal',$month)->whereYear('tanggal',$year);
        $totalImunisasiAnak = $imunisasiBase->distinct('anak_id')->count('anak_id');

        $eventBulanIni = Event::whereMonth('tanggal',$month)
                              ->whereYear('tanggal',$year)
                              ->orderBy('tanggal','desc')
                              ->get();

        $jumlahEvent = $eventBulanIni->count();

        // ============================
        // Arsip Laporan Manual
        // ============================
        $arsip = Laporan::latest()->paginate(10);

        return view('laporan.index', compact(
            'chartGizi',
            'malePoints','femalePoints',
            'maleBBU_M_XY','maleBBU_P2_XY','maleBBU_M2_XY',
            'femaleBBU_M_XY','femaleBBU_P2_XY','femaleBBU_M2_XY',
            'maleTBU_M_XY','maleTBU_P2_XY','maleTBU_M2_XY',
            'femaleTBU_M_XY','femaleTBU_P2_XY','femaleTBU_M2_XY',
            'totalBalita','totalLaki','totalPerempuan',
            'totalStunting','riwayatPemeriksaan',
            'eventBulanIni','jumlahEvent',
            'totalImunisasiAnak',
            'data','arsip'
        ));
    }

    // ========================================================
    // Helper to convert WHO curves → [{x,y},...]
    // ========================================================
    private function makeXY($array)
    {
        $list = [];
        foreach ($array as $usia => $value) {
            $list[] = ['x' => floatval($usia), 'y' => floatval($value)];
        }
        return $list;
    }

    // ========================================================
    // CREATE LAPORAN MANUAL
    // ========================================================
    public function create()
    {
        return view('laporan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:200',
            'kategori' => 'nullable|string',
            'periode_mulai' => 'nullable|date',
            'periode_selesai' => 'nullable|date|after_or_equal:periode_mulai',
            'ringkasan' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:5120',
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('laporan','public');
        }

        Laporan::create([
            'judul' => $data['judul'],
            'kategori' => $data['kategori'] ?? null,
            'periode_mulai' => $data['periode_mulai'] ?? null,
            'periode_selesai' => $data['periode_selesai'] ?? null,
            'ringkasan' => $data['ringkasan'] ?? null,
            'file_path' => $filePath,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('laporan.index')->with('success','Laporan berhasil diunggah.');
    }

    public function destroy(Laporan $laporan)
    {
        if ($laporan->file_path) {
            Storage::disk('public')->delete($laporan->file_path);
        }
        $laporan->delete();
        return back()->with('success','Laporan berhasil dihapus.');
    }

    public function exportCsv()
    {
        $filename = "laporan_posyandu.csv";
        $rows = Penimbangan::with('anak')->get();

        $csv = [];
        $csv[] = "ID,Nama Anak,Tanggal,BB,TB,Status Gizi";

        foreach ($rows as $r) {
            $csv[] = implode(",", [
                $r->id,
                $r->anak->nama_lengkap ?? '-',
                $r->tanggal,
                $r->berat_badan,
                $r->tinggi_badan,
                $r->status_gizi,
            ]);
        }

        return response(implode("\n",$csv))
            ->header('Content-Type','text/csv')
            ->header('Content-Disposition',"attachment; filename={$filename}");
    }

    public function exportExcel()
    {
        $data = Penimbangan::with('anak')->get();

        $html = "<table border='1'>
            <tr>
                <th>ID</th><th>Nama</th><th>Tgl</th>
                <th>Usia</th><th>BB</th><th>TB</th><th>Status</th>
            </tr>";

        foreach ($data as $r) {

            // ★ Hitung usia otomatis
            $usia = '-';
            if ($r->anak && $r->tanggal) {
                $lahir = Carbon::parse($r->anak->tanggal_lahir);
                $periksa = Carbon::parse($r->tanggal);
                $usia = $lahir->diffInMonths($periksa);
            }

            $html .= "
                <tr>
                    <td>{$r->id}</td>
                    <td>".($r->anak->nama_lengkap ?? '-')."</td>
                    <td>{$r->tanggal}</td>
                    <td>{$usia}</td>
                    <td>{$r->berat_badan}</td>
                    <td>{$r->tinggi_badan}</td>
                    <td>{$r->status_gizi}</td>
                </tr>";
        }

        $html .= "</table>";

        return response($html)
            ->header('Content-Type','application/vnd.ms-excel')
            ->header('Content-Disposition','attachment; filename=laporan_posyandu.xls');
    }

    public function exportPdf()
    {
        $data = Penimbangan::with('anak')->get();

        // ★ Fix usia otomatis untuk PDF juga
        foreach ($data as $r) {
            if ($r->anak && $r->tanggal) {
                $lahir = Carbon::parse($r->anak->tanggal_lahir);
                $periksa = Carbon::parse($r->tanggal);
                $r->usia_bulan = $lahir->diffInMonths($periksa);
            } else {
                $r->usia_bulan = null;
            }
        }

        $pdf = Pdf::loadView('laporan.export-pdf', compact('data'))->setPaper('A4');
        return $pdf->download('laporan_posyandu.pdf');
    }
}

