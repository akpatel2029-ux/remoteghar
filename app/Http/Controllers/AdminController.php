<?php

namespace App\Http\Controllers;

use App\Mail\CertificateApprovedMail;
use App\Mail\QueryTicketSolvedMail;
use App\Models\Certification;
use App\Models\GapAudit;
use App\Models\Payout;
use App\Models\PlatformNotification;
use App\Models\Project;
use App\Models\Query;
use App\Models\SiteSetting;
use App\Models\Subscriber;
use App\Models\TaskAssignment;
use App\Models\TeamMember;
use App\Models\User;
use App\Models\VendorApplication;
use App\Services\GoogleSheetSyncService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Response;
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
        $trainers = User::where('role', 'trainer')->latest()->get();
        $assignments = TaskAssignment::with(['user', 'project'])->latest()->get();
        $payouts = Payout::with('user')->latest()->get();
        $queries = Query::latest()->get();
        $vendors = VendorApplication::latest()->get();
        $certifications = Certification::with('user')->latest()->get();
        $subscribers = Subscriber::latest()->get();
        $teamMembers = TeamMember::orderBy('sort_order')->latest()->get();

        $stats = [
            'projects' => $projects->count(),
            'trainers' => $trainers->count(),
            'verified_trainers' => $trainers->where('is_verified', true)->count(),
            'pending_reviews' => $assignments->where('status', 'submitted')->count(),
            'approved_tasks' => $assignments->where('status', 'approved')->count(),
            'pending_payouts' => $payouts->whereIn('status', ['pending', 'processing'])->count(),
            'total_paid_out' => (float) $payouts->where('status', 'completed')->sum('amount'),
            'queries_pending' => $queries->where('status', 'pending')->count(),
            'vendors_pending' => $vendors->where('status', 'pending')->count(),
            'gap_audits' => GapAudit::count(),
        ];

        return view('admin.dashboard', compact(
            'settings',
            'sheetUrl',
            'projects',
            'trainers',
            'assignments',
            'payouts',
            'queries',
            'vendors',
            'certifications',
            'subscribers',
            'teamMembers',
            'stats'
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
        return redirect()->route('home')->with('success', 'Logged out successfully.');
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

    public function answerQuery(Request $request, Query $query): RedirectResponse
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
            try {
                Mail::to($email)->send(new QueryTicketSolvedMail($freshQuery));
                $emailSent = true;
            } catch (\Throwable $e) {
                Log::warning('Ticket solved SMTP mail failed, trying Apps Script fallback: ' . $e->getMessage());
                $html = view('emails.query-ticket-solved', ['queryRecord' => $freshQuery])->render();
                $emailSent = GoogleSheetSyncService::sendEmail(
                    $email,
                    'Ticket Solved [' . $ticketId . '] — Remote Ghar AI',
                    $html
                );
            }
        }

        return back()->with(
            'success',
            'Ticket ' . $ticketId . ' solved! Solution saved' . ($emailSent ? ' and emailed to ' . $email . '.' : '.')
        );
    }

    public function deleteQuery(Query $query): RedirectResponse
    {
        $this->ensureAdmin();
        $id = $query->id;
        $query->delete();
        GoogleSheetSyncService::deleteRow('Queries', $id);
        return back()->with('success', 'Inquiry deleted.');
    }

    public function updateVendor(Request $request, VendorApplication $vendor): RedirectResponse
    {
        $this->ensureAdmin();
        $validated = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected'],
            'admin_note' => ['nullable', 'string'],
        ]);
        $vendor->update($validated);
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

    public function updateSettings(Request $request): RedirectResponse
    {
        $this->ensureAdmin();
        foreach ($request->except('_token') as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        return back()->with('success', 'Settings saved.');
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

        $code = $certification->certificate_code ?: ('RG-AI-' . strtoupper(Str::random(6)));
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
            try {
                Mail::to($email)->send(new CertificateApprovedMail($cert));
            } catch (\Throwable $e) {
                Log::warning('Certificate SMTP mail failed, trying Apps Script fallback: ' . $e->getMessage());
                $recipientName = $cert->applicant_name ?? ($cert->user->name ?? 'Candidate');
                $html = view('emails.certificate-approved', [
                    'certification' => $cert,
                    'recipientName' => $recipientName,
                ])->render();
                $attachHtml = view('emails.certificate-attachment', [
                    'certification' => $cert,
                    'recipientName' => $recipientName,
                ])->render();
                GoogleSheetSyncService::sendEmail(
                    $email,
                    'Congratulations! Your Remote Ghar AI Certificate is Approved',
                    $html,
                    'RemoteGharAI-Certificate-' . $code . '.html',
                    $attachHtml
                );
            }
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
}
