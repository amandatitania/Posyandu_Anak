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
     * DAFTAR ANAK + FILTER
     * ============================
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $q     = $request->query('q');
        $jk    = $request->query('jk');
        $umin  = $request->query('umin');
        $umax  = $request->query('umax');
        $sort  = $request->query('sort');
        $per   = (int) $request->query('per', 12);

        $anaks = Anak::query()

            // 🔐 BATASI DATA UNTUK WARGA
            ->when($user && $user->role === 'warga', function ($qb) use ($user) {
                $qb->where('nik_ibu', $user->nik_warga);
            })

            // 🔍 PENCARIAN
            ->when($q, function ($qb) use ($q) {
                $qb->where(function ($w) use ($q) {
                    $w->where('nama_lengkap', 'like', "%{$q}%")
                      ->orWhere('nik', 'like', "%{$q}%")
                      ->orWhere('nama_ibu', 'like', "%{$q}%")
                      ->orWhere('nama_ayah', 'like', "%{$q}%");
                });
            })

            // 👦👧 JENIS KELAMIN
            ->when(in_array($jk, ['L','P']), fn ($qb) =>
                $qb->where('jenis_kelamin', $jk)
            )

            // 🎂 FILTER UMUR (CATATAN: umur string, bukan numerik murni)
            ->when($umin !== null, fn ($qb) =>
                $qb->where('umur', '>=', $umin)
            )
            ->when($umax !== null, fn ($qb) =>
                $qb->where('umur', '<=', $umax)
            )

            // ↕ SORTING
            ->when($sort, function ($qb) use ($sort) {
                return match ($sort) {
                    'nama_asc'  => $qb->orderBy('nama_lengkap', 'asc'),
                    'nama_desc' => $qb->orderBy('nama_lengkap', 'desc'),
                    default     => $qb->orderBy('nama_lengkap', 'asc'),
                };
            }, fn ($qb) => $qb->orderBy('nama_lengkap', 'asc'))

            ->paginate(max(5, min($per, 50)))
            ->withQueryString();

        $lastUpdated = Anak::orderBy('updated_at', 'desc')->value('updated_at');

        return view('anak.index', compact('anaks', 'lastUpdated'));
    }

    /**
     * ============================
     * FORM TAMBAH ANAK
     * ============================
     */
    public function create()
    {
        return view('anak.create');
    }

    /**
     * ============================
     * SIMPAN DATA ANAK
     * ============================
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'nik'            => 'required|digits_between:16,20|unique:anaks,nik',
            'nama_lengkap'   => 'required|string|max:100',
            'tempat_lahir'   => 'nullable|string|max:100',
            'tanggal_lahir'  => 'required|date',
            'umur'           => 'nullable|string|max:30',
            'jenis_kelamin'  => 'required|in:L,P',
            'anak_ke'        => 'nullable|integer|min:1|max:20',
            'nama_ibu'       => 'required|string|max:100',
            'nama_ayah'      => 'required|string|max:100',
        ];

        // 🔥 nik_ibu WAJIB untuk admin/kader
        if ($user->role !== 'warga') {
            $rules['nik_ibu'] = 'required|digits:16';
        }

        $validated = $request->validate($rules);

        // 🔗 OTOMATIS HUBUNGKAN KE WARGA
        if ($user->role === 'warga') {
            $validated['nik_ibu'] = $user->nik_warga;
            $validated['user_id'] = $user->id;
        }

        Anak::create($validated);

        return redirect()
            ->route('anak.index')
            ->with('success', 'Data anak berhasil ditambahkan.');
    }

    /**
     * ============================
     * DETAIL ANAK
     * ============================
     */
    public function show(Anak $anak)
    {
        $this->authorizeAkses($anak);
        return view('anak.show', compact('anak'));
    }

    /**
     * ============================
     * EDIT ANAK
     * ============================
     */
    public function edit(Anak $anak)
    {
        $this->authorizeAkses($anak);
        return view('anak.edit', compact('anak'));
    }

    /**
     * ============================
     * UPDATE ANAK
     * ============================
     */
    public function update(Request $request, Anak $anak)
    {
        $this->authorizeAkses($anak);

        $rules = [
            'nik'            => 'required|digits_between:16,20|unique:anaks,nik,' . $anak->id,
            'nama_lengkap'   => 'required|string|max:100',
            'tempat_lahir'   => 'nullable|string|max:100',
            'tanggal_lahir'  => 'required|date',
            'umur'           => 'nullable|string|max:30',
            'jenis_kelamin'  => 'required|in:L,P',
            'anak_ke'        => 'nullable|integer|min:1|max:20',
            'nama_ibu'       => 'required|string|max:100',
            'nama_ayah'      => 'required|string|max:100',
        ];

        // admin/kader boleh ubah nik_ibu
        if (Auth::user()->role !== 'warga') {
            $rules['nik_ibu'] = 'required|digits:16';
        }

        $validated = $request->validate($rules);

        $anak->update($validated);

        return redirect()
            ->route('anak.index')
            ->with('success', 'Data anak berhasil diperbarui.');
    }

    /**
     * ============================
     * HAPUS ANAK
     * ============================
     */
    public function destroy(Anak $anak)
    {
        $this->authorizeAkses($anak);
        $anak->delete();

        return redirect()
            ->route('anak.index')
            ->with('success', 'Data anak berhasil dihapus.');
    }

    /**
     * ============================
     * AUTORISASI AKSES DATA ANAK
     * ============================
     */
    private function authorizeAkses(Anak $anak)
    {
        $user = Auth::user();

        if ($user->role === 'warga' && $anak->nik_ibu !== $user->nik_warga) {
            abort(403, 'Anda tidak berhak mengakses data ini.');
        }
    }
}
