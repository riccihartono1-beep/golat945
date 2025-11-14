<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; // Pastikan ini diimpor

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Periksa apakah pengguna sudah login
        if (!Auth::check()) {
            // Jika belum login, arahkan ke halaman login
            return redirect('/login');
        }

        $user = Auth::user();

        // Periksa apakah role pengguna ada di daftar role yang diizinkan
        // Jika role pengguna tidak ada dalam daftar $roles, maka akses ditolak
        if (!in_array($user->role, $roles)) {
            // Anda bisa mengarahkan pengguna ke halaman error 403 (Forbidden)
            // atau halaman lain yang sesuai, misalnya halaman dashboard mereka.
            return redirect('/dashboard')->with('error', 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
