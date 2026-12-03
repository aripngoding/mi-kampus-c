<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show the unified login portal with separate Dashboard Home & Admin tabs.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Authenticate user and route to either Dashboard Home or Dashboard Admin.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'        => ['required', 'email'],
            'password'     => ['required', 'string'],
            'login_target' => ['required', 'in:home,admin'],
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt([
            'email'    => $credentials['email'],
            'password' => $credentials['password'],
        ], $remember)) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi salah.'])
                ->withInput($request->only('email', 'login_target', 'remember'));
        }

        $user = Auth::user();

        if ($credentials['login_target'] === 'admin') {
            if (! in_array($user->role, ['admin', 'superadmin'], true)) {
                Auth::logout();

                return back()
                    ->withErrors(['email' => 'Akun ini tidak memiliki akses ke Dashboard Admin.'])
                    ->withInput($request->only('email', 'login_target', 'remember'));
            }

            $request->session()->regenerate();

            return redirect()->intended('/admin');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    /**
     * Show the registration page for Dashboard Home users.
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Register a new Dashboard Home user account.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'user',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    /**
     * Log out the current user and return to the login portal.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
