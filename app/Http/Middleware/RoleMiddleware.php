<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Pemakaian di route: middleware('role:admin,petugas')
     * Daftar role setelah tanda ":" masuk ke parameter $roles.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Guest (belum login) -> arahkan ke halaman login
        if (! $request->user()) {
            return redirect()->route('login');
        }

        // Sudah login tapi role tidak termasuk yang diizinkan -> 403
        if (! in_array($request->user()->role, $roles)) {
            abort(403, 'Anda tidak punya hak akses ke halaman ini.');
        }

        return $next($request);
    }
}
