<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Jika user belum login, izinkan akses (agar bisa melihat form login)
        if (!auth()->check()) {
            return $next($request);
        }

        // 2. Jika user sudah login, cek apakah dia admin
        if (auth()->user()->hasRole('admin')) {
            return $next($request);
        }

        // 3. Jika user login sebagai member/user biasa
        // Jangan biarkan dia mengakses halaman admin (aborsi dengan 403)
        abort(403, 'Anda tidak memiliki hak akses sebagai Admin.');
    }
}