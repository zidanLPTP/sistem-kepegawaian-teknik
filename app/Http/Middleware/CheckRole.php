<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    /**
     * Periksa apakah role aktif user (dari session) sesuai dengan role yang diizinkan.
     * Jika tidak, redirect ke dashboard dengan pesan error.
     */
    public function handle(Request $request, Closure $next, string ...$roles): mixed
    {
        $activeRole = session('active_role_name');

        if (!in_array($activeRole, $roles)) {
            return redirect()->route('dashboard')
                ->with('error', 'Akses ditolak! Halaman ini hanya untuk: ' . implode(', ', $roles) . '.');
        }

        return $next($request);
    }
}
