<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HrdMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->user()->isHrd() && !auth()->user()->isAdmin()) {
            abort(403, 'Akses ditolak. Hanya HRD atau Admin yang diizinkan.');
        }
        return $next($request);
    }
}
