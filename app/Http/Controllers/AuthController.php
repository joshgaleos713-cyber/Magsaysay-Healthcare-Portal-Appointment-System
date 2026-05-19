<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $login = $request->input('login');
        $password = $request->input('password');

        $user = User::where('email', $login)
            ->orWhere('username', $login)
            ->orWhere('name', $login)
            ->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            return back()->withErrors(['login' => 'Invalid credentials'])->withInput();
        }

        if ($user->is_admin) {
            return back()->withErrors([
                'login' => 'This is an admin account. Please sign in using the Admin Portal.',
            ])->withInput();
        }

        Auth::login($user, $request->filled('remember'));

        return redirect()->intended(route('dashboard'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {

        $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'suffix' => 'nullable|string|max:10',
            'email' => 'required|email|unique:users,email',
            'username' => 'nullable|string|unique:users,username',
            'phone' => ['nullable', 'regex:/^[0-9]+$/', 'max:25'],
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'first_name' => $request->input('first_name'),
            'middle_name' => $request->input('middle_name'),
            'last_name' => $request->input('last_name'),
            'suffix' => $request->input('suffix'),
            'name' => trim($request->input('first_name').' '.$request->input('last_name')),
            'email' => $request->input('email'),
            'username' => $request->input('username'),
            'phone' => $request->input('phone'),
            'password' => Hash::make($request->input('password')),
            'is_admin' => false,
        ]);

        Auth::login($user);

        return redirect(route('dashboard'));
    }

    public function logout(Request $request)
    {
        try {
            // Logout the user
            Auth::logout();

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
                    'redirect' => route('home')
                ]);
            }

            // For regular requests, redirect with cache control headers
            return redirect()->route('home')->withHeaders([
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => '0'
            ]);

        } catch (\Exception $e) {
            // Log the error for debugging
            \Log::error('Logout error: ' . $e->getMessage());

            // If there's an error, still redirect to home
            return redirect()->route('home')->withHeaders([
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => '0'
            ]);
        }
    }
}
