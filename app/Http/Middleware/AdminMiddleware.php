<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Se não for admin, mostra o erro 403 (proibido)
        if (! $request->user()->is_admin) {
            abort(403);
        }

        return $next($request);
    }
}
