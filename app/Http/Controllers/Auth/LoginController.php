<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Default redirect (tidak dipakai langsung karena kita override di authenticated()).
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Override redirect setelah login berhasil.
     * Arahkan pengguna berdasarkan role-nya.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return \Illuminate\Http\Response
     */
    protected function authenticated($request, $user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('dashboard'); // ke /dashboard
        }

        if ($user->role === 'warga') {
            return redirect()->route('warga.dashboard'); // ke /warga/dashboard
        }

        // default kalau ada role lain
        return redirect('/');
    }
}
