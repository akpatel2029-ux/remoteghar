<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessAudioTranscriptionJob;
use App\Mail\CertificateApprovedMail;
use App\Mail\HiringMessageMail;
use App\Mail\QueryTicketSolvedMail;
use App\Mail\TranscriptionClientDeliveryMail;
use App\Models\Certification;
use App\Models\GapAudit;
use App\Models\Lead;
use App\Models\MailLog;
use App\Models\PaymentDetail;
use App\Models\Payout;
use App\Models\PlatformNotification;
use App\Models\Project;
use App\Models\Query;
use App\Models\SiteSetting;
use App\Models\Subscriber;
use App\Models\TaskAssignment;
use App\Models\TeamMember;
use App\Models\TranscriptionClientMail;
use App\Models\TranscriptionJob;
use App\Models\TranscriptionTask;
use App\Models\User;
use App\Models\VendorApplication;
use App\Models\VendorTeamMember;
use App\Models\VendorWorkEntry;
use App\Services\AudioTranscriptionService;
use App\Services\BulkImportService;
use App\Services\ExcelExportService;
use App\Services\GoogleSheetSyncService;
use App\Services\MailerService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminController extends Controller
{
    private function ensureAdmin(): void
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            abort(403);
        }
    }

    public function index(): View|RedirectResponse
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            return view('admin.login');
        }

        GoogleSheetSyncService::ensureAutoSynced();

        $settings = SiteSetting::allAsArray();
        $sheetUrl = GoogleSheetSyncService::getSpreadsheetUrl();
        $projects = Project::latest()->get();
        $allUsers = User::latest()->get();
        $trainers = $allUsers->where('role', 'trainer')->values();
        $assignments = TaskAssignment::with(['user', 'project'])->latest()->get();
        $payouts = Payout::with('user')->latest()->get();
        $queries = Query::latest()->get();
        $vendors = VendorApplication::latest()->get();
        $certifications = Certification::with('user')->latest()->get();
        $subscribers = Subscriber::latest()->get();
        $teamMembers = TeamMember::orderBy('sort_order')->latest()->get();
        $leads = Lead::latest()->get();
        $paymentDetails = PaymentDetail::latest()->get();
        $hrUsers = $allUsers->where('role', 'hr')->values();
        $vendorUsersByEmail = $allUsers->where('role', 'vendor')->keyBy(fn ($u) => strtolower(trim((string) $u->email)));
        $vendorTeamMembers = VendorTeamMember::latest()->get();
        $vendorWorkEntries = VendorWorkEntry::with(['vendor', 'teamMember', 'project'])->latest()->get();

        $stats = [
            'projects' => $projects->count(),
            'live_projects' => $projects->whereIn('status', ['available', 'in_progress'])->count(),
            'trainers' => $trainers->count(),
            'all_users' => $allUsers->count(),
            'verified_trainers' => $trainers->where('is_verified', true)->count(),
            'pending_reviews' => $assignments->where('status', 'submitted')->count(),
            'approved_tasks' => $assignments->where('status', 'approved')->count(),
            'pending_payouts' => $payouts->whereIn('status', ['pending', 'processing'])->count(),
            'total_paid_out' => (float) $payouts->where('status', 'completed')->sum('amount'),
            'queries_pending' => $queries->where('status', 'pending')->count(),
            'vendors_pending' => $vendors->where('status', 'pending')->count(),
            'gap_audits' => GapAudit::count(),
            'leads_total' => $leads->count(),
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
            'smtp_passed' => (clone $mailQuery)->where('status', 'passed')->where('driver', 'smtp')->count(),
            'script_passed' => (clone $mailQuery)->where('status', 'passed')->where('driver', 'apps_script')->count(),
            'by_type' => (clone $mailQuery)->selectRaw('type, count(*) as cnt')->groupBy('type')->pluck('cnt', 'type')->toArray(),
        ];
        $recentMailLogs = (clone $mailQuery)->latest()->take(20)->get();
        $transcriptionJobs = TranscriptionJob::latest()->take(50)->get();
        $transcriptionTasks = TranscriptionTask::with(['job', 'assignedUser'])->latest()->take(100)->get();
        $transcriptionUserStats = TranscriptionTask::with('assignedUser')
            ->whereNotNull('assigned_user_id')
            ->get()
            ->groupBy('assigned_user_id')
            ->map(function ($tasks) {
                $user = $tasks->first()->assignedUser;
                $submittedOrDone = $tasks->whereIn('status', ['submitted', 'approved', 'rejected']);
                return [
                    'user_id' => $user?->id,
                    'name' => $user?->name ?? 'Unknown User',
                    'email' => $user?->email ?? '',
                    'assigned_count' => $tasks->where('status', 'assigned')->count(),
                    'submitted_count' => $tasks->where('status', 'submitted')->count(),
                    'approved_count' => $tasks->where('status', 'approved')->count(),
                    'rejected_count' => $tasks->where('status', 'rejected')->count(),
                    'total_tasks' => $tasks->count(),
                    'worked_seconds' => round((float) $submittedOrDone->sum('duration_seconds'), 2),
                    'approved_seconds' => round((float) $tasks->where('status', 'approved')->sum('duration_seconds'), 2),
                    'approved_earnings' => round((float) $tasks->where('status', 'approved')->sum('earned_amount'), 2),
                    'pending_earnings' => round((float) $tasks->where('status', 'submitted')->sum('earned_amount'), 2),
                    'last_submitted_at' => $tasks->max('submitted_at'),
                ];
            })
            ->sortByDesc('worked_seconds')
            ->values();
        $transcriptionProviders = AudioTranscriptionService::getProviderStatus();
        $transcriptionClientMails = TranscriptionClientMail::latest()->take(30)->get();

        return view('admin.dashboard', compact(
            'settings',
            'sheetUrl',
            'projects',
            'allUsers',
            'trainers',
            'assignments',
            'payouts',
            'queries',
            'vendors',
            'certifications',
            'subscribers',
            'teamMembers',
            'leads',
            'paymentDetails',
            'hrUsers',
            'vendorUsersByEmail',
            'vendorTeamMembers',
            'vendorWorkEntries',
            'stats',
            'mailStats',
            'recentMailLogs',
            'transcriptionJobs',
            'transcriptionTasks',
            'transcriptionUserStats',
            'transcriptionProviders',
            'transcriptionClientMails'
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
            if (Auth::user()->is_admin) {
                return redirect()->route('admin.index');
            }
            Auth::logout();
        }

        return back()->withErrors(['email' => 'Invalid administrator credentials.']);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.index')->with('success', 'Logged out from Admin Console.');
    }

    public function storeProject(Request $request): RedirectResponse
    {
        $this->ensureAdmin();
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:80'],
            'language' => ['required', 'string', 'max:120'],
            'service_type' => ['required', 'string', 'max:120'],
            'task_rate' => ['required', 'numeric', 'min:1'],
            'description' => ['required', 'string'],
            'status' => ['required', 'in:available,upcoming,in_progress,completed'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date'],
            'deadline' => ['required', 'date'],
            'whatsapp_group_link' => ['nullable', 'string', 'max:500'],
            'community_name' => ['nullable', 'string', 'max:120'],
            'positions_info' => ['nullable', 'string', 'max:120'],
        ]);
        $validated['is_featured'] = $request->boolean('is_featured');
        $project = Project::create($validated);

        GoogleSheetSyncService::upsertRow('Projects', GoogleSheetSyncService::formatProjectRow($project));

        return back()->with('success', 'Project published successfully.');
    }

    public function updateProject(Request $request, Project $project): RedirectResponse
    {
        $this->ensureAdmin();
        $validated = $request->validate([
            'status' => ['required', 'in:available,upcoming,in_progress,completed'],
            'language' => ['nullable', 'string', 'max:120'],
            'task_rate' => ['nullable', 'numeric', 'min:1'],
            'end_date' => ['nullable', 'date'],
            'whatsapp_group_link' => ['nullable', 'string', 'max:500'],
        ]);
        $project->update(array_filter($validated, fn ($v) => $v !== null));
        GoogleSheetSyncService::upsertRow('Projects', GoogleSheetSyncService::formatProjectRow($project->fresh()));
        return back()->with('success', 'Project updated.');
    }

    public function deleteProject(Project $project): RedirectResponse
    {
        $this->ensureAdmin();
        $id = $project->id;
        $project->delete();
        GoogleSheetSyncService::deleteRow('Projects', $id);
        return back()->with('success', 'Project deleted.');
    }

    public function assignTask(Request $request): RedirectResponse
    {
        $this->ensureAdmin();
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'project_id' => ['required', 'exists:projects,id'],
            'title' => ['required', 'string', 'max:180'],
            'instructions' => ['nullable', 'string'],
            'payout_amount' => ['required', 'numeric', 'min:1'],
        ]);

        $assignment = TaskAssignment::create($validated + ['status' => 'assigned']);

        PlatformNotification::create([
            'user_id' => $assignment->user_id,
            'title' => 'New Task Assigned by Admin',
            'message' => $assignment->title . ' (₹' . number_format($assignment->payout_amount, 2) . ')',
            'type' => 'task',
        ]);

        return back()->with('success', 'Task assigned to trainer.');
    }

    public function reviewAssignment(Request $request, TaskAssignment $assignment): RedirectResponse
    {
        $this->ensureAdmin();
        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
            'qa_score' => ['required', 'integer', 'min:0', 'max:100'],
            'reviewer_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $assignment->update([
            'status' => $validated['status'],
            'qa_score' => $validated['qa_score'],
            'reviewer_notes' => $validated['reviewer_notes'] ?? null,
            'reviewed_at' => now(),
        ]);

        PlatformNotification::create([
            'user_id' => $assignment->user_id,
            'title' => 'Task ' . ucfirst($validated['status']),
            'message' => '"' . $assignment->title . '" was ' . $validated['status'] . ' (QA Score: ' . $validated['qa_score'] . '%).',
            'type' => 'task',
        ]);

        return back()->with('success', 'Task submission reviewed.');
    }

    public function updatePayout(Request $request, Payout $payout): RedirectResponse
    {
        $this->ensureAdmin();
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

        PlatformNotification::create([
            'user_id' => $payout->user_id,
            'title' => 'Payout ' . ucfirst($validated['status']),
            'message' => 'Your payout of ₹' . number_format($payout->amount, 2) . ' via ' . $payout->method . ' is now ' . $validated['status'] . '.',
            'type' => 'payout',
        ]);

        return back()->with('success', 'Payout status updated.');
    }

    public function toggleTrainerVerify(User $user): RedirectResponse
    {
        $this->ensureAdmin();
        $user->update(['is_verified' => !$user->is_verified]);
        GoogleSheetSyncService::upsertRow('Users', GoogleSheetSyncService::formatUserRow($user->fresh()));
        return back()->with('success', 'Trainer verification status updated.');
    }

    public function sendNotification(Request $request): RedirectResponse
    {
        $this->ensureAdmin();
        $validated = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'title' => ['required', 'string', 'max:140'],
            'message' => ['required', 'string', 'max:1000'],
            'type' => ['required', 'in:info,task,payout,certification,system'],
        ]);

        PlatformNotification::create($validated);
        return back()->with('success', 'Notification sent.');
    }

    public function queriesFeed(): JsonResponse
    {
        $this->ensureAdmin();
        $queries = Query::latest()->get()->map(fn ($q) => [
            'id' => $q->id,
            'ticket_id' => $q->ticket_id ?? ('RG-TKT-' . str_pad((string) $q->id, 5, '0', STR_PAD_LEFT)),
            'name' => $q->name,
            'persona_type' => $q->persona_type,
            'contact' => $q->contact,
            'company' => $q->company,
            'service_interest' => $q->service_interest,
            'project_name' => $q->project_name,
            'question' => $q->question,
            'admin_answer' => $q->admin_answer,
            'status' => $q->status,
            'created_at' => optional($q->created_at)->format('d M, H:i'),
            'resolved_at' => optional($q->resolved_at)->format('d M, H:i'),
        ]);

        return response()->json(['queries' => $queries]);
    }

    public function answerQuery(Request $request, Query $query): JsonResponse|RedirectResponse
    {
        $this->ensureAdmin();
        $validated = $request->validate([
            'admin_answer' => ['required', 'string'],
            'status' => ['required', 'in:pending,answered,resolved'],
        ]);

        $ticketId = $query->ticket_id ?: Query::generateTicketId();
        $query->update([
            'ticket_id' => $ticketId,
            'admin_answer' => $validated['admin_answer'],
            'status' => $validated['status'],
            'resolved_at' => now(),
        ]);

        $freshQuery = $query->fresh();
        GoogleSheetSyncService::upsertRow('Queries', GoogleSheetSyncService::formatQueryRow($freshQuery));

        $emailSent = false;
        $email = $freshQuery->extractEmail();
        if ($email) {
            $emailSent = MailerService::send(
                $email,
                'Ticket Solved [' . $ticketId . '] — Remote Ghar AI',
                new QueryTicketSolvedMail($freshQuery),
                'emails.query-ticket-solved',
                ['queryRecord' => $freshQuery],
                'ticket_solved'
            );
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'notice' => 'Reply sent for ' . $ticketId . ($emailSent ? ' & emailed to ' . $email : ''),
                'query' => [
                    'id' => $freshQuery->id,
                    'ticket_id' => $ticketId,
                    'admin_answer' => $freshQuery->admin_answer,
                    'status' => $freshQuery->status,
                    'resolved_at' => optional($freshQuery->resolved_at)->format('d M, H:i'),
                ],
            ]);
        }

        return back()->with(
            'success',
            'Ticket ' . $ticketId . ' solved! Solution saved' . ($emailSent ? ' and emailed to ' . $email . '.' : '.')
        );
    }

    public function deleteQuery(Request $request, Query $query): JsonResponse|RedirectResponse
    {
        $this->ensureAdmin();
        $id = $query->id;
        $query->delete();
        GoogleSheetSyncService::deleteRow('Queries', $id);
        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }
        return back()->with('success', 'Inquiry deleted.');
    }

    public function updateVendor(Request $request, VendorApplication $vendor): RedirectResponse
    {
        $this->ensureAdmin();
        $validated = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected'],
            'admin_note' => ['nullable', 'string'],
            'assigned_project_id' => ['nullable', 'exists:projects,id'],
            'vendor_password' => ['nullable', 'string', 'min:4'],
        ]);

        $vendor->update([
            'status' => $validated['status'],
            'admin_note' => $validated['admin_note'] ?? $vendor->admin_note,
            'assigned_project_id' => $validated['assigned_project_id'] ?? $vendor->assigned_project_id,
        ]);

        if ($validated['status'] === 'approved' && $vendor->email) {
            $email = strtolower(trim($vendor->email));
            $vendorUser = User::whereRaw('LOWER(email) = ?', [$email])->first();
            $pass = !empty($validated['vendor_password']) ? $validated['vendor_password'] : 'vendor123';
            if (!$vendorUser) {
                $vendorUser = User::create([
                    'name' => $vendor->name,
                    'email' => $email,
                    'password' => Hash::make($pass),
                    'role' => 'vendor',
                    'is_admin' => false,
                    'phone' => $vendor->whatsapp,
                    'skills' => $vendor->skills,
                    'upi_id' => $vendor->upi_id,
                    'is_verified' => true,
                ]);
            } else {
                $updates = ['role' => $vendorUser->is_admin ? 'admin' : 'vendor', 'is_verified' => true];
                if (!empty($validated['vendor_password'])) {
                    $updates['password'] = Hash::make($validated['vendor_password']);
                }
                $vendorUser->update($updates);
            }
            GoogleSheetSyncService::upsertRow('Users', GoogleSheetSyncService::formatUserRow($vendorUser->fresh()));
        }

        GoogleSheetSyncService::upsertRow('VendorApplications', GoogleSheetSyncService::formatVendorRow($vendor->fresh()));
        return back()->with('success', 'Vendor application updated.');
    }

    public function deleteVendor(VendorApplication $vendor): RedirectResponse
    {
        $this->ensureAdmin();
        $id = $vendor->id;
        $vendor->delete();
        GoogleSheetSyncService::deleteRow('VendorApplications', $id);
        return back()->with('success', 'Vendor application deleted.');
    }

    public function updateVendorWork(Request $request, VendorWorkEntry $workEntry): RedirectResponse
    {
        $this->ensureAdmin();
        $validated = $request->validate([
            'payment_status' => ['required', 'in:due,done,failed'],
            'utr_ref' => ['nullable', 'string', 'max:120'],
        ]);

        $status = $validated['payment_status'];
        $workEntry->update([
            'payment_status' => $status,
            'utr_ref' => $validated['utr_ref'] ?? $workEntry->utr_ref,
            'paid_at' => $status === 'done' ? ($workEntry->paid_at ?? now()) : null,
        ]);

        GoogleSheetSyncService::upsertRow('VendorWorkEntries', GoogleSheetSyncService::formatVendorWorkEntryRow($workEntry->fresh()));

        return back()->with('success', 'Vendor work entry updated to ' . strtoupper($status) . '.');
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $this->ensureAdmin();
        foreach ($request->except('_token') as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
            GoogleSheetSyncService::upsertRow('SiteSettings', [$key, (string) $value, now()->toDateTimeString()]);
        }
        return back()->with('success', 'Settings saved.');
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $this->ensureAdmin();
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'city' => ['nullable', 'string', 'max:80'],
            'bio' => ['nullable', 'string', 'max:600'],
        ]);

        $user->update($validated);
        GoogleSheetSyncService::upsertRow('Users', GoogleSheetSyncService::formatUserRow($user->fresh()));

        return back()->with('success', 'Admin profile updated.');
    }

    public function changePassword(Request $request): RedirectResponse
    {
        $this->ensureAdmin();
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

        return back()->with('success', 'Admin password changed successfully.');
    }

    public function updateMailSettings(Request $request): RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'mail_username' => ['required', 'email', 'max:180'],
            'mail_password' => ['nullable', 'string', 'max:255'],
            'mail_from_address' => ['nullable', 'email', 'max:180'],
            'mail_from_name' => ['nullable', 'string', 'max:120'],
        ]);

        $pairs = [
            'mail_username' => trim($validated['mail_username']),
            'mail_from_address' => trim(($validated['mail_from_address'] ?? '') ?: $validated['mail_username']),
            'mail_from_name' => trim(($validated['mail_from_name'] ?? '') ?: 'Remote Ghar AI'),
        ];

        if (!empty(trim((string) ($validated['mail_password'] ?? '')))) {
            $pairs['mail_password'] = trim($validated['mail_password']);
        }

        foreach ($pairs as $k => $v) {
            SiteSetting::updateOrCreate(['key' => $k], ['value' => $v]);
            GoogleSheetSyncService::upsertRow('SiteSettings', [$k, $v, now()->toDateTimeString()]);
        }

        return back()->with('success', 'Mail connection credentials updated and connected to MailerService!');
    }

    public function storeLead(Request $request): RedirectResponse
    {
        $this->ensureAdmin();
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
            'source' => $validated['source'] ?: 'Admin',
            'created_by' => Auth::user()->name,
        ]);

        GoogleSheetSyncService::upsertRow('Leads', GoogleSheetSyncService::formatLeadRow($lead));

        return back()->with('success', 'Lead added! Calling team can access it directly on /lead.');
    }

    public function updateHrCredentials(Request $request): RedirectResponse
    {
        $this->ensureAdmin();
        $validated = $request->validate([
            'hr_user_id' => ['required', 'exists:users,id'],
            'email' => ['required', 'email', 'max:150'],
            'new_password' => ['nullable', 'string', 'min:4'],
        ]);

        $hr = User::findOrFail($validated['hr_user_id']);
        $updates = ['email' => strtolower(trim($validated['email'])), 'role' => 'hr'];
        if (!empty($validated['new_password'])) {
            $updates['password'] = Hash::make($validated['new_password']);
        }
        $hr->update($updates);
        GoogleSheetSyncService::upsertRow('Users', GoogleSheetSyncService::formatUserRow($hr->fresh()));

        return back()->with('success', 'HR Department credentials updated by Admin!');
    }

    public function sendBulkMail(Request $request): RedirectResponse
    {
        $this->ensureAdmin();
        $validated = $request->validate([
            'selected_emails' => ['nullable', 'array'],
            'selected_emails.*' => ['string'],
            'pasted_emails' => ['nullable', 'string', 'max:50000'],
            'emails_file' => ['nullable', 'file', 'mimes:csv,txt,xlsx', 'max:5120'],
            'subject' => ['required', 'string', 'max:200'],
            'position_title' => ['nullable', 'string', 'max:180'],
            'message_body' => ['required', 'string', 'max:5000'],
        ]);

        $excludedEmails = User::where(function ($q) {
            $q->where('is_admin', true)->orWhereIn('role', ['admin', 'hr', 'vendor']);
        })->pluck('email')->map(fn ($e) => strtolower(trim((string) $e)))->all();

        $recipients = array_values(array_filter(
            BulkImportService::collectUniqueEmails(
                $validated['selected_emails'] ?? [],
                $validated['pasted_emails'] ?? null,
                $request->file('emails_file')
            ),
            fn ($em) => !in_array(strtolower($em), $excludedEmails, true)
        ));

        if (empty($recipients)) {
            return back()->with('error', 'Please select users, paste emails, or upload a CSV/Excel file.');
        }

        $sentCount = 0;
        $position = ($validated['position_title'] ?? '') ?: 'Remote Ghar AI Update';
        $senderName = Auth::user()->name ?: 'Remote Ghar AI Admin';

        foreach ($recipients as $email) {
            $user = User::whereRaw('LOWER(email) = ?', [$email])->first();
            $candName = $user ? $user->name : explode('@', $email)[0];
            $ok = MailerService::send(
                $email,
                $validated['subject'],
                new HiringMessageMail($candName, $validated['subject'], $position, $validated['message_body'], $senderName),
                'emails.hiring-message',
                [
                    'candidateName' => $candName,
                    'mailSubject' => $validated['subject'],
                    'positionTitle' => $position,
                    'messageBody' => $validated['message_body'],
                    'hrName' => $senderName,
                ],
                'bulk_mail'
            );
            if ($ok) {
                $sentCount++;
            }
        }

        $total = count($recipients);
        return back()->with(
            $sentCount > 0 ? 'success' : 'error',
            "Bulk mail sent to {$sentCount} of {$total} recipients!"
        );
    }

    public function updateLead(Request $request, Lead $lead): RedirectResponse
    {
        $this->ensureAdmin();
        $validated = $request->validate([
            'status' => ['required', 'in:new,called,interested,follow_up,converted,not_interested'],
            'assigned_to' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $lead->update($validated);
        GoogleSheetSyncService::upsertRow('Leads', GoogleSheetSyncService::formatLeadRow($lead->fresh()));

        return back()->with('success', 'Lead updated.');
    }

    public function deleteLead(Lead $lead): RedirectResponse
    {
        $this->ensureAdmin();
        $id = $lead->id;
        $lead->delete();
        GoogleSheetSyncService::deleteRow('Leads', $id);

        return back()->with('success', 'Lead deleted.');
    }

    public function storeTeamMember(Request $request): RedirectResponse
    {
        $this->ensureAdmin();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'role' => ['required', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'type' => ['nullable', 'in:our_team,trusted_team'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'image' => ['nullable', 'string', 'max:255'],
        ]);

        $imageName = $validated['image'] ?? null;
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = 'team_' . time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '', $file->getClientOriginalName());
            $dir = public_path('img/team');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file->move($dir, $filename);
            $imageName = $filename;
        }

        $member = TeamMember::create([
            'name' => $validated['name'],
            'role' => $validated['role'],
            'bio' => $validated['bio'] ?? null,
            'image' => $imageName,
            'type' => $validated['type'] ?? 'our_team',
            'is_active' => true,
        ]);

        GoogleSheetSyncService::upsertRow('TeamMembers', GoogleSheetSyncService::formatTeamMemberRow($member));

        return back()->with('success', 'Team member added to Your Team.');
    }

    public function deleteTeamMember(TeamMember $teamMember): RedirectResponse
    {
        $this->ensureAdmin();
        $id = $teamMember->id;
        $teamMember->delete();
        GoogleSheetSyncService::deleteRow('TeamMembers', $id);
        return back()->with('success', 'Team member removed.');
    }

    public function syncSheets(): RedirectResponse
    {
        $this->ensureAdmin();
        $result = GoogleSheetSyncService::syncFullDatabase();
        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function restoreSheets(): RedirectResponse
    {
        $this->ensureAdmin();
        $result = GoogleSheetSyncService::restoreFromGoogleSheet();
        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function approveCertification(Certification $certification): RedirectResponse
    {
        $this->ensureAdmin();

        $mailSource = $certification->applicant_email ?? ($certification->user->email ?? (SiteSetting::getValue('mail_username') ?: 'MAIL'));
        $mailShort = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', explode('@', $mailSource)[0]), 0, 4) ?: 'MAIL');
        $code = $certification->certificate_code ?: ('REMOTEGHARAI-' . $mailShort . '-' . date('ym') . '-' . strtoupper(Str::random(4)));
        $certification->update([
            'status' => 'passed',
            'score' => 100,
            'certificate_code' => $code,
            'issued_at' => now(),
        ]);

        $cert = $certification->fresh('user');
        GoogleSheetSyncService::upsertRow('Certifications', GoogleSheetSyncService::formatCertificationRow($cert));
        $email = $cert->applicant_email ?? ($cert->user->email ?? null);
        if ($email) {
            $recipientName = $cert->applicant_name ?? ($cert->user->name ?? 'Candidate');
            $pdfBinary = Pdf::loadView('emails.certificate-attachment', [
                'certification' => $cert,
                'recipientName' => $recipientName,
            ])->setPaper('a4', 'landscape')->output();

            MailerService::send(
                $email,
                'Congratulations! Your Remote Ghar AI Certificate is Approved',
                new CertificateApprovedMail($cert),
                'emails.certificate-approved',
                ['certification' => $cert, 'recipientName' => $recipientName],
                'certificate',
                'RemoteGharAI-Certificate-' . $code . '.pdf',
                $pdfBinary,
                'application/pdf'
            );
        }

        return back()->with('success', 'Certificate approved (' . $code . ') and email sent with attached certificate!');
    }

    public function rejectCertification(Certification $certification): RedirectResponse
    {
        $this->ensureAdmin();
        $certification->update(['status' => 'failed']);
        GoogleSheetSyncService::upsertRow('Certifications', GoogleSheetSyncService::formatCertificationRow($certification->fresh()));
        return back()->with('success', 'Certificate application rejected.');
    }

    public function exportSubscribers()
    {
        $this->ensureAdmin();
        $subscribers = Subscriber::latest()->get();
        $csv = "ID,Email,Mobile,Subscribed At\n";
        foreach ($subscribers as $s) {
            $csv .= "{$s->id},\"{$s->email}\",\"{$s->mobile}\",\"{$s->created_at}\"\n";
        }
        return Response::make($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="subscribers.csv"',
        ]);
    }

    public function exportData(Request $request)
    {
        $this->ensureAdmin();
        $dataset = (string) $request->query('dataset', 'users');

        $catalog = [
            'users' => fn () => [
                'headers' => ['ID', 'Name', 'Email', 'Role', 'Phone', 'City', 'Languages', 'Skills', 'Tier', 'UPI ID', 'Verified', 'Created At'],
                'rows' => User::orderBy('id')->get()->map(fn ($u) => [
                    $u->id, $u->name, $u->email, $u->is_admin ? 'admin' : $u->role,
                    $u->phone ?? '', $u->city ?? '', $u->languages ?? '', $u->skills ?? '',
                    $u->tier ?? '', $u->upi_id ?? '', $u->is_verified ? 'Yes' : 'No',
                    optional($u->created_at)->toDateTimeString() ?? '',
                ])->all(),
            ],
            'projects' => fn () => [
                'headers' => ['ID', 'Title', 'Category', 'Language', 'Service Type', 'Task Rate', 'Status', 'Start Date', 'End Date', 'Deadline', 'Openings'],
                'rows' => Project::orderBy('id')->get()->map(fn ($p) => [
                    $p->id, $p->title, $p->category ?? '', $p->language ?? '', $p->service_type ?? '',
                    (float) ($p->task_rate ?? 0), $p->status,
                    optional($p->start_date)->format('Y-m-d') ?? '',
                    optional($p->end_date)->format('Y-m-d') ?? '',
                    optional($p->deadline)->format('Y-m-d') ?? '',
                    $p->positions_info ?? '',
                ])->all(),
            ],
            'vendors' => fn () => [
                'headers' => ['ID', 'Name', 'Email', 'WhatsApp', 'Experience', 'Team Size', 'Skills', 'UPI ID', 'Status', 'Admin Note', 'Created At'],
                'rows' => VendorApplication::orderBy('id')->get()->map(fn ($v) => [
                    $v->id, $v->name, $v->email, $v->whatsapp ?? '', $v->experience ?? '',
                    $v->team_size ?? '', $v->skills ?? '', $v->upi_id ?? '', $v->status,
                    $v->admin_note ?? '', optional($v->created_at)->toDateTimeString() ?? '',
                ])->all(),
            ],
            'queries' => fn () => [
                'headers' => ['ID', 'Ticket ID', 'Name', 'Persona', 'Contact', 'Company', 'Service Interest', 'Question', 'Admin Answer', 'Status', 'Created At', 'Resolved At'],
                'rows' => Query::orderBy('id')->get()->map(fn ($q) => [
                    $q->id, $q->ticket_id ?? '', $q->name, $q->persona_type ?? '', $q->contact ?? '',
                    $q->company ?? '', $q->service_interest ?? '', $q->question, $q->admin_answer ?? '',
                    $q->status, optional($q->created_at)->toDateTimeString() ?? '', optional($q->resolved_at)->toDateTimeString() ?? '',
                ])->all(),
            ],
            'certifications' => fn () => [
                'headers' => ['ID', 'Applicant Name', 'Applicant Email', 'Language', 'Project Name', 'Score', 'Status', 'Certificate Code', 'Issued At', 'Created At'],
                'rows' => Certification::orderBy('id')->get()->map(fn ($c) => [
                    $c->id, $c->applicant_name ?? '', $c->applicant_email ?? '', $c->language ?? '',
                    $c->project_name ?? '', $c->score ?? '', $c->status, $c->certificate_code ?? '',
                    optional($c->issued_at)->toDateTimeString() ?? '', optional($c->created_at)->toDateTimeString() ?? '',
                ])->all(),
            ],
            'leads' => fn () => [
                'headers' => ['ID', 'Name', 'Phone', 'Email', 'City', 'Source', 'Assigned To', 'Status', 'Call Count', 'Notes', 'Created At'],
                'rows' => Lead::orderBy('id')->get()->map(fn ($l) => [
                    $l->id, $l->name, $l->phone, $l->email ?? '', $l->city ?? '', $l->source ?? '',
                    $l->assigned_to ?? '', $l->status, (int) ($l->call_count ?? 0), $l->notes ?? '',
                    optional($l->created_at)->toDateTimeString() ?? '',
                ])->all(),
            ],
            'payment_details' => fn () => [
                'headers' => ['ID', 'Name', 'Email', 'WhatsApp', 'UPI ID', 'Bank Account', 'IFSC Code', 'Project Name', 'Total Amount', 'Paid Amount', 'Status', 'Admin Note', 'Created At'],
                'rows' => PaymentDetail::orderBy('id')->get()->map(fn ($p) => [
                    $p->id, $p->name, $p->email, $p->whatsapp ?? '', $p->upi_id ?? '',
                    $p->bank_account ?? '', $p->ifsc_code ?? '', $p->project_name ?? '',
                    (float) ($p->total_amount ?? 0), (float) ($p->paid_amount ?? 0),
                    $p->status ?? 'pending', $p->admin_note ?? '', optional($p->created_at)->toDateTimeString() ?? '',
                ])->all(),
            ],
            'payouts' => fn () => [
                'headers' => ['ID', 'User ID', 'User Name', 'User Email', 'Amount', 'Method', 'Reference No', 'Status', 'Notes', 'Paid At', 'Created At'],
                'rows' => Payout::with('user')->orderBy('id')->get()->map(fn ($p) => [
                    $p->id, $p->user_id, $p->user->name ?? '', $p->user->email ?? '',
                    (float) $p->amount, $p->method ?? '', $p->reference_no ?? '', $p->status,
                    $p->notes ?? '', optional($p->paid_at)->toDateTimeString() ?? '', optional($p->created_at)->toDateTimeString() ?? '',
                ])->all(),
            ],
            'assignments' => fn () => [
                'headers' => ['ID', 'User Name', 'Project Title', 'Task Title', 'Status', 'QA Score', 'Payout Amount', 'Submitted At', 'Reviewed At'],
                'rows' => TaskAssignment::with(['user', 'project'])->orderBy('id')->get()->map(fn ($a) => [
                    $a->id, $a->user->name ?? '', $a->project->title ?? '', $a->title,
                    $a->status, $a->qa_score ?? '', (float) ($a->payout_amount ?? 0),
                    optional($a->submitted_at)->toDateTimeString() ?? '', optional($a->reviewed_at)->toDateTimeString() ?? '',
                ])->all(),
            ],
            'subscribers' => fn () => [
                'headers' => ['ID', 'Email', 'Mobile', 'Subscribed At'],
                'rows' => Subscriber::orderBy('id')->get()->map(fn ($s) => [
                    $s->id, $s->email ?? '', $s->mobile ?? '', optional($s->created_at)->toDateTimeString() ?? '',
                ])->all(),
            ],
            'mail_logs' => fn () => [
                'headers' => ['ID', 'To Email', 'Subject', 'Type', 'Driver', 'Status', 'Error', 'Created At'],
                'rows' => MailLog::orderBy('id')->get()->map(fn ($m) => [
                    $m->id, $m->to_email, $m->subject, $m->type ?? '', $m->driver ?? '',
                    $m->status, $m->error_message ?? '', optional($m->created_at)->toDateTimeString() ?? '',
                ])->all(),
            ],
            'team_members' => fn () => [
                'headers' => ['ID', 'Name', 'Role', 'Type', 'Sort Order', 'Active', 'Bio'],
                'rows' => TeamMember::orderBy('id')->get()->map(fn ($t) => [
                    $t->id, $t->name, $t->role, $t->type ?? '', (int) ($t->sort_order ?? 0),
                    $t->is_active ? 'Yes' : 'No', $t->bio ?? '',
                ])->all(),
            ],
        ];

        $sheets = [];
        if ($dataset === 'all') {
            foreach ($catalog as $key => $builder) {
                $sheets[ucwords(str_replace('_', ' ', $key))] = $builder();
            }
            $filename = 'RemoteGharAI-All-Data-' . date('Y-m-d') . '.xlsx';
        } elseif (isset($catalog[$dataset])) {
            $sheets[ucwords(str_replace('_', ' ', $dataset))] = $catalog[$dataset]();
            $filename = 'RemoteGharAI-' . $dataset . '-' . date('Y-m-d') . '.xlsx';
        } else {
            abort(404, 'Unknown dataset.');
        }

        $xlsxBinary = ExcelExportService::buildXlsx($sheets);

        return Response::make($xlsxBinary, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Length' => (string) strlen($xlsxBinary),
        ]);
    }

    public function transcriptionsFeed(): JsonResponse
    {
        $this->ensureAdmin();

        // Auto-kickoff any pending job that hasn't been picked up by a queue worker yet
        if (!app()->runningUnitTests()) {
            $stalePending = TranscriptionJob::where('status', 'pending')
                ->where('updated_at', '<=', now()->subSeconds(5))
                ->orderBy('id')
                ->take(2)
                ->get();
            foreach ($stalePending as $pendingJob) {
                $this->spawnArtisanTranscription($pendingJob->id);
            }
        }

        $jobs = TranscriptionJob::latest()->take(50)->get()->map(fn (TranscriptionJob $j) => $this->formatTranscriptionJobForUi($j));
        $clientMails = TranscriptionClientMail::latest()->take(30)->get()->map(fn (TranscriptionClientMail $m) => $this->formatClientMailForUi($m));

        return response()->json([
            'ok' => true,
            'jobs' => $jobs,
            'client_mails' => $clientMails,
            'providers' => AudioTranscriptionService::getProviderStatus(),
            'server_time_ist' => now('Asia/Kolkata')->format('d M Y, h:i:s A') . ' IST',
        ]);
    }

    public function uploadTranscription(Request $request): JsonResponse|RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'language_code' => ['required', 'in:en-IN,hi-IN,gu-IN'],
            'audio_id' => ['nullable', 'string', 'max:60'],
            'audio_file' => ['required', 'file', 'max:512000'],
        ]);

        $langCode = $validated['language_code'];
        $langMeta = TranscriptionJob::SUPPORTED_LANGUAGES[$langCode];
        $audioId = trim((string) ($validated['audio_id'] ?? ''));
        if ($audioId === '') {
            $audioId = TranscriptionJob::generateAudioId($langCode);
        }

        $file = $request->file('audio_file');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'mp3');
        $storedName = $audioId . '-' . Str::random(8) . '.' . $ext;
        $storedPath = $file->storeAs('transcriptions', $storedName, 'local');

        $job = TranscriptionJob::create([
            'audio_id' => $audioId,
            'original_filename' => $file->getClientOriginalName(),
            'file_path' => $storedPath,
            'mime_type' => $file->getMimeType() ?: $file->getClientMimeType(),
            'file_size' => (int) $file->getSize(),
            'language' => $langMeta['language'],
            'language_code' => $langMeta['language_code'],
            'status' => 'pending',
            'audio_share_token' => Str::random(32),
            'user_id' => Auth::id(),
        ]);

        ProcessAudioTranscriptionJob::dispatch($job->id);
        if (!app()->runningUnitTests()) {
            $this->spawnArtisanTranscription($job->id);
        }

        if (!app()->runningUnitTests()) {
            try {
                GoogleSheetSyncService::syncFullDatabase();
            } catch (\Throwable $e) {
                Log::debug('Google Sheet sync on upload skipped: ' . $e->getMessage());
            }
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'notice' => "Audio {$job->audio_id} uploaded and started in background.",
                'job' => $this->formatTranscriptionJobForUi($job),
            ]);
        }

        return back()->with('success', "Audio {$job->audio_id} uploaded and started in background.");
    }

    public function reuploadTranscriptionAudio(Request $request, TranscriptionJob $transcriptionJob): JsonResponse|RedirectResponse
    {
        $this->ensureAdmin();

        $request->validate([
            'audio_file' => ['required', 'file', 'max:512000'],
        ]);

        $file = $request->file('audio_file');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'mp3');
        $storedName = $transcriptionJob->audio_id . '-' . Str::random(8) . '.' . $ext;
        $storedPath = $file->storeAs('transcriptions', $storedName, 'local');

        $transcriptionJob->update([
            'original_filename' => $file->getClientOriginalName(),
            'file_path' => $storedPath,
            'mime_type' => $file->getMimeType() ?: $file->getClientMimeType(),
            'file_size' => (int) $file->getSize(),
            'status' => 'pending',
            'error_message' => null,
            'audio_share_token' => $transcriptionJob->audio_share_token ?: Str::random(32),
        ]);

        ProcessAudioTranscriptionJob::dispatch($transcriptionJob->id);
        if (!app()->runningUnitTests()) {
            $this->spawnArtisanTranscription($transcriptionJob->id);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'notice' => "Audio re-uploaded for {$transcriptionJob->audio_id} and queued for transcription.",
                'job' => $this->formatTranscriptionJobForUi($transcriptionJob->fresh()),
            ]);
        }

        return back()->with('success', "Audio re-uploaded for {$transcriptionJob->audio_id} and queued for transcription.");
    }

    public function processPendingTranscriptions(): JsonResponse|RedirectResponse
    {
        $this->ensureAdmin();

        $pending = TranscriptionJob::where('status', 'pending')->orderBy('id')->take(5)->get();
        $processedCount = 0;
        $service = app(AudioTranscriptionService::class);
        foreach ($pending as $job) {
            $service->processJob($job);
            $processedCount++;
        }

        if (request()->expectsJson()) {
            return response()->json([
                'ok' => true,
                'notice' => $processedCount > 0 ? "Processed {$processedCount} pending job(s)." : 'No pending jobs to process.',
            ]);
        }

        return back()->with('success', $processedCount > 0 ? "Processed {$processedCount} pending job(s)." : 'No pending jobs.');
    }

    public function sendTranscriptionClientMail(Request $request): JsonResponse|RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'client_email' => ['required', 'email', 'max:180'],
            'client_name' => ['nullable', 'string', 'max:120'],
            'subject' => ['nullable', 'string', 'max:200'],
            'message' => ['nullable', 'string', 'max:3000'],
            'job_ids' => ['required', 'array', 'min:1'],
            'job_ids.*' => ['integer', 'exists:transcription_jobs,id'],
        ]);

        $jobs = TranscriptionJob::whereIn('id', $validated['job_ids'])
            ->where('status', 'completed')
            ->orderBy('id')
            ->get();

        if ($jobs->isEmpty()) {
            $msg = 'Please select at least one COMPLETED transcription job to send.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->with('error', $msg);
        }

        $items = [];
        $attachments = [];
        $audioIds = [];
        $audioLinks = [];
        $jsonFilenames = [];

        foreach ($jobs as $job) {
            $audioUrl = $job->getAudioPublicUrl();
            $jsonFilename = $job->audio_id . '_annote.json';
            $jsonContent = json_encode($job->getFormattedOutput(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

            $items[] = [
                'audio_id' => $job->audio_id,
                'original_filename' => $job->original_filename,
                'language' => $job->language,
                'language_code' => $job->language_code,
                'duration' => $job->duration,
                'segment_count' => is_array($job->segments_json) ? count($job->segments_json) : 0,
                'audio_url' => $audioUrl,
                'json_filename' => $jsonFilename,
            ];

            $attachments[] = [
                'name' => $jsonFilename,
                'content' => (string) $jsonContent,
                'mime' => 'application/json',
            ];

            $audioIds[] = $job->audio_id;
            if ($audioUrl) {
                $audioLinks[] = ['audio_id' => $job->audio_id, 'url' => $audioUrl];
            }
            $jsonFilenames[] = $jsonFilename;
        }

        $subject = trim((string) ($validated['subject'] ?? ''));
        if ($subject === '') {
            $subject = 'Remote Ghar AI — Transcription & JSON Delivery (' . implode(', ', $audioIds) . ')';
        }
        $sentAtIst = now('Asia/Kolkata')->format('d M Y, h:i:s A');

        $mailable = new TranscriptionClientDeliveryMail(
            $subject,
            $validated['client_name'] ?? null,
            $validated['message'] ?? null,
            $items,
            $sentAtIst,
            $attachments
        );

        $firstAttachment = $attachments[0] ?? null;
        $mailResult = MailerService::sendWithMeta(
            $validated['client_email'],
            $subject,
            $mailable,
            'emails.transcription-client-delivery',
            [
                'subjectLine' => $subject,
                'clientName' => $validated['client_name'] ?? null,
                'customMessage' => $validated['message'] ?? null,
                'items' => $items,
                'sentAtIst' => $sentAtIst,
            ],
            'transcription_client_delivery',
            $firstAttachment['name'] ?? null,
            $firstAttachment['content'] ?? null,
            'application/json',
            $attachments
        );

        $history = TranscriptionClientMail::create([
            'client_email' => $validated['client_email'],
            'client_name' => $validated['client_name'] ?? null,
            'subject' => $subject,
            'message' => $validated['message'] ?? null,
            'job_ids_json' => $jobs->pluck('id')->values()->all(),
            'audio_ids_text' => implode(', ', $audioIds),
            'audio_links_json' => $audioLinks,
            'json_filenames' => implode(', ', $jsonFilenames),
            'status' => $mailResult['ok'] ? 'passed' : 'failed',
            'driver' => $mailResult['driver'],
            'error_message' => $mailResult['error'],
            'sent_by_user_id' => Auth::id(),
            'sent_at' => now(),
        ]);

        if (!app()->runningUnitTests()) {
            try {
                GoogleSheetSyncService::upsertRow('TranscriptionClientMails', GoogleSheetSyncService::formatTranscriptionClientMailRow($history));
            } catch (\Throwable $e) {
                Log::debug('Client mail sheet sync skipped: ' . $e->getMessage());
            }
        }

        $notice = $mailResult['ok']
            ? "Sent " . count($jobs) . " transcription JSON & audio link(s) to {$validated['client_email']} via {$mailResult['driver']}."
            : "Mail delivery failed to {$validated['client_email']}: " . ($mailResult['error'] ?? 'Unknown error');

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => $mailResult['ok'],
                'notice' => $notice,
                'history' => $this->formatClientMailForUi($history),
            ], $mailResult['ok'] ? 200 : 422);
        }

        return back()->with($mailResult['ok'] ? 'success' : 'error', $notice);
    }

    public function servePublicTranscriptionAudio(TranscriptionJob $transcriptionJob, string $token)
    {
        if (!$transcriptionJob->audio_share_token || !hash_equals($transcriptionJob->audio_share_token, $token)) {
            abort(403, 'Invalid or expired audio link.');
        }

        $path = $transcriptionJob->resolveAudioDiskPath();
        if (!$path || !is_file($path)) {
            abort(404, 'Audio file no longer exists on server disk.');
        }

        return response()->file($path, [
            'Content-Type' => $transcriptionJob->mime_type ?: 'audio/mpeg',
            'Content-Disposition' => 'inline; filename="' . addslashes($transcriptionJob->original_filename ?: ($transcriptionJob->audio_id . '.mp3')) . '"',
        ]);
    }

    public function updateTranscriptionSettings(Request $request): RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'transcription_gemini_api_key' => ['nullable', 'string', 'max:255'],
            'transcription_gemini_model' => ['nullable', 'string', 'max:80'],
            'transcription_groq_api_key' => ['nullable', 'string', 'max:255'],
            'transcription_hf_api_key' => ['nullable', 'string', 'max:255'],
            'transcription_openai_api_key' => ['nullable', 'string', 'max:255'],
        ]);

        foreach ($validated as $key => $val) {
            if ($val !== null && trim($val) !== '') {
                SiteSetting::setValue($key, trim($val));
            }
        }

        return back()->with('success', 'Transcription [Annote] API settings updated.');
    }

    public function retryTranscription(TranscriptionJob $transcriptionJob): JsonResponse|RedirectResponse
    {
        $this->ensureAdmin();

        $transcriptionJob->update([
            'status' => 'pending',
            'error_message' => null,
        ]);

        ProcessAudioTranscriptionJob::dispatch($transcriptionJob->id);
        if (!app()->runningUnitTests()) {
            $this->spawnArtisanTranscription($transcriptionJob->id);
        }

        if (!app()->runningUnitTests()) {
            try {
                GoogleSheetSyncService::syncFullDatabase();
            } catch (\Throwable $e) {
            }
        }

        if (request()->expectsJson()) {
            return response()->json([
                'ok' => true,
                'notice' => "Re-queued {$transcriptionJob->audio_id} for background transcription.",
                'job' => $this->formatTranscriptionJobForUi($transcriptionJob->fresh()),
            ]);
        }

        return back()->with('success', "Re-queued {$transcriptionJob->audio_id} for background transcription.");
    }

    public function downloadTranscriptionJson(TranscriptionJob $transcriptionJob)
    {
        $this->ensureAdmin();

        $payload = json_encode(
            $transcriptionJob->getFormattedOutput(),
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );

        $safeId = preg_replace('/[^A-Za-z0-9_\-]/', '_', $transcriptionJob->audio_id) ?: 'transcription';

        return Response::make($payload, 200, [
            'Content-Type' => 'application/json; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $safeId . '.json"',
        ]);
    }

    public function allotTranscription(Request $request, TranscriptionJob $transcriptionJob): JsonResponse|RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'hourly_rate' => ['required', 'numeric', 'min:1', 'max:100000'],
            'assigned_user_id' => ['nullable', 'exists:users,id'],
            'segment_id' => ['nullable', 'integer', 'min:1'],
        ]);

        $segments = is_array($transcriptionJob->segments_json) ? $transcriptionJob->segments_json : [];
        if (empty($segments)) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'No segments available to allot.'], 422);
            }
            return back()->withErrors(['transcription' => 'No segments available to allot.']);
        }

        $targetSegmentId = $validated['segment_id'] ?? null;
        if ($targetSegmentId !== null) {
            $segments = array_values(array_filter($segments, fn ($s) => (int) ($s['segment_id'] ?? 0) === (int) $targetSegmentId));
        }

        $hourlyRate = (float) $validated['hourly_rate'];
        $assignedUserId = !empty($validated['assigned_user_id']) ? (int) $validated['assigned_user_id'] : null;
        $batchToken = Str::random(24);
        $createdTasks = [];

        // Transfer/link to a Live Project so anyone who applies/claims receives remaining open tasks
        if ($assignedUserId === null || $request->boolean('publish_live_project', true)) {
            $project = $transcriptionJob->project_id ? Project::find($transcriptionJob->project_id) : null;
            if (!$project) {
                $project = Project::create([
                    'title' => "Audio Transcription [Annote] — {$transcriptionJob->audio_id} ({$transcriptionJob->language})",
                    'category' => 'Audio & Speech',
                    'language' => $transcriptionJob->language,
                    'service_type' => 'Audio Transcription & Annotation',
                    'task_rate' => $hourlyRate,
                    'status' => 'available',
                    'start_date' => now()->toDateString(),
                    'end_date' => now()->addDays(30)->toDateString(),
                    'deadline' => now()->addDays(30)->toDateString(),
                    'openings' => max(1, count($segments)),
                    'description' => "Listen to {$transcriptionJob->language} ({$transcriptionJob->language_code}) audio segments for {$transcriptionJob->audio_id} and fix transcription/tags. Rate: ₹{$hourlyRate}/hr.",
                ]);
                $transcriptionJob->update(['project_id' => $project->id]);
            } else {
                $project->update([
                    'status' => 'available',
                    'task_rate' => $hourlyRate,
                ]);
            }
        }

        foreach ($segments as $seg) {
            $segId = (int) ($seg['segment_id'] ?? 1);
            $start = (float) ($seg['start'] ?? 0);
            $end = (float) ($seg['end'] ?? $start);
            $dur = max(0.01, round($end - $start, 2));
            $earned = TranscriptionTask::calculateSegmentAmount($dur, $hourlyRate);

            $task = TranscriptionTask::updateOrCreate(
                [
                    'transcription_job_id' => $transcriptionJob->id,
                    'segment_id' => $segId,
                ],
                [
                    'start' => $start,
                    'end' => $end,
                    'duration_seconds' => $dur,
                    'speaker_id' => (string) ($seg['speaker_id'] ?? 'speaker_1'),
                    'original_text' => (string) ($seg['text'] ?? ''),
                    'tags_json' => is_array($seg['tags'] ?? null) ? $seg['tags'] : ['speech'],
                    'hourly_rate' => $hourlyRate,
                    'earned_amount' => $earned,
                    'assigned_user_id' => $assignedUserId,
                    'share_token' => $batchToken,
                    'status' => $assignedUserId ? 'assigned' : 'open',
                ]
            );
            $createdTasks[] = $task;
        }

        if (!app()->runningUnitTests()) {
            try {
                GoogleSheetSyncService::syncFullDatabase();
            } catch (\Throwable $e) {
                Log::debug('Google Sheet sync after allot skipped: ' . $e->getMessage());
            }
        }

        $shareUrl = route('transcription-tasks.share', $batchToken);
        $msg = count($createdTasks) . " segment task(s) allotted at ₹{$hourlyRate}/hr. Share link: {$shareUrl}";

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'notice' => $msg,
                'share_url' => $shareUrl,
                'tasks_count' => count($createdTasks),
            ]);
        }

        return back()->with('success', $msg);
    }

    public function reviewTranscriptionTask(Request $request, TranscriptionTask $transcriptionTask): RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'admin_notes' => ['nullable', 'string', 'max:500'],
        ]);

        if ($validated['action'] === 'approve') {
            $transcriptionTask->update([
                'status' => 'approved',
                'admin_notes' => $validated['admin_notes'] ?? null,
                'reviewed_at' => now(),
            ]);

            // Update parent TranscriptionJob's segment text with the approved fix
            $job = $transcriptionTask->job;
            if ($job && $transcriptionTask->corrected_text) {
                $segments = is_array($job->segments_json) ? $job->segments_json : [];
                foreach ($segments as &$seg) {
                    if ((int) ($seg['segment_id'] ?? 0) === (int) $transcriptionTask->segment_id) {
                        $seg['text'] = $transcriptionTask->corrected_text;
                        if (is_array($transcriptionTask->corrected_tags_json) && !empty($transcriptionTask->corrected_tags_json)) {
                            $seg['tags'] = $transcriptionTask->corrected_tags_json;
                        }
                        break;
                    }
                }
                unset($seg);

                $resultJson = [[
                    'language' => $job->language,
                    'language_code' => $job->language_code,
                    'audio_id' => $job->audio_id,
                    'duration' => round((float) ($job->duration ?? 0), 2),
                    'segments' => $segments,
                ]];

                $job->update([
                    'segments_json' => $segments,
                    'result_json' => $resultJson,
                ]);
            }
        } else {
            $transcriptionTask->update([
                'status' => 'rejected',
                'admin_notes' => $validated['admin_notes'] ?? 'Please re-check the audio segment and fix again.',
                'reviewed_at' => now(),
            ]);
        }

        if (!app()->runningUnitTests()) {
            try {
                GoogleSheetSyncService::syncFullDatabase();
            } catch (\Throwable $e) {
            }
        }

        return back()->with('success', 'Transcription segment task ' . $validated['action'] . 'd.');
    }

    public function deleteTranscription(TranscriptionJob $transcriptionJob): JsonResponse|RedirectResponse
    {
        $this->ensureAdmin();

        if ($transcriptionJob->file_path && Storage::disk('local')->exists($transcriptionJob->file_path)) {
            Storage::disk('local')->delete($transcriptionJob->file_path);
        }

        $audioId = $transcriptionJob->audio_id;
        $transcriptionJob->delete();

        if (request()->expectsJson()) {
            return response()->json([
                'ok' => true,
                'notice' => "Deleted transcription job {$audioId}.",
            ]);
        }

        return back()->with('success', "Deleted transcription job {$audioId}.");
    }

    private function spawnArtisanTranscription(int $jobId): void
    {
        if (config('queue.default') === 'sync') {
            return;
        }
        $lockKey = 'spawn_transcription_' . $jobId;
        if (!\Illuminate\Support\Facades\Cache::add($lockKey, true, 60)) {
            return;
        }

        try {
            $phpBin = PHP_BINARY ?: 'php';
            $artisan = base_path('artisan');
            if (DIRECTORY_SEPARATOR === '\\') {
                $cmd = sprintf('start /B "" %s %s transcription:process %d > NUL 2>&1', escapeshellarg($phpBin), escapeshellarg($artisan), $jobId);
                @pclose(@popen($cmd, 'r'));
            } else {
                $cmd = sprintf('%s %s transcription:process %d > /dev/null 2>&1 &', escapeshellarg($phpBin), escapeshellarg($artisan), $jobId);
                @exec($cmd);
            }
        } catch (\Throwable $e) {
            Log::debug('Background transcription spawn skipped: ' . $e->getMessage());
        }
    }

    private function formatClientMailForUi(TranscriptionClientMail $m): array
    {
        return [
            'id' => $m->id,
            'client_email' => $m->client_email,
            'client_name' => $m->client_name,
            'subject' => $m->subject,
            'message' => $m->message,
            'audio_ids_text' => $m->audio_ids_text,
            'audio_links_json' => $m->audio_links_json ?? [],
            'json_filenames' => $m->json_filenames,
            'status' => $m->status,
            'driver' => $m->driver,
            'error_message' => $m->error_message,
            'sent_at' => optional($m->sent_at ?? $m->created_at)?->timezone('Asia/Kolkata')->format('d M Y, h:i:s A') . ' IST',
        ];
    }

    private function formatTranscriptionJobForUi(TranscriptionJob $job): array
    {
        $segments = is_array($job->segments_json) ? $job->segments_json : [];
        $processingSeconds = ($job->started_at && $job->completed_at)
            ? round($job->started_at->diffInMilliseconds($job->completed_at) / 1000, 2)
            : null;
        $estimatedSeconds = max(4, (int) ceil(($job->file_size / (1024 * 1024)) * 4 + 4));
        $audioUrl = $job->getAudioPublicUrl();

        return [
            'id' => $job->id,
            'audio_id' => $job->audio_id,
            'original_filename' => $job->original_filename,
            'file_size' => $job->file_size,
            'language' => $job->language,
            'language_code' => $job->language_code,
            'duration' => $job->duration,
            'status' => $job->status,
            'provider' => $job->provider,
            'segment_count' => count($segments),
            'processing_seconds' => $processingSeconds,
            'estimated_seconds' => $estimatedSeconds,
            'error_message' => $job->error_message,
            'has_audio_file' => $audioUrl !== null,
            'audio_url' => $audioUrl,
            'result_json' => $job->status === 'completed' ? $job->getFormattedOutput() : null,
            'download_url' => route('admin.transcriptions.download', $job),
            'created_at' => optional($job->created_at)?->timezone('Asia/Kolkata')->format('d M Y, h:i:s A') . ' IST',
        ];
    }
}
