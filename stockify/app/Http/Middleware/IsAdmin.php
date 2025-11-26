<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Pastikan user sudah login
        if (!auth()->check()) {
            // Jika belum login, arahkan ke halaman login
            return redirect()->route('login');
        }

        // Pastikan user yang login memiliki role 'admin'
        if (auth()->user()->role !== 'admin') {
            // Jika bukan admin, kembalikan 403 Forbidden
            abort(403, 'Unauthorized.');
            // Atau jika ingin redirect ke halaman lain:
            // return redirect('/');
        }

        // Jika lolos semua pengecekan, teruskan request
        return $next($request);
    }
}
