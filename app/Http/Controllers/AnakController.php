<?php

namespace App\Http\Controllers;

use App\Models\Anak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelFormat;

class AnakController extends Controller
{
    /**
     * ============================
     * TAMPILKAN DAFTAR + FILTER
     * ============================
     */
    public function index(Request $request)
    {
        $q     = $request->query('q');
        $jk    = $request->query('jk');
        $umin  = $request->query('umin');
        $umax  = $request->query('umax');
        $sort  = $request->query('sort');
        $per   = (int) $request->query('per', 12);

        $anaks = Anak::query()

            // FILTER PENCARIAN
            ->when($q, function ($qb) use ($q) {
                $qb->where(function ($w) use ($q) {
                    $w->where('nama_lengkap', 'like', "%{$q}%")
                      ->orWhere('nik', 'like', "%{$q}%")
                      ->orWhere('nama_ibu', 'like', "%{$q}%")
                      ->orWhere('nama_ayah', 'like', "%{$q}%");
                });
            })

            // FILTER JENIS KELAMIN
            ->when(in_array($jk, ['L','P']), fn($qb) => $qb->where('jenis_kelamin', $jk))

            // FILTER UMUR MIN
            ->when($umin !== null, fn($qb) => $qb->where('umur', '>=', $umin))

            // FILTER UMUR MAX
            ->when($umax !== null, fn($qb) => $qb->where('umur', '<=', $umax))

            // SORTING
            ->when($sort, function ($qb) use ($sort) {
                return match ($sort) {
                    'nama_asc'  => $qb->orderBy('nama_lengkap', 'asc'),
                    'nama_desc' => $qb->orderBy('nama_lengkap', 'desc'),
                    'umur_desc' => $qb->orderBy('umur', 'desc'),
                    'umur_asc'  => $qb->orderBy('umur', 'asc'),
                    default     => $qb->orderBy('nama_lengkap', 'asc'),
                };
            }, function ($qb) {
                // DEFAULT SORT
                $qb->orderBy('nama_lengkap', 'asc');
            })

            ->paginate(max(5, min($per, 50)))
            ->withQueryString();

        /** =============================
         *   AMBIL UPDATED_AT TERBARU
         * ============================= */
        $lastUpdated = Anak::orderBy('updated_at', 'desc')->value('updated_at');

        return view('anak.index', compact('anaks', 'lastUpdated'));
    }


    /**
     * ============================
     * EXPORT EXCEL BERDASARKAN FILTER
     * ============================
     */
    public function export(Request $request)
    {
        $q     = $request->query('q');
        $jk    = $request->query('jk');
        $umin  = $request->query('umin');
        $umax  = $request->query('umax');
        $sort  = $request->query('sort');

        $data = Anak::query()

            ->when($q, function ($qb) use ($q) {
                $qb->where(function ($w) use ($q) {
                    $w->where('nama_lengkap', 'like', "%{$q}%")
                      ->orWhere('nik', 'like', "%{$q}%")
                      ->orWhere('nama_ibu', 'like', "%{$q}%")
                      ->orWhere('nama_ayah', 'like', "%{$q}%");
                });
            })

            ->when(in_array($jk, ['L','P']), fn($qb) => $qb->where('jenis_kelamin', $jk))
            ->when($umin !== null, fn($qb) => $qb->where('umur', '>=', $umin))
            ->when($umax !== null, fn($qb) => $qb->where('umur', '<=', $umax))

            ->when($sort, function ($qb) use ($sort) {
                return match ($sort) {
                    'nama_asc'  => $qb->orderBy('nama_lengkap', 'asc'),
                    'nama_desc' => $qb->orderBy('nama_lengkap', 'desc'),
                    'umur_desc' => $qb->orderBy('umur', 'desc'),
                    'umur_asc'  => $qb->orderBy('umur', 'asc'),
                    default     => $qb->orderBy('nama_lengkap', 'asc'),
                };
            })

            ->select(
                'nik',
                'nama_lengkap',
                'tanggal_lahir',
                'umur',
                'jenis_kelamin',
                'nama_ibu',
                'nama_ayah'
            )
            ->get();

        $filename = 'data-anak-posyandu.xlsx';

        return Excel::download(new class($data) implements
            \Maatwebsite\Excel\Concerns\FromCollection,
            \Maatwebsite\Excel\Concerns\WithHeadings {

            private $items;

            public function __construct($items)
            {
                $this->items = $items;
            }

            public function collection()
            {
                return $this->items;
            }

            public function headings(): array
            {
                return [
                    'NIK',
                    'Nama Anak',
                    'Tanggal Lahir',
                    'Umur',
                    'Jenis Kelamin',
                    'Nama Ibu',
                    'Nama Ayah'
                ];
            }

        }, $filename, ExcelFormat::XLSX);
    }


    /**
     * FORM TAMBAH ANAK
     */
    public function create()
    {
        return view('anak.create');
    }


    /**
     * SIMPAN DATA ANAK
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik'            => 'required|unique:anaks,nik|max:20',
            'nama_lengkap'   => 'required|string|max:100',
            'tempat_lahir'   => 'nullable|string|max:100',
            'tanggal_lahir'  => 'required|date',
            'umur'           => 'nullable|string|max:30',
            'jenis_kelamin'  => 'required|in:L,P',
            'anak_ke'        => 'nullable|integer|min:1|max:20',
            'nama_ibu'       => 'required|string|max:100',
            'nama_ayah'      => 'required|string|max:100',
        ]);

        if (Auth::check() && Auth::user()->role === 'warga') {
            $validated['user_id'] = Auth::id();
        }

        Anak::create($validated);

        return redirect()->route('anak.index')
            ->with('success', 'Data anak berhasil ditambahkan.');
    }


    /**
     * DETAIL ANAK
     */
    public function show(Anak $anak)
    {
        return view('anak.show', compact('anak'));
    }


    /**
     * EDIT ANAK
     */
    public function edit(Anak $anak)
    {
        return view('anak.edit', compact('anak'));
    }


    /**
     * UPDATE ANAK
     */
    public function update(Request $request, Anak $anak)
    {
        $validated = $request->validate([
            'nik'            => 'required|max:20|unique:anaks,nik,' . $anak->id,
            'nama_lengkap'   => 'required|string|max:100',
            'tempat_lahir'   => 'nullable|string|max:100',
            'tanggal_lahir'  => 'required|date',
            'umur'           => 'nullable|string|max:30',
            'jenis_kelamin'  => 'required|in:L,P',
            'anak_ke'        => 'nullable|integer|min:1|max:20',
            'nama_ibu'       => 'required|string|max:100',
            'nama_ayah'      => 'required|string|max:100',
        ]);

        $anak->update($validated);

        return redirect()->route('anak.index')
            ->with('success', 'Data anak berhasil diperbarui.');
    }


    /**
     * HAPUS ANAK
     */
    public function destroy(Anak $anak)
    {
        $anak->delete();

        return redirect()->route('anak.index')
            ->with('success', 'Data anak berhasil dihapus.');
    }
}
