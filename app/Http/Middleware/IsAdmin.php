<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; 

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Cek apakah pengguna sudah login
        if (Auth::check()) {
            // 2. Cek apakah pengguna adalah Admin (is_admin = 1)
            if (Auth::user()->is_admin) {
                // Jika Admin yang valid, izinkan akses ke halaman admin
                return $next($request);
            }
        }

        // Jika user tidak login ATAU login tapi bukan Admin:
        // KOREKSI UTAMA: Ganti redirect ke '/dashboard' (yang tidak ada) 
        // menjadi redirect ke halaman utama '/' (yang pasti ada).
        return redirect('/')->with('error', 'Akses ditolak. Anda bukan Administrator.');
    }
}