<?php

namespace App\Http\Controllers;

use App\Mail\HiringMessageMail;
use App\Models\Certification;
use App\Models\Lead;
use App\Models\MailLog;
use App\Models\PaymentDetail;
use App\Models\Payout;
use App\Models\PlatformNotification;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\TaskAssignment;
use App\Models\User;
use App\Models\VendorApplication;
use App\Services\BulkImportService;
use App\Services\GoogleSheetSyncService;
use App\Services\MailerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class HrController extends Controller
{
    private function isHrOrAdmin(): bool
    {
        return Auth::check() && (Auth::user()->role === 'hr' || Auth::user()->is_admin);
    }

    private function ensureHr(): void
    {
        if (!$this->isHrOrAdmin()) {
            abort(403);
        }
    }

    public function index(): View|RedirectResponse
    {
        if (!$this->isHrOrAdmin()) {
            return view('hr.login', [
                'settings' => SiteSetting::allAsArray(),
            ]);
        }

        GoogleSheetSyncService::ensureAutoSynced();

        $user = Auth::user();
        $settings = SiteSetting::allAsArray();
        $projects = Project::latest()->get();
        $users = User::where('role', '!=', 'admin')->latest()->get();
        $trainers = $users->where('role', 'trainer');
        $payouts = Payout::with('user')->latest()->get();
        $assignments = TaskAssignment::with(['user', 'project'])->latest()->take(25)->get();
        $vendors = VendorApplication::latest()->get();
        $certifications = Certification::with('user')->latest()->get();
        $leads = Lead::latest()->get();
        $paymentDetails = PaymentDetail::latest()->get();

        $stats = [
            'live_projects' => $projects->whereIn('status', ['available', 'in_progress'])->count(),
            'total_projects' => $projects->count(),
            'upcoming_projects' => $projects->where('status', 'upcoming')->count(),
            'total_users' => $trainers->count(),
            'verified_users' => $trainers->where('is_verified', true)->count(),
            'upi_users' => $trainers->filter(fn ($u) => !empty($u->upi_id))->count(),
            'pending_payouts' => $payouts->whereIn('status', ['pending', 'processing'])->count(),
            'total_paid_out' => (float) $payouts->where('status', 'completed')->sum('amount'),
            'leads_total' => $leads->count(),
            'leads_interested' => $leads->where('status', 'interested')->count(),
        ];

        $excludedMailEmails = User::where(function ($q) {
            $q->where('is_admin', true)->orWhereIn('role', ['admin', 'hr', 'vendor']);
        })->pluck('email')->map(fn ($e) => strtolower(trim((string) $e)))->all();

        $mailQuery = MailLog::whereNotIn(\Illuminate\Support\Facades\DB::raw('LOWER(to_email)'), $excludedMailEmails);
        $mailStats = [
            'total' => (clone $mailQuery)->count(),
            'today' => (clone $mailQuery)->whereDate('created_at', today())->count(),
            'passed' => (clone $mailQuery)->where('status', 'passed')->count(),
            'failed' => (clone $mailQuery)->where('status', 'failed')->count(),
            'hiring_sent' => (clone $mailQuery)->where('type', 'hiring')->where('status', 'passed')->count(),
        ];
        $recentHiringMails = (clone $mailQuery)->where('type', 'hiring')->latest()->take(10)->get();

        return view('hr.dashboard', compact(
            'user',
            'settings',
            'projects',
            'users',
            'trainers',
            'payouts',
            'assignments',
            'vendors',
            'certifications',
            'leads',
            'paymentDetails',
            'stats',
            'mailStats',
            'recentHiringMails'
        ));
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            if (Auth::user()->role === 'hr' || Auth::user()->is_admin) {
                return redirect()->route('hr.index');
            }
            Auth::logout();
        }

        return back()->withErrors(['email' => 'Invalid HR credentials.'])->withInput($request->only('email'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('hr.index')->with('success', 'Logged out from HR Department.');
    }

    public function sendHiringMail(Request $request): RedirectResponse
    {
        $this->ensureHr();

        $validated = $request->validate([
            'to_email' => ['nullable', 'email', 'max:180'],
            'selected_emails' => ['nullable', 'array'],
            'selected_emails.*' => ['string'],
            'pasted_emails' => ['nullable', 'string', 'max:50000'],
            'emails_file' => ['nullable', 'file', 'mimes:csv,txt,xlsx', 'max:5120'],
            'candidate_name' => ['nullable', 'string', 'max:120'],
            'position_title' => ['nullable', 'string', 'max:180'],
            'subject' => ['required', 'string', 'max:200'],
            'message_body' => ['required', 'string', 'max:5000'],
        ]);

        $excludedEmails = User::where(function ($q) {
            $q->where('is_admin', true)->orWhereIn('role', ['admin', 'hr', 'vendor']);
        })->pluck('email')->map(fn ($e) => strtolower(trim((string) $e)))->all();

        $recipients = array_values(array_filter(
            BulkImportService::collectUniqueEmails(
                array_merge($validated['selected_emails'] ?? [], !empty($validated['to_email']) ? [$validated['to_email']] : []),
                $validated['pasted_emails'] ?? null,
                $request->file('emails_file')
            ),
            fn ($em) => !in_array(strtolower($em), $excludedEmails, true)
        ));

        if (empty($recipients)) {
            return back()->with('error', 'Please select users, enter/paste emails, or upload a CSV/Excel file.');
        }

        $hrName = Auth::user()->name ?: 'Remote Ghar AI HR Team';
        $position = $validated['position_title'] ?: 'AI Trainer / Remote Opportunity';
        $sentCount = 0;

        foreach ($recipients as $email) {
            $user = User::whereRaw('LOWER(email) = ?', [$email])->first();
            $candName = $user ? $user->name : ($validated['candidate_name'] ?: explode('@', $email)[0]);

            $sent = MailerService::send(
                $email,
                $validated['subject'],
                new HiringMessageMail(
                    $candName,
                    $validated['subject'],
                    $position,
                    $validated['message_body'],
                    $hrName
                ),
                'emails.hiring-message',
                [
                    'candidateName' => $candName,
                    'mailSubject' => $validated['subject'],
                    'positionTitle' => $position,
                    'messageBody' => $validated['message_body'],
                    'hrName' => $hrName,
                ],
                'hiring'
            );
            if ($sent) {
                $sentCount++;
            }
        }

        $total = count($recipients);
        return back()->with(
            $sentCount > 0 ? 'success' : 'error',
            $sentCount > 0
                ? "Hiring message sent to {$sentCount} of {$total} recipients!"
                : 'Mail could not be delivered. Check Admin -> Manage Account mail settings or Mail Logs.'
        );
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $this->ensureHr();
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'city' => ['nullable', 'string', 'max:80'],
            'bio' => ['nullable', 'string', 'max:600'],
        ]);

        $user->update($validated);
        GoogleSheetSyncService::upsertRow('Users', GoogleSheetSyncService::formatUserRow($user->fresh()));

        return back()->with('success', 'HR profile updated successfully.');
    }

    public function changePassword(Request $request): RedirectResponse
    {
        $this->ensureHr();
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

        return back()->with('success', 'HR account password changed successfully.');
    }

    public function toggleUserVerify(User $user): RedirectResponse
    {
        $this->ensureHr();
        $user->update(['is_verified' => !$user->is_verified]);
        GoogleSheetSyncService::upsertRow('Users', GoogleSheetSyncService::formatUserRow($user->fresh()));
        return back()->with('success', 'User verification status updated.');
    }

    public function updatePayout(Request $request, Payout $payout): RedirectResponse
    {
        $this->ensureHr();
        $validated = $request->validate([
            'status' => ['required', 'in:pending,processing,completed,rejected'],
            'reference_no' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $payout->update([
            'status' => $validated['status'],
            'reference_no' => $validated['reference_no'] ?? $payout->reference_no,
            'notes' => $validated['notes'] ?? $payout->notes,
            'paid_at' => $validated['status'] === 'completed' ? now() : $payout->paid_at,
        ]);

        $freshPayout = $payout->fresh();
        GoogleSheetSyncService::upsertRow('Payouts', GoogleSheetSyncService::formatPayoutRow($freshPayout));

        PlatformNotification::create([
            'user_id' => $payout->user_id,
            'title' => 'HR Payout ' . ucfirst($validated['status']),
            'message' => 'Your payout of ₹' . number_format($payout->amount, 2) . ' via ' . $payout->method . ' is now ' . $validated['status'] . '.',
            'type' => 'payout',
        ]);

        return back()->with('success', 'Payout updated by HR.');
    }

    public function sendNotification(Request $request): RedirectResponse
    {
        $this->ensureHr();
        $validated = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'title' => ['required', 'string', 'max:140'],
            'message' => ['required', 'string', 'max:1000'],
            'type' => ['required', 'in:info,task,payout,certification,system'],
        ]);

        PlatformNotification::create($validated);
        return back()->with('success', 'HR notification sent.');
    }

    public function storeLead(Request $request): RedirectResponse
    {
        $this->ensureHr();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:160'],
            'city' => ['nullable', 'string', 'max:100'],
            'source' => ['nullable', 'string', 'max:100'],
            'assigned_to' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $lead = Lead::create($validated + [
            'status' => 'new',
            'source' => $validated['source'] ?: 'HR',
            'created_by' => Auth::user()->name,
        ]);

        GoogleSheetSyncService::upsertRow('Leads', GoogleSheetSyncService::formatLeadRow($lead));

        return back()->with('success', 'Lead added and ready on /lids.');
    }
}
