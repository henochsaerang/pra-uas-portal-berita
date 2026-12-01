<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Menolak pengunjung yang belum login atau bukan admin.
     * Dipakai di route dengan middleware 'role:admin'.
     */
    public function handle(Request $request, Closure $next, string $role = 'admin'): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        abort_unless($user->role === $role, 403, 'Halaman ini hanya untuk admin.');

        return $next($request);
    }
}
