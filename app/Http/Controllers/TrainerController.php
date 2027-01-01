<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Models\Payout;
use App\Models\PlatformNotification;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\TaskAssignment;
use App\Models\TranscriptionTask;
use App\Services\GoogleSheetSyncService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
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

        // If user already applied to a project and has no active transcription task, auto-allot 1 next open task.
        $hasActiveTask = TranscriptionTask::where('assigned_user_id', $user->id)
            ->whereIn('status', ['assigned', 'rejected'])
            ->exists();

        if (!$hasActiveTask && $assignments->isNotEmpty()) {
            foreach ($assignments->pluck('project')->filter()->unique('id') as $appliedProject) {
                if (TranscriptionTask::assignNextOpenTask($user, $appliedProject)) {
                    break;
                }
            }
        }

        $userTasks = TranscriptionTask::with('job')
            ->where('assigned_user_id', $user->id)
            ->orderByRaw("CASE WHEN status = 'rejected' THEN 0 WHEN status = 'assigned' THEN 1 WHEN status = 'submitted' THEN 2 ELSE 3 END")
            ->orderBy('transcription_job_id')
            ->orderBy('segment_id')
            ->orderBy('id')
            ->get();

        $activeQueue = $userTasks->whereIn('status', ['assigned', 'rejected'])->values();
        $activeTranscriptionTask = $activeQueue->first();
        $queuedTasksCount = $activeQueue->count();
        $openPoolCount = TranscriptionTask::whereNull('assigned_user_id')->where('status', 'open')->count();
        $completedTranscriptionTasks = $userTasks->whereIn('status', ['submitted', 'approved'])->values();

        // Keep $transcriptionTasks collection for backward compatibility (active task + recent history)
        $transcriptionTasks = $activeTranscriptionTask
            ? collect([$activeTranscriptionTask])->merge($completedTranscriptionTasks->take(20))
            : $completedTranscriptionTasks->take(20);

        $transcriptionApprovedEarnings = (float) TranscriptionTask::where('assigned_user_id', $user->id)
            ->where('status', 'approved')
            ->sum('earned_amount');
        $transcriptionPendingEarnings = (float) TranscriptionTask::where('assigned_user_id', $user->id)
            ->where('status', 'submitted')
            ->sum('earned_amount');

        $approvedEarnings = (float) $assignments->where('status', 'approved')->sum('payout_amount') + $transcriptionApprovedEarnings;
        $paidOut = (float) $payouts->where('status', 'completed')->sum('amount');
        $pendingPayouts = (float) $payouts->whereIn('status', ['pending', 'processing'])->sum('amount');
        $withdrawableBalance = max(0, $approvedEarnings - $paidOut - $pendingPayouts);

        $stats = [
            'assigned_count' => $assignments->where('status', 'assigned')->count(),
            'submitted_count' => $assignments->where('status', 'submitted')->count(),
            'approved_count' => $assignments->where('status', 'approved')->count(),
            'rejected_count' => $assignments->where('status', 'rejected')->count(),
            'approved_earnings' => $approvedEarnings,
            'transcription_earnings' => $transcriptionApprovedEarnings,
            'transcription_pending_earnings' => $transcriptionPendingEarnings,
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
            'transcriptionTasks',
            'activeTranscriptionTask',
            'queuedTasksCount',
            'openPoolCount',
            'completedTranscriptionTasks',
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

        TranscriptionTask::assignOpenTasksForProject($project, $user);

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

    public function claimNextTranscriptionTask(): RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $task = TranscriptionTask::assignNextOpenTask($user);
        if (!$task) {
            return back()->with('info', 'No open segment tasks are available right now.');
        }

        return back()->with('success', "Segment #{$task->segment_id} ({$task->duration_seconds}s) is now active! Fix the text and submit to earn ₹{$task->earned_amount}.");
    }

    public function claimTranscriptionTask(TranscriptionTask $transcriptionTask): RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        if ($transcriptionTask->assigned_user_id && (int) $transcriptionTask->assigned_user_id !== (int) $user->id) {
            abort(403, 'This segment task is already assigned to another user.');
        }

        $transcriptionTask->update([
            'assigned_user_id' => $user->id,
            'status' => 'assigned',
        ]);

        return back()->with('success', "Segment #{$transcriptionTask->segment_id} ({$transcriptionTask->duration_seconds}s) claimed! Fix the text and submit to earn ₹{$transcriptionTask->earned_amount}.");
    }

    public function submitTranscriptionTask(Request $request, TranscriptionTask $transcriptionTask): RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        if ($transcriptionTask->assigned_user_id && (int) $transcriptionTask->assigned_user_id !== (int) $user->id) {
            abort(403);
        }

        $validated = $request->validate([
            'corrected_text' => ['required', 'string', 'min:1', 'max:5000'],
            'corrected_tags' => ['nullable', 'string', 'max:255'],
            'user_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $tags = null;
        if (!empty($validated['corrected_tags'])) {
            $tags = array_values(array_filter(array_map('trim', explode(',', $validated['corrected_tags']))));
        }

        $transcriptionTask->update([
            'assigned_user_id' => $user->id,
            'corrected_text' => trim($validated['corrected_text']),
            'corrected_tags_json' => $tags,
            'user_notes' => $validated['user_notes'] ?? null,
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        // Automatically bring the next task into the user's active slot (bari bari)
        $nextTask = TranscriptionTask::where('assigned_user_id', $user->id)
            ->whereIn('status', ['assigned', 'rejected'])
            ->orderBy('transcription_job_id')
            ->orderBy('segment_id')
            ->orderBy('id')
            ->first();

        if (!$nextTask) {
            $nextTask = TranscriptionTask::assignNextOpenTask($user, null, $transcriptionTask->transcription_job_id)
                ?? TranscriptionTask::assignNextOpenTask($user);
        }

        if (!app()->runningUnitTests()) {
            try {
                GoogleSheetSyncService::syncFullDatabase();
            } catch (\Throwable $e) {
            }
        }

        $nextMsg = $nextTask
            ? " Next task ready: Segment #{$nextTask->segment_id} ({$nextTask->duration_seconds}s)."
            : ' All available segments in your queue are completed!';

        return back()->with('success', "Fix submitted for Segment #{$transcriptionTask->segment_id}! Earning: ₹{$transcriptionTask->earned_amount} (pending admin approval)." . $nextMsg);
    }

    public function streamTranscriptionAudio(TranscriptionTask $transcriptionTask)
    {
        if (!Auth::check()) {
            abort(403);
        }

        $job = $transcriptionTask->job;
        $sourcePath = $job ? $job->resolveAudioDiskPath() : null;
        if (!$sourcePath || !is_file($sourcePath)) {
            abort(404, 'Audio file not found.');
        }

        $start = max(0.0, (float) $transcriptionTask->start);
        $end = max($start + 0.5, (float) $transcriptionTask->end);
        $chunkDir = storage_path('app/private/transcriptions/chunks');
        if (!is_dir($chunkDir)) {
            @mkdir($chunkDir, 0775, true);
        }

        $chunkFilename = sprintf('task_%d_%.2f_%.2f.mp3', $transcriptionTask->id, $start, $end);
        $chunkPath = $chunkDir . DIRECTORY_SEPARATOR . $chunkFilename;

        if (!is_file($chunkPath) || filesize($chunkPath) === 0) {
            $cmd = sprintf(
                'ffmpeg -y -ss %s -to %s -i %s -vn -ar 16000 -ac 1 -c:a libmp3lame -b:a 64k %s 2>&1',
                escapeshellarg(number_format($start, 3, '.', '')),
                escapeshellarg(number_format($end, 3, '.', '')),
                escapeshellarg($sourcePath),
                escapeshellarg($chunkPath)
            );
            @shell_exec($cmd);
        }

        if (is_file($chunkPath) && filesize($chunkPath) > 0) {
            return response()->file($chunkPath, [
                'Content-Type' => 'audio/mpeg',
                'Accept-Ranges' => 'bytes',
                'X-Audio-Chunked' => '1',
            ]);
        }

        return response()->file($sourcePath, [
            'Content-Type' => $job->mime_type ?: 'audio/mpeg',
            'Accept-Ranges' => 'bytes',
            'X-Audio-Chunked' => '0',
        ]);
    }

    public function openSharedTranscriptionTask(string $token): RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('info', 'Please login to work on the shared transcription segments.');
        }

        if (Auth::user()->is_admin) {
            return redirect()->to(route('admin.index') . '#transcription');
        }

        return redirect()->to(route('trainer.dashboard') . '#transcription-tasks');
    }
}
