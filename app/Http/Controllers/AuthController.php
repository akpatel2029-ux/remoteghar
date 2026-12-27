<?php

namespace App\Http\Controllers;

use App\Mail\RegistrationWelcomeMail;
use App\Models\PlatformNotification;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\GoogleSheetSyncService;
use App\Services\MailerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            if (Auth::user()->is_admin) {
                return redirect()->route('admin.index');
            }
            if (Auth::user()->role === 'hr') {
                return redirect()->route('hr.index');
            }
            if (Auth::user()->role === 'vendor') {
                return redirect()->route('vendor.panel');
            }
            return redirect()->route('trainer.dashboard');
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
            if (Auth::user()->role === 'hr') {
                return redirect()->intended(route('hr.index'));
            }
            if (Auth::user()->role === 'vendor') {
                return redirect()->intended(route('vendor.panel'));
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
            'email' => ['required', 'email', 'max:150'],
            'password' => ['required', 'string', 'min:1'],
        ]);

        $email = strtolower(trim($validated['email']));
        $existingUser = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if ($existingUser && $existingUser->is_admin) {
            return back()->withErrors([
                'email' => 'This email belongs to an administrator account. Please login instead.',
            ])->onlyInput('email');
        }

        if ($existingUser) {
            $existingUser->update([
                'name' => $validated['name'],
                'password' => Hash::make($validated['password']),
            ]);
            $user = $existingUser;
            GoogleSheetSyncService::upsertRow('Users', GoogleSheetSyncService::formatUserRow($user));
        } else {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $email,
                'password' => Hash::make($validated['password']),
                'role' => 'trainer',
                'is_admin' => false,
                'tier' => 'Bronze',
                'certification_level' => 0,
                'is_verified' => false,
            ]);

            $notif = PlatformNotification::create([
                'user_id' => $user->id,
                'title' => 'Welcome to Remote Ghar AI',
                'message' => 'Your Remote Ghar AI account is active. Apply to live projects and request your certificate.',
                'type' => 'system',
            ]);

            GoogleSheetSyncService::upsertRow('Users', GoogleSheetSyncService::formatUserRow($user));
            GoogleSheetSyncService::upsertRow('PlatformNotifications', [
                $notif->id,
                $notif->user_id ?? '',
                $notif->title,
                $notif->message,
                $notif->type,
                $notif->is_read ? 'Yes' : 'No',
                optional($notif->created_at)->toDateTimeString(),
            ]);
        }

        MailerService::send(
            $user->email,
            'Congratulations! Welcome to Remote Ghar AI',
            new RegistrationWelcomeMail($user),
            'emails.registration-welcome',
            ['user' => $user],
            'welcome'
        );

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Congratulations! Your Remote Ghar AI account is created. A welcome email has been sent to ' . $user->email);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'You have been logged out successfully.');
    }
}
