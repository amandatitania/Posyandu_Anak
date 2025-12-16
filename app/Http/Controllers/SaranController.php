<?php

namespace App\Http\Controllers;

use App\Models\Saran;
use Illuminate\Http\Request;

class SaranController extends Controller
{
    /**
     * Tampilkan daftar saran (admin) + filter status.
     */
    public function index()
    {
        $status = request('status');

        $query = Saran::orderByDesc('created_at');

        if ($status) {
            $query->where('status', $status);
        }

        $sarans = $query->paginate(15);

        return view('saran.index', compact('sarans', 'status'));
    }

    /**
     * Form create manual oleh admin (opsional).
     */
    public function create()
    {
        return view('saran.create');
    }

    /**
     * Store saran baru.
     * Status SELALU otomatis "baru".
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'nullable|string|max:255',
            'isi'  => 'required|string',
        ]);

        $validated['status'] = 'baru';

        Saran::create($validated);

        // === Tambahkan Notifikasi ===
    sendNotif(
        "Saran Baru Masuk",
        "Ada saran baru dari " . ($saran->nama ?? 'Anonim'),
        "saran"
    );

        return redirect()
            ->route('saran.index')
            ->with('success', 'Saran berhasil dibuat.');
    }

    /**
     * Edit saran.
     */
    public function edit(Saran $saran)
    {
        return view('saran.edit', compact('saran'));
    }

    /**
     * Update saran + logika status (baru → diproses → selesai).
     */
    public function update(Request $request, Saran $saran)
    {
        $validated = $request->validate([
            'nama'   => 'nullable|string|max:255',
            'isi'    => 'required|string',
            'status' => 'required|in:baru,diproses,selesai',
        ]);

        // ===========================
        // LOGIKA FLOW STATUS
        // ===========================

        $statusLama = $saran->status;
        $statusBaru = $validated['status'];

        // Tidak boleh downgrade status
        $urutanStatus = ['baru', 'diproses', 'selesai'];

        $posLama = array_search($statusLama, $urutanStatus);
        $posBaru = array_search($statusBaru, $urutanStatus);

        if ($posBaru < $posLama) {
            return back()
                ->withErrors(['status' => 'Status tidak boleh mundur dari "' . $statusLama . '" ke "' . $statusBaru . '"'])
                ->withInput();
        }

        // Update data
        $saran->update($validated);

        return redirect()
            ->route('saran.index')
            ->with('success', 'Saran berhasil diperbarui.');
    }

    /**
     * Hapus saran.
     */
    public function destroy(Saran $saran)
    {
        $saran->delete();

        return redirect()
            ->route('saran.index')
            ->with('success', 'Saran berhasil dihapus.');
    }
}
