<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsNotAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user('web') ?? Auth::guard('web')->user() ?? $request->user();

        if ($user && ($user->is_admin ?? false)) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('admin.login')
                ->with('status', 'Admin accounts must sign in through the Admin Portal.');
        }

        return $next($request);
    }
}
