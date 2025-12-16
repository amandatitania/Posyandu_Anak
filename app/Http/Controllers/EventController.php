<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    /**
     * Tampilkan daftar event (dengan pencarian & filter sederhana).
     */
    public function index(Request $request)
    {
        $q       = $request->query('q');                 // keyword nama/deskripsi/lokasi
        $status  = $request->query('status');            // planned|ongoing|done|cancelled
        $from    = $request->query('from');              // filter tanggal >=
        $to      = $request->query('to');                // filter tanggal <=
        $perPage = (int) $request->query('per', 10);     // item per halaman

        $events = Event::query()
            ->when($q, function ($builder) use ($q) {
                $builder->where(function ($w) use ($q) {
                    $w->where('nama_kegiatan', 'like', "%{$q}%")
                      ->orWhere('deskripsi', 'like', "%{$q}%")
                      ->orWhere('lokasi', 'like', "%{$q}%")
                      ->orWhere('kategori', 'like', "%{$q}%")
                      ->orWhere('sasaran', 'like', "%{$q}%");
                });
            })
            ->when($status, fn($b) => $b->where('status', $status))
            ->when($from, fn($b) => $b->whereDate('tanggal', '>=', $from))
            ->when($to,   fn($b) => $b->whereDate('tanggal', '<=', $to))
            ->orderBy('tanggal', 'desc')
            ->orderBy('waktu_mulai', 'asc')
            ->paginate(max(5, min($perPage, 50)))
            ->withQueryString();

        return view('event.index', compact('events', 'q', 'status', 'from', 'to'));
    }

    /**
     * Form tambah event.
     */
    public function create()
    {
        return view('event.create');
    }

    /**
     * Simpan event baru.
     */
    public function store(Request $request)
    {
        $data = $this->validateRequest($request);

        // handle upload foto
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('events', 'public');
        }

        $data['created_by'] = Auth::id();

        Event::create($data);

        return redirect()
            ->route('event.index')
            ->with('success', 'Event berhasil dibuat.');
    }

    /**
     * Detail event.
     */
    public function show(Event $event)
    {
        return view('event.show', compact('event'));
    }

    /**
     * Form edit event.
     */
    public function edit(Event $event)
    {
        return view('event.edit', compact('event'));
    }

    /**
     * Update event.
     */
    public function update(Request $request, Event $event)
    {
        $data = $this->validateRequest($request, $event->id);

        // jika ganti foto, hapus foto lama
        if ($request->hasFile('foto')) {
            if ($event->foto && Storage::disk('public')->exists($event->foto)) {
                Storage::disk('public')->delete($event->foto);
            }
            $data['foto'] = $request->file('foto')->store('events', 'public');
        }

        $event->update($data);

        return redirect()
            ->route('event.index')
            ->with('success', 'Event berhasil diperbarui.');
    }

    /**
     * Hapus event (soft delete + hapus file foto).
     */
    public function destroy(Event $event)
    {
        if ($event->foto && Storage::disk('public')->exists($event->foto)) {
            Storage::disk('public')->delete($event->foto);
        }

        $event->delete();

        return redirect()
            ->route('event.index')
            ->with('success', 'Event berhasil dihapus.');
    }

    /**
     * Validasi request untuk store & update.
     */
    private function validateRequest(Request $request, ?int $ignoreId = null): array
    {
        // status & kategori disarankan pakai enum sederhana
        $statusEnum   = ['planned', 'ongoing', 'done', 'cancelled'];

        $validated = $request->validate([
            'nama_kegiatan'      => 'required|string|max:150',
            'deskripsi'          => 'nullable|string',
            'tanggal'            => 'required|date',
            'waktu_mulai'        => 'nullable|date_format:H:i',
            'waktu_selesai'      => 'nullable|date_format:H:i|after_or_equal:waktu_mulai',
            'lokasi'             => 'nullable|string|max:150',
            'kategori'           => 'nullable|string|max:100',
            'sasaran'            => 'nullable|string|max:150',
            'kapasitas'          => 'nullable|integer|min:1|max:100000',
            'butuh_pendaftaran'  => 'nullable|boolean',
            'status'             => 'nullable|in:' . implode(',', $statusEnum),
            'reminder_at'        => 'nullable|date',

            // foto opsional, batasi tipe & ukuran
            'foto'               => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // normalisasi boolean
        $validated['butuh_pendaftaran'] = (bool) $request->boolean('butuh_pendaftaran');

        // default status jika kosong
        if (empty($validated['status'])) {
            $validated['status'] = 'planned';
        }

        return $validated;
    }
}
