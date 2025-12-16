<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Saran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WargaSaranController extends Controller
{
    /**
     * Halaman kotak saran warga:
     * - Form kirim saran
     * - (Opsional) daftar saran yang pernah dikirim oleh user ini
     */
    public function index()
    {
        $user = Auth::user();

        // Ambil saran yang dikirim oleh user login (kalau mau anonim, bagian ini bisa di-skip)
        $sarans = Saran::where('user_id', $user->id ?? null)
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('warga.saran.index', compact('sarans'));
    }

    /**
     * Simpan saran baru dari warga.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'   => 'nullable|string|max:100',
            'kontak' => 'nullable|string|max:100',
            'isi'    => 'required|string|max:1000',
        ], [
            'isi.required' => 'Silakan tuliskan saran atau masukan Anda.',
        ]);

        // Set user_id kalau warga login
        if (Auth::check()) {
            $data['user_id'] = Auth::id();
        }

        // Default status & publikasi (menyesuaikan migrasi yang kemarin kita buat)
        $data['status']    = 'baru';     // baru / dibaca / ditindaklanjuti
        $data['is_public'] = false;      // biar tidak otomatis tampil ke publik

        Saran::create($data);

        return back()->with('success', 'Terima kasih, saran Anda sudah terkirim 🙏');
    }
}
