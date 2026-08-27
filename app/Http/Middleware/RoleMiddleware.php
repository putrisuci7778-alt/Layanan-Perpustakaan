<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // kalau belum login
        if (!auth()->check()) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        // kalau role tidak sesuai
        if (!in_array(auth()->user()->role, $roles)) {
            return redirect('/')->with('error', 'Akses ditolak');
        }

        return $next($request);
    }
}