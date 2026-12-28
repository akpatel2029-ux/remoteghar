<?php

namespace App\Http\Controllers;

use App\Models\PaymentDetail;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\VendorApplication;
use App\Services\GoogleSheetSyncService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class VendorController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->role === 'vendor') {
            return redirect()->route('vendor.panel');
        }

        return view('vendor.login', [
            'settings' => SiteSetting::allAsArray(),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();
            if ($user->role === 'vendor') {
                $app = VendorApplication::whereRaw('LOWER(email) = ?', [strtolower($user->email)])->latest()->first();
                if ($app && $app->status === 'approved') {
                    return redirect()->route('vendor.panel');
                }
                Auth::logout();
                return back()->withErrors(['email' => 'Your vendor application is not approved yet.'])->onlyInput('email');
            }
            Auth::logout();
        }

        return back()->withErrors(['email' => 'Invalid vendor credentials.'])->onlyInput('email');
    }

    public function panel(): View|RedirectResponse
    {
        if (!Auth::check() || Auth::user()->role !== 'vendor') {
            return redirect()->route('vendor.login');
        }

        $user = Auth::user();
        $application = VendorApplication::with('assignedProject')
            ->whereRaw('LOWER(email) = ?', [strtolower($user->email)])
            ->latest()
            ->first();

        if (!$application || $application->status !== 'approved') {
            Auth::logout();
            return redirect()->route('vendor.login')->withErrors(['email' => 'Vendor approval is required to access the Vendor Panel.']);
        }

        $settings = SiteSetting::allAsArray();
        $projects = Project::whereIn('status', ['available', 'in_progress', 'upcoming'])->latest()->get();
        $paymentDetails = PaymentDetail::whereRaw('LOWER(email) = ?', [strtolower($user->email)])->latest()->get();

        return view('vendor.panel', compact('user', 'application', 'settings', 'projects', 'paymentDetails'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        if (!Auth::check() || Auth::user()->role !== 'vendor') {
            abort(403);
        }

        $user = Auth::user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'city' => ['nullable', 'string', 'max:80'],
            'skills' => ['nullable', 'string', 'max:255'],
            'upi_id' => ['nullable', 'string', 'max:120'],
            'team_size' => ['nullable', 'string', 'max:60'],
        ]);

        $user->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? $user->phone,
            'city' => $validated['city'] ?? $user->city,
            'skills' => $validated['skills'] ?? $user->skills,
            'upi_id' => $validated['upi_id'] ?? $user->upi_id,
        ]);
        GoogleSheetSyncService::upsertRow('Users', GoogleSheetSyncService::formatUserRow($user->fresh()));

        $app = VendorApplication::whereRaw('LOWER(email) = ?', [strtolower($user->email)])->latest()->first();
        if ($app) {
            $app->update([
                'name' => $validated['name'],
                'whatsapp' => $validated['phone'] ?? $app->whatsapp,
                'skills' => $validated['skills'] ?? $app->skills,
                'team_size' => $validated['team_size'] ?? $app->team_size,
                'upi_id' => $validated['upi_id'] ?? $app->upi_id,
            ]);
            GoogleSheetSyncService::upsertRow('VendorApplications', GoogleSheetSyncService::formatVendorRow($app->fresh()));
        }

        return back()->with('success', 'Vendor profile & UPI details updated.');
    }

    public function changePassword(Request $request): RedirectResponse
    {
        if (!Auth::check() || Auth::user()->role !== 'vendor') {
            abort(403);
        }

        $user = Auth::user();
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:4', 'confirmed'],
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update(['password' => Hash::make($validated['new_password'])]);
        GoogleSheetSyncService::upsertRow('Users', GoogleSheetSyncService::formatUserRow($user->fresh()));

        return back()->with('success', 'Vendor password changed successfully.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('vendor.login')->with('success', 'Logged out from Vendor Panel.');
    }
}
