<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Anak;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    use RegistersUsers;

    /**
     * Redirect setelah register berdasarkan role
     */
    protected function redirectTo()
    {
        return auth()->user()->role === 'warga'
            ? route('warga.dashboard')
            : route('dashboard');
    }

    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * ======================================
     * VALIDATOR
     * ======================================
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone'    => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role'     => ['required', 'in:kader,warga'],

            // ✅ NIK wajib jika role = warga
            'nik_warga' => [
                'required_if:role,warga',
                'digits:16',
                'exists:anaks,nik_ibu',
            ],
        ], [
            'nik_warga.required_if' => 'NIK warga wajib diisi.',
            'nik_warga.digits'      => 'NIK harus terdiri dari 16 digit.',
            'nik_warga.exists'      => 'NIK tidak ditemukan pada data anak.',
        ]);
    }

    /**
     * ======================================
     * CREATE USER + LINK KE ANAK
     * ======================================
     */
    protected function create(array $data)
    {
        // 1. Buat user
        $user = User::create([
            'name'      => $data['name'],
            'email'     => $data['email'],
            'phone'     => $data['phone'],
            'password'  => Hash::make($data['password']),
            'role'      => $data['role'],
            'nik_warga' => $data['role'] === 'warga'
                ? $data['nik_warga']
                : null,
        ]);

        // 2. Jika warga → hubungkan dengan data anak
        if ($user->role === 'warga') {
            Anak::where('nik_ibu', $user->nik_warga)
                ->update(['user_id' => $user->id]);
        }

        return $user;
    }
}
