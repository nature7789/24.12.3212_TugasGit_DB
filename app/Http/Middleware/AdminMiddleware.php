<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sudah login DAN rolenya adalah 'admin'
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request);
        }

        // Jika bukan admin atau belum login, arahkan ke halaman login admin dengan pesan error
        return redirect()->route('admin.login')->with('error', 'Anda tidak memiliki akses sebagai Admin. Silakan login dengan akun yang benar.');
    }
}