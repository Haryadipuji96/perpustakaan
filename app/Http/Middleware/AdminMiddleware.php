<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // ✅ IMPORT INI
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Pakai Auth::check() bukan auth()->check()
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Pakai Auth::user() bukan auth()->user()
        if (Auth::user()->hak_akses !== 'admin') {
            abort(403, 'Akses hanya untuk administrator.');
        }

        return $next($request);
    }
}