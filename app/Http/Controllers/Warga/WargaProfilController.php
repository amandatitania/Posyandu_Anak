<?php

namespace App\Http\Controllers\warga;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class WargaProfilController extends Controller
{
    /**
     * Tampilkan halaman profil warga
     */
    public function index()
    {
        $user = auth()->user();
        return view('warga.profil.index', compact('user'));
    }

    /**
     * Update data profil (nama, email, no telepon)
     */
    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'  => 'required|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|max:15',
        ]);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Update password pengguna
     */
    public function updatePassword(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:6|confirmed',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Password lama tidak sesuai!');
        }

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        return back()->with('success', 'Password berhasil diperbarui!');
    }

    /**
     * Update foto profil (opsional)
     */
    public function updatePhoto(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Simpan foto ke folder public/uploads/user
        $filename = time() . '.' . $request->photo->extension();
        $request->photo->move(public_path('uploads/user'), $filename);

        // Update database
        $user->update([
            'photo' => $filename,
        ]);

        return back()->with('success', 'Foto profil berhasil diperbarui!');
    }
}
