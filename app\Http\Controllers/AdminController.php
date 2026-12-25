<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Models\GapAudit;
use App\Models\Payout;
use App\Models\PlatformNotification;
use App\Models\Project;
use App\Models\Query;
use App\Models\SiteSetting;
use App\Models\Subscriber;
use App\Models\TaskAssignment;
use App\Models\User;
use App\Models\VendorApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

        $settings = SiteSetting::allAsArray();
        $projects = Project::latest()->get();
        $trainers = User::where('role', 'trainer')->latest()->get();
        $assignments = TaskAssignment::with(['user', 'project'])->latest()->get();
        $payouts = Payout::with('user')->latest()->get();
        $queries = Query::latest()->get();
        $vendors = VendorApplication::latest()->get();
        $certifications = Certification::with('user')->latest()->get();
        $subscribers = Subscriber::latest()->get();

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
            'projects',
            'trainers',
            'assignments',
            'payouts',
            'queries',
            'vendors',
            'certifications',
            'subscribers',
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
        return redirect()->route('admin.index');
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
            'positions_info' => ['nullable', 'string', 'max:120'],
        ]);
        $validated['is_featured'] = $request->boolean('is_featured');
        Project::create($validated);

        return back()->with('success', 'Project created.');
    }

    public function updateProject(Request $request, Project $project): RedirectResponse
    {
        $this->ensureAdmin();
        $validated = $request->validate([
            'status' => ['required', 'in:available,upcoming,in_progress,completed'],
            'task_rate' => ['nullable', 'numeric', 'min:1'],
        ]);
        $project->update($validated);
        return back()->with('success', 'Project updated.');
    }

    public function deleteProject(Project $project): RedirectResponse
    {
        $this->ensureAdmin();
        $project->delete();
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
        $query->update($validated);
        return back()->with('success', 'Inquiry updated.');
    }

    public function deleteQuery(Query $query): RedirectResponse
    {
        $this->ensureAdmin();
        $query->delete();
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
        return back()->with('success', 'Vendor application updated.');
    }

    public function deleteVendor(VendorApplication $vendor): RedirectResponse
    {
        $this->ensureAdmin();
        $vendor->delete();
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
}
