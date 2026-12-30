<?php

namespace App\Http\Controllers;

use App\Models\PaymentDetail;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\VendorApplication;
use App\Models\VendorTeamMember;
use App\Models\VendorWorkEntry;
use App\Services\GoogleSheetSyncService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class VendorController extends Controller
{
    private function ensureApprovedVendor(): array
    {
        if (!Auth::check() || Auth::user()->role !== 'vendor') {
            abort(403, 'Vendor access required.');
        }

        $user = Auth::user();
        $application = VendorApplication::with('assignedProject')
            ->whereRaw('LOWER(email) = ?', [strtolower($user->email)])
            ->latest()
            ->first();

        if (!$application || $application->status !== 'approved') {
            abort(403, 'Vendor approval is required.');
        }

        return [$user, $application];
    }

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
        $teamMembers = VendorTeamMember::where('vendor_user_id', $user->id)->latest()->get();
        $workEntries = VendorWorkEntry::with(['teamMember', 'project'])
            ->where('vendor_user_id', $user->id)
            ->latest()
            ->get();

        $workStats = [
            'total_entries' => $workEntries->count(),
            'total_amount' => (float) $workEntries->sum('amount'),
            'done_amount' => (float) $workEntries->where('payment_status', 'done')->sum('amount'),
            'due_amount' => (float) $workEntries->where('payment_status', 'due')->sum('amount'),
            'failed_amount' => (float) $workEntries->where('payment_status', 'failed')->sum('amount'),
            'due_count' => $workEntries->where('payment_status', 'due')->count(),
            'done_count' => $workEntries->where('payment_status', 'done')->count(),
            'failed_count' => $workEntries->where('payment_status', 'failed')->count(),
        ];

        return view('vendor.panel', compact(
            'user',
            'application',
            'settings',
            'projects',
            'paymentDetails',
            'teamMembers',
            'workEntries',
            'workStats'
        ));
    }

    public function storeTeamMember(Request $request): RedirectResponse
    {
        [$user] = $this->ensureApprovedVendor();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'role' => ['nullable', 'string', 'max:100'],
            'skills' => ['nullable', 'string', 'max:255'],
            'upi_id' => ['nullable', 'string', 'max:120'],
            'bank_account' => ['nullable', 'string', 'max:120'],
            'ifsc_code' => ['nullable', 'string', 'max:40'],
        ]);

        $member = VendorTeamMember::create($validated + [
            'vendor_user_id' => $user->id,
            'is_active' => true,
        ]);

        GoogleSheetSyncService::upsertRow('VendorTeamMembers', GoogleSheetSyncService::formatVendorTeamMemberRow($member));

        return back()->with('success', 'Team member "' . $member->name . '" added with payment details.');
    }

    public function updateTeamMember(Request $request, VendorTeamMember $teamMember): RedirectResponse
    {
        [$user] = $this->ensureApprovedVendor();
        if ((int) $teamMember->vendor_user_id !== (int) $user->id) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'role' => ['nullable', 'string', 'max:100'],
            'skills' => ['nullable', 'string', 'max:255'],
            'upi_id' => ['nullable', 'string', 'max:120'],
            'bank_account' => ['nullable', 'string', 'max:120'],
            'ifsc_code' => ['nullable', 'string', 'max:40'],
        ]);

        $teamMember->update($validated);
        GoogleSheetSyncService::upsertRow('VendorTeamMembers', GoogleSheetSyncService::formatVendorTeamMemberRow($teamMember->fresh()));

        return back()->with('success', 'Team member "' . $teamMember->name . '" updated.');
    }

    public function deleteTeamMember(VendorTeamMember $teamMember): RedirectResponse
    {
        [$user] = $this->ensureApprovedVendor();
        if ((int) $teamMember->vendor_user_id !== (int) $user->id) {
            abort(403);
        }

        $id = $teamMember->id;
        $teamMember->delete();
        GoogleSheetSyncService::deleteRow('VendorTeamMembers', $id);

        return back()->with('success', 'Team member removed.');
    }

    public function storeWorkEntry(Request $request): RedirectResponse
    {
        [$user] = $this->ensureApprovedVendor();

        $validated = $request->validate([
            'vendor_team_member_id' => ['nullable', 'exists:vendor_team_members,id'],
            'project_id' => ['nullable', 'exists:projects,id'],
            'worker_name' => ['nullable', 'string', 'max:120'],
            'worker_upi' => ['nullable', 'string', 'max:120'],
            'work_title' => ['required', 'string', 'max:200'],
            'work_data' => ['nullable', 'string', 'max:2000'],
            'work_date' => ['nullable', 'date'],
            'amount' => ['required', 'numeric', 'min:0'],
            'payment_status' => ['required', 'in:due,done,failed'],
            'utr_ref' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $member = null;
        if (!empty($validated['vendor_team_member_id'])) {
            $member = VendorTeamMember::where('id', $validated['vendor_team_member_id'])
                ->where('vendor_user_id', $user->id)
                ->first();
        }

        $workerName = trim((string) ($validated['worker_name'] ?? ''));
        if ($workerName === '' && $member) {
            $workerName = $member->name;
        }
        if ($workerName === '') {
            return back()->withErrors(['worker_name' => 'Please select a team member or enter a worker name.'])->withInput();
        }

        $workerUpi = trim((string) ($validated['worker_upi'] ?? ''));
        if ($workerUpi === '' && $member && $member->upi_id) {
            $workerUpi = $member->upi_id;
        }

        $entry = VendorWorkEntry::create([
            'vendor_user_id' => $user->id,
            'vendor_team_member_id' => $member?->id,
            'project_id' => $validated['project_id'] ?? null,
            'worker_name' => $workerName,
            'worker_upi' => $workerUpi ?: null,
            'work_title' => $validated['work_title'],
            'work_data' => $validated['work_data'] ?? null,
            'work_date' => $validated['work_date'] ?? now()->toDateString(),
            'amount' => $validated['amount'],
            'payment_status' => $validated['payment_status'],
            'utr_ref' => $validated['utr_ref'] ?? null,
            'paid_at' => $validated['payment_status'] === 'done' ? now() : null,
            'notes' => $validated['notes'] ?? null,
        ]);

        GoogleSheetSyncService::upsertRow('VendorWorkEntries', GoogleSheetSyncService::formatVendorWorkEntryRow($entry));

        return back()->with('success', 'Work entry & payment record saved for ' . $workerName . '.');
    }

    public function updateWorkEntry(Request $request, VendorWorkEntry $workEntry): RedirectResponse
    {
        [$user] = $this->ensureApprovedVendor();
        if ((int) $workEntry->vendor_user_id !== (int) $user->id) {
            abort(403);
        }

        $validated = $request->validate([
            'payment_status' => ['required', 'in:due,done,failed'],
            'amount' => ['nullable', 'numeric', 'min:0'],
            'worker_upi' => ['nullable', 'string', 'max:120'],
            'utr_ref' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $status = $validated['payment_status'];
        $workEntry->update([
            'payment_status' => $status,
            'amount' => isset($validated['amount']) ? $validated['amount'] : $workEntry->amount,
            'worker_upi' => array_key_exists('worker_upi', $validated) && $validated['worker_upi'] !== null
                ? $validated['worker_upi']
                : $workEntry->worker_upi,
            'utr_ref' => $validated['utr_ref'] ?? $workEntry->utr_ref,
            'notes' => $validated['notes'] ?? $workEntry->notes,
            'paid_at' => $status === 'done' ? ($workEntry->paid_at ?? now()) : null,
        ]);

        GoogleSheetSyncService::upsertRow('VendorWorkEntries', GoogleSheetSyncService::formatVendorWorkEntryRow($workEntry->fresh()));

        return back()->with('success', 'Work payment status updated to ' . strtoupper($status) . '.');
    }

    public function deleteWorkEntry(VendorWorkEntry $workEntry): RedirectResponse
    {
        [$user] = $this->ensureApprovedVendor();
        if ((int) $workEntry->vendor_user_id !== (int) $user->id) {
            abort(403);
        }

        $id = $workEntry->id;
        $workEntry->delete();
        GoogleSheetSyncService::deleteRow('VendorWorkEntries', $id);

        return back()->with('success', 'Work entry deleted.');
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
            'bank_account' => ['nullable', 'string', 'max:120'],
            'ifsc_code' => ['nullable', 'string', 'max:40'],
            'account_holder_name' => ['nullable', 'string', 'max:120'],
            'bank_name' => ['nullable', 'string', 'max:120'],
            'team_size' => ['nullable', 'string', 'max:60'],
        ]);

        $user->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? $user->phone,
            'city' => $validated['city'] ?? $user->city,
            'skills' => $validated['skills'] ?? $user->skills,
            'upi_id' => $validated['upi_id'] ?? $user->upi_id,
            'bank_account' => $validated['bank_account'] ?? $user->bank_account,
            'ifsc_code' => $validated['ifsc_code'] ?? $user->ifsc_code,
            'account_holder_name' => $validated['account_holder_name'] ?? $user->account_holder_name,
            'bank_name' => $validated['bank_name'] ?? $user->bank_name,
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
                'bank_account' => $validated['bank_account'] ?? $app->bank_account,
                'ifsc_code' => $validated['ifsc_code'] ?? $app->ifsc_code,
                'account_holder_name' => $validated['account_holder_name'] ?? $app->account_holder_name,
                'bank_name' => $validated['bank_name'] ?? $app->bank_name,
            ]);
            GoogleSheetSyncService::upsertRow('VendorApplications', GoogleSheetSyncService::formatVendorRow($app->fresh()));
        }

        return back()->with('success', 'Vendor profile, UPI & Bank details updated.');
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
