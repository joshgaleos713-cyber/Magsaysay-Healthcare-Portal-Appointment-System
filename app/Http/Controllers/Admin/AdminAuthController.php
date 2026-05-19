<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Auth\Events\Failed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $this->ensureIsNotRateLimited($request);

        $login = trim($request->input('login'));
        $password = $request->input('password');

        $user = User::where('username', $login)
            ->orWhere('email', $login)
            ->orWhere('name', $login)
            ->first();

        if (! $user || ! $user->is_admin || ! Hash::check($password, $user->password)) {
            RateLimiter::hit($this->throttleKey($request));

            if ($user) {
                event(new Failed('admin', $user, ['login' => $login]));
            }

            throw ValidationException::withMessages([
                'login' => 'These credentials do not match an admin account.',
            ]);
        }

        RateLimiter::clear($this->throttleKey($request));

        Auth::guard('admin')->login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request)
    {
        try {
            // Logout the admin user
            Auth::guard('admin')->logout();

            // Clear all session data
            $request->session()->invalidate();

            // Regenerate the session token to prevent CSRF issues
            $request->session()->regenerateToken();

            // Clear any cached CSRF tokens
            $request->session()->forget('_token');

            // Regenerate session ID for security
            $request->session()->regenerate();

            // Return JSON response for AJAX requests
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Logged out successfully',
                    'redirect' => route('admin.login')
                ]);
            }

            // For regular requests, redirect with cache control headers
            return redirect()->route('admin.login')->withHeaders([
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => '0'
            ]);

        } catch (\Exception $e) {
            // If there's an error, still redirect to login
            return redirect()->route('admin.login')->withHeaders([
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => '0'
            ]);
        }
    }

    protected function ensureIsNotRateLimited(Request $request): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey($request), 5)) {
            return;
        }

        event(new Lockout($request));

        $seconds = RateLimiter::availableIn($this->throttleKey($request));

        throw ValidationException::withMessages([
            'login' => 'Too many login attempts. Please try again in ' . $seconds . ' seconds.',
        ]);
    }

    protected function throttleKey(Request $request): string
    {
        return Str::transliterate(Str::lower($request->input('login', '')) . '|' . $request->ip());
    }
}
