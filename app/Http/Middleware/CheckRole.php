<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        if (!$request->user()->is_active) {
            auth()->logout();
            return redirect()->route('login')->with('error', 'Compte désactivé.');
        }

        foreach ($roles as $role) {
            if ($request->user()->role && $request->user()->role->slug === $role) {
                return $next($request);
            }
        }

        if ($request->user()->isSuperAdmin()) {
            return $next($request);
        }

        abort(403, 'Accès non autorisé.');
    }
}
