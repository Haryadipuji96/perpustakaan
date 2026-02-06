<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AnggotaMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cek jika user belum login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Cek hak akses
        $user = Auth::user();
        
        // Jika bukan admin DAN bukan anggota, maka forbidden
        if ($user->hak_akses !== 'anggota' && $user->hak_akses !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}