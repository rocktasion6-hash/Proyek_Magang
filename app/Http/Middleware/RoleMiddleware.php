<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Menangani request berdasarkan role user.
     */
    public function handle(
        Request $request,
        Closure $next,
        string $role
    ): Response {
        // Pastikan user sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Cek apakah role user sesuai
        if (Auth::user()->role !== $role) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        if ($role === 'karyawan') {
            if (Auth::user()->karyawan?->status !== 'aktif') abort(403,'Akun karyawan tidak aktif.');
            if (Auth::user()->must_change_password && !$request->routeIs('karyawan.password.*')) return redirect()->route('karyawan.password.show');
        }
        return $next($request);
    }
}