<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Prefer the admin guard on admin routes; fallback keeps behavior for any
        // accidental usage outside the admin group.
        $user = $request->user('admin') ?? Auth::guard('admin')->user() ?? $request->user();

        if (! $user || ! $user->is_admin) {
            abort(403, 'Unauthorized.');
        }

        return $next($request);
    }
}
