<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
   public function handle(Request $request, Closure $next, string $role): Response
{
    if (!auth()->check()) {
        return redirect('/login');
    }

    $userRole = auth()->user()->role;

    // ADMIN boleh semua
    if ($userRole === 'admin') {
        return $next($request);
    }

    // WARGA boleh akses halaman orangtua
    if ($userRole === 'warga' && $request->is('orangtua/*')) {
        return $next($request);
    }

    // Cek role bawaan route
    if ($userRole === $role) {
        return $next($request);
    }

    abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
}
}
