<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrganizerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        if ($user->role === 'superadmin') return $next($request); // Superadmin bebas

        // Cek jika dia login manual sebagai Organizer
        if ($user->role === 'organizer') {
            // Binding Global Scope (Supaya query hanya ambil data miliknya)
            view()->share('currentOrganizerId', $user->organizer_id);
            return $next($request);
        }

        abort(403, 'Akses ditolak. Anda bukan penyelenggara.');
    }
}