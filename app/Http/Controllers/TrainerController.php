<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Models\Payout;
use App\Models\PlatformNotification;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\TaskAssignment;
use App\Services\GoogleSheetSyncService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TrainerController extends Controller
{
    public function dashboard(): View|RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        if (Auth::user()->is_admin) {
            return redirect()->route('admin.index');
        }
        if (Auth::user()->role === 'hr') {
            return redirect()->route('hr.index');
        }
        if (Auth::user()->role === 'vendor') {
            return redirect()->route('vendor.panel');
        }

        $user = Auth::user();
        $settings = SiteSetting::allAsArray();

        $assignments = TaskAssignment::with('project')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $availableProjects = Project::whereIn('status', ['available', 'in_progress'])
            ->latest()
            ->get();

        $payouts = Payout::where('user_id', $user->id)->latest()->get();
        $certifications = Certification::where('user_id', $user->id)->latest()->get();

        $notifications = PlatformNotification::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)->orWhereNull('user_id');
        })->latest()->take(15)->get();

        $approvedEarnings = (float) $assignments->where('status', 'approved')->sum('payout_amount');
        $paidOut = (float) $payouts->where('status', 'completed')->sum('amount');
        $pendingPayouts = (float) $payouts->whereIn('status', ['pending', 'processing'])->sum('amount');
        $withdrawableBalance = max(0, $approvedEarnings - $paidOut - $pendingPayouts);

        $stats = [
            'assigned_count' => $assignments->where('status', 'assigned')->count(),
            'submitted_count' => $assignments->where('status', 'submitted')->count(),
            'approved_count' => $assignments->where('status', 'approved')->count(),
            'rejected_count' => $assignments->where('status', 'rejected')->count(),
            'approved_earnings' => $approvedEarnings,
            'paid_out' => $paidOut,
            'withdrawable_balance' => $withdrawableBalance,
            'avg_qa_score' => $assignments->whereNotNull('qa_score')->avg('qa_score'),
        ];

        return view('trainer.dashboard', compact(
            'user',
            'settings',
            'assignments',
            'availableProjects',
            'payouts',
            'certifications',
            'notifications',
            'stats'
        ));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:20'],
            'city' => ['required', 'string', 'max:80'],
            'languages' => ['required', 'string', 'max:255'],
            'skills' => ['required', 'string', 'max:255'],
            'upi_id' => ['nullable', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:600'],
        ]);

        $user->update($validated);
        GoogleSheetSyncService::upsertRow('Users', GoogleSheetSyncService::formatUserRow($user->fresh()));

        return back()->with('success', 'Trainer profile updated successfully.');
    }

    public function changePassword(Request $request): RedirectResponse
    {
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

        return back()->with('success', 'Account password changed successfully.');
    }

    public function claimProjectTask(Request $request, Project $project): RedirectResponse
    {
        $user = Auth::user();

        $existing = TaskAssignment::where('user_id', $user->id)
            ->where('project_id', $project->id)
            ->whereIn('status', ['assigned', 'submitted'])
            ->first();

        if ($existing) {
            return back()->with('error', 'You already have an active task on this project.');
        }

        TaskAssignment::create([
            'user_id' => $user->id,
            'project_id' => $project->id,
            'title' => $project->title . ' — Task Batch #' . rand(100, 999),
            'instructions' => $project->description,
            'status' => 'assigned',
            'payout_amount' => $project->task_rate ?? 50.00,
        ]);

        PlatformNotification::create([
            'user_id' => $user->id,
            'title' => 'New Task Assigned',
            'message' => 'You claimed a task in "' . $project->title . '". Submit your work before the deadline.',
            'type' => 'task',
        ]);

        return back()->with('success', 'Task claimed and added to your active queue!');
    }

    public function submitTask(Request $request, TaskAssignment $assignment): RedirectResponse
    {
        if ($assignment->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'submission_text' => ['required', 'string', 'min:10', 'max:5000'],
            'submission_url' => ['nullable', 'url', 'max:255'],
        ]);

        $assignment->update([
            'submission_text' => $validated['submission_text'],
            'submission_url' => $validated['submission_url'] ?? null,
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        return back()->with('success', 'Task submitted for 4-Layer QA verification.');
    }

    public function requestPayout(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:100'],
            'method' => ['required', 'in:UPI,IMPS,NEFT'],
        ]);

        $approved = (float) TaskAssignment::where('user_id', $user->id)->where('status', 'approved')->sum('payout_amount');
        $used = (float) Payout::where('user_id', $user->id)->whereIn('status', ['pending', 'processing', 'completed'])->sum('amount');
        $available = max(0, $approved - $used);

        if ((float) $validated['amount'] > $available) {
            return back()->with('error', 'Requested amount exceeds your verified withdrawable balance (₹' . number_format($available, 2) . ').');
        }

        if ($validated['method'] === 'UPI' && empty($user->upi_id)) {
            return back()->with('error', 'Please save your UPI ID in your Profile before requesting a UPI payout.');
        }

        Payout::create([
            'user_id' => $user->id,
            'amount' => $validated['amount'],
            'method' => $validated['method'],
            'status' => 'pending',
            'notes' => 'Requested by trainer via dashboard',
        ]);

        PlatformNotification::create([
            'user_id' => $user->id,
            'title' => 'Payout Request Received',
            'message' => 'Your ' . $validated['method'] . ' payout request for ₹' . number_format($validated['amount'], 2) . ' is queued for review.',
            'type' => 'payout',
        ]);

        return back()->with('success', 'Payout request submitted for admin verification.');
    }

    public function submitCertification(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $validated = $request->validate([
            'language' => ['required', 'string', 'max:60'],
            'level' => ['required', 'integer', 'min:1', 'max:4'],
            'q1' => ['required', 'string'],
            'q2' => ['required', 'string'],
            'q3' => ['required', 'string'],
        ]);

        // Deterministic evaluation of the 3 QA rubric questions
        $score = 40;
        if ($validated['q1'] === 'natural_idiom') $score += 20;
        if ($validated['q2'] === 'four_layer_qa') $score += 20;
        if (strlen(trim($validated['q3'])) >= 25) $score += 20;

        $passed = $score >= 80;
        $mailShort = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', explode('@', $user->email)[0]), 0, 4) ?: 'USER');
        $code = $passed ? ('REMOTEGHARAI-' . $mailShort . '-' . date('ym') . '-' . strtoupper(Str::random(4))) : null;

        $cert = Certification::create([
            'user_id' => $user->id,
            'applicant_name' => $user->name,
            'applicant_email' => $user->email,
            'level' => $validated['level'],
            'language' => $validated['language'],
            'score' => $score,
            'status' => $passed ? 'passed' : 'failed',
            'certificate_code' => $code,
            'issued_at' => $passed ? now() : null,
        ]);
        GoogleSheetSyncService::upsertRow('Certifications', GoogleSheetSyncService::formatCertificationRow($cert));

        if ($passed && $validated['level'] > $user->certification_level) {
            $tiers = [1 => 'Bronze', 2 => 'Silver', 3 => 'Gold', 4 => 'Platinum'];
            $user->update([
                'certification_level' => $validated['level'],
                'tier' => $tiers[$validated['level']] ?? $user->tier,
                'is_verified' => true,
            ]);
        }

        return back()->with(
            $passed ? 'success' : 'error',
            $passed
                ? "Congratulations! You passed Level {$validated['level']} ({$score}%) — Certificate: {$code}"
                : "Score: {$score}%. You need 80% to pass. Review our 4-layer QA guidelines and retry."
        );
    }

    public function markNotificationsRead(): RedirectResponse
    {
        PlatformNotification::where('user_id', Auth::id())->update(['is_read' => true]);
        return back()->with('success', 'All notifications marked as read.');
    }
}
