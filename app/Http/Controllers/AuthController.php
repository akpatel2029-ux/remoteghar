<?php

namespace App\Http\Controllers;

use App\Models\PlatformNotification;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->is_admin
                ? redirect()->route('admin.index')
                : redirect()->route('trainer.dashboard');
        }

        $settings = SiteSetting::allAsArray();
        return view('auth.login', compact('settings'));
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (Auth::user()->is_admin) {
                return redirect()->intended(route('admin.index'));
            }

            return redirect()->intended(route('trainer.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Invalid email or password. Please check your credentials.',
        ])->onlyInput('email');
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('trainer.dashboard');
        }

        $settings = SiteSetting::allAsArray();
        return view('auth.register', compact('settings'));
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'city' => ['required', 'string', 'max:80'],
            'languages' => ['required', 'string', 'max:255'],
            'skills' => ['required', 'string', 'max:255'],
            'upi_id' => ['nullable', 'string', 'max:120'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'city' => $validated['city'],
            'languages' => $validated['languages'],
            'skills' => $validated['skills'],
            'upi_id' => $validated['upi_id'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'trainer',
            'is_admin' => false,
            'tier' => 'Bronze',
            'certification_level' => 0,
            'is_verified' => false,
        ]);

        PlatformNotification::create([
            'user_id' => $user->id,
            'title' => 'Welcome to Remote Ghar AI LLP',
            'message' => 'Your trainer account is active. Complete Level 1 Certification to unlock higher-paying RLHF and annotation tasks.',
            'type' => 'system',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('trainer.dashboard')->with('success', 'Welcome to Remote Ghar AI LLP! Your trainer account has been created.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'You have been logged out successfully.');
    }
}
