@extends('layouts.app')

@section('title', 'Trainer Dashboard — REMOTE GHAR AI LLP')

@section('content')
<section class="pt-28 sm:pt-32 pb-16 px-4 sm:px-6 max-w-[1280px] mx-auto">
    {{-- Top Bar --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-8 border-b border-white/10">
        <div>
            <p class="rg-eyebrow mb-2">[ TRAINER WORKSPACE ]</p>
            <h1 class="font-mono font-bold text-2xl sm:text-3xl text-white">Welcome, {{ $user->name }}</h1>
            <div class="mt-2 flex flex-wrap items-center gap-2 font-mono text-[11px]">
                <span class="px-2.5 py-1 rounded-full bg-[#0ea5e9]/15 text-[#0ea5e9] border border-[#0ea5e9]/30">TIER: {{ strtoupper($user->tier) }}</span>
                <span class="px-2.5 py-1 rounded-full bg-white/5 border border-white/15 text-white/80">CERT LEVEL: {{ $user->certification_level }}</span>
                <span class="px-2.5 py-1 rounded-full {{ $user->is_verified ? 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30' : 'bg-amber-500/15 text-amber-300 border-amber-500/30' }} border">
                    {{ $user->is_verified ? 'VERIFIED TRAINER' : 'PENDING VERIFICATION' }}
                </span>
            </div>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('certification') }}" class="rg-pill-btn px-4 py-2 text-xs border border-white/20 text-white hover:border-[#0ea5e9]">Take Certification</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rg-pill-btn px-4 py-2 text-xs border border-white/20 text-[#ffffff]/80 hover:text-white">Logout</button>
            </form>
        </div>
    </div>

    {{-- Real Database KPI Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-8">
        <div class="rounded-2xl border border-white/10 bg-[#102a43] p-5">
            <div class="font-mono text-[10px] uppercase text-[#ffffff]/55">Active / Assigned</div>
            <div class="mt-1 font-mono text-2xl font-bold text-white">{{ $stats['assigned_count'] }}</div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-[#102a43] p-5">
            <div class="font-mono text-[10px] uppercase text-[#ffffff]/55">Approved Tasks</div>
            <div class="mt-1 font-mono text-2xl font-bold text-emerald-400">{{ $stats['approved_count'] }}</div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-[#102a43] p-5">
            <div class="font-mono text-[10px] uppercase text-[#ffffff]/55">Withdrawable Balance</div>
            <div class="mt-1 font-mono text-2xl font-bold text-[#0ea5e9]">₹{{ number_format($stats['withdrawable_balance'], 2) }}</div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-[#102a43] p-5">
            <div class="font-mono text-[10px] uppercase text-[#ffffff]/55">Total Paid Out</div>
            <div class="mt-1 font-mono text-2xl font-bold text-white">₹{{ number_format($stats['paid_out'], 2) }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mt-8">
        {{-- Left Column: My Tasks & Available Projects --}}
        <div class="lg:col-span-7 space-y-8">
            {{-- Assigned & Submitted Tasks --}}
            <div class="rounded-2xl border border-white/15 bg-[#102a43] p-6">
                <h2 class="font-mono font-bold text-lg text-white mb-4">My Task Queue</h2>
                @forelse($assignments as $a)
                    <div class="mb-4 last:mb-0 rounded-xl border border-white/10 bg-[#0b1f3a]/80 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="font-mono text-xs font-bold text-white">{{ $a->title }}</span>
                            <span class="px-2.5 py-0.5 rounded-full font-mono text-[10px] uppercase
                                {{ $a->status === 'approved' ? 'bg-emerald-500/20 text-emerald-300' : ($a->status === 'rejected' ? 'bg-rose-500/20 text-rose-300' : 'bg-[#0ea5e9]/20 text-[#0ea5e9]') }}">
                                {{ $a->status }}
                            </span>
                        </div>
                        <p class="mt-1.5 text-xs text-[#ffffff]/65">{{ $a->instructions }}</p>
                        <div class="mt-2 font-mono text-[11px] text-[#ffffff]/60">
                            Payout: <strong class="text-white">₹{{ number_format($a->payout_amount, 2) }}</strong>
                            @if($a->qa_score !== null)
                                · QA Score: <strong class="text-white">{{ $a->qa_score }}%</strong>
                            @endif
                        </div>
                        @if($a->reviewer_notes)
                            <div class="mt-2 text-xs text-amber-300 bg-amber-500/10 rounded-lg p-2">Reviewer Note: {{ $a->reviewer_notes }}</div>
                        @endif

                        @if($a->status === 'assigned' || $a->status === 'rejected')
                            <form method="POST" action="{{ route('trainer.assignments.submit', $a) }}" class="mt-3 space-y-2.5">
                                @csrf
                                <textarea name="submission_text" rows="2" required minlength="10" placeholder="Enter your RLHF response, transcript, or annotation summary..."
                                          class="w-full rounded-lg bg-[#102a43] border border-white/20 px-3 py-2 text-xs text-white"></textarea>
                                <div class="flex flex-col sm:flex-row gap-2">
                                    <input type="url" name="submission_url" placeholder="Optional Drive / File URL"
                                           class="flex-1 rounded-lg bg-[#102a43] border border-white/20 px-3 py-2 text-xs text-white">
                                    <button type="submit" class="rg-pill-btn px-4 py-2 text-xs bg-[#0ea5e9] text-white shrink-0">Submit for QA →</button>
                                </div>
                            </form>
                        @endif
                    </div>
                @empty
                    <p class="text-xs text-[#ffffff]/55">No tasks in your queue yet. Claim a project below to get started.</p>
                @endforelse
            </div>

            {{-- Transcription Fix Tasks [Annote] — Sequential 1-by-1 Queue --}}
            <div id="transcription-tasks" class="rounded-2xl border border-amber-400/30 bg-[#102a43] p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="font-mono font-bold text-lg text-white">
                            Transcription Fix Tasks [Annote]
                            @if(($queuedTasksCount ?? 0) > 0)
                                <span class="ml-1 px-2 py-0.5 rounded-full text-[11px] bg-amber-500/20 text-amber-300 border border-amber-400/30">
                                    Active · {{ $queuedTasksCount }} in queue
                                </span>
                            @elseif(($openPoolCount ?? 0) > 0)
                                <span class="ml-1 px-2 py-0.5 rounded-full text-[11px] bg-[#0ea5e9]/20 text-[#38bdf8] border border-[#0ea5e9]/30">
                                    {{ $openPoolCount }} Open Ready
                                </span>
                            @endif
                        </h2>
                        <p class="text-xs text-white/60">Tasks appear one-by-one. Submit your current segment to automatically unlock the next segment.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-3 py-1 rounded-full font-mono text-[11px] bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                            Earned: ₹{{ number_format($stats['transcription_earnings'] ?? 0, 2) }}
                        </span>
                        @if(($stats['transcription_pending_earnings'] ?? 0) > 0)
                            <span class="px-3 py-1 rounded-full font-mono text-[11px] bg-amber-500/20 text-amber-300 border border-amber-400/30">
                                Pending Review: ₹{{ number_format($stats['transcription_pending_earnings'], 2) }}
                            </span>
                        @endif
                    </div>
                </div>

                @if($activeTranscriptionTask ?? null)
                    @php $tTask = $activeTranscriptionTask; @endphp
                    <div class="rounded-xl border border-amber-400/40 bg-[#0b1f3a] p-4 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2 font-mono text-[11px]">
                                <span class="px-2 py-0.5 rounded-full bg-amber-500 text-slate-950 font-bold">CURRENT TASK</span>
                                <span class="font-bold text-white">{{ $tTask->job->audio_id ?? ('Audio #' . $tTask->transcription_job_id) }} · Segment #{{ $tTask->segment_id }}</span>
                                <span class="px-2 py-0.5 rounded-full bg-[#0ea5e9]/20 text-[#38bdf8]">
                                    {{ number_format($tTask->start, 2) }}s – {{ number_format($tTask->end, 2) }}s ({{ number_format($tTask->duration_seconds, 2) }}s)
                                </span>
                                <span class="px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-300">
                                    ₹{{ number_format($tTask->hourly_rate, 0) }}/hr · Earn ₹{{ number_format($tTask->earned_amount, 2) }}
                                </span>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full font-mono text-[10px] uppercase {{ $tTask->status === 'rejected' ? 'bg-rose-500/20 text-rose-300' : 'bg-white/10 text-white/80' }}">
                                {{ $tTask->status }}
                            </span>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <audio id="seg-audio-{{ $tTask->id }}" controls preload="none" class="h-8 max-w-full">
                                <source src="{{ route('transcription-tasks.audio', $tTask) }}">
                            </audio>
                            <button type="button" onclick="playSegmentWindow({{ $tTask->id }}, {{ $tTask->start }}, {{ $tTask->end }})"
                                    class="px-3 py-1.5 rounded-lg bg-[#0ea5e9] hover:bg-[#0284c7] text-white font-mono text-[11px]">
                                ▶ Play Segment ({{ number_format($tTask->duration_seconds, 1) }}s)
                            </button>
                        </div>

                        <div class="text-xs text-white/75">
                            <strong>Current Text:</strong> {{ $tTask->original_text }}
                        </div>

                        @if($tTask->status === 'rejected' && $tTask->admin_notes)
                            <div class="rounded-lg bg-rose-500/15 border border-rose-400/30 px-3 py-2 text-xs text-rose-200 font-mono">
                                <strong>Rejected by Admin:</strong> {{ $tTask->admin_notes }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('trainer.transcription-tasks.submit', $tTask) }}" class="space-y-2">
                            @csrf
                            <textarea name="corrected_text" rows="2" required class="w-full rounded-lg bg-[#102a43] border border-white/20 px-3 py-2 text-xs text-white"
                                      placeholder="Write accurate transcription...">{{ old('corrected_text', $tTask->corrected_text ?: $tTask->original_text) }}</textarea>
                            <div class="flex flex-col sm:flex-row gap-2">
                                <input type="text" name="corrected_tags" value="{{ implode(', ', $tTask->corrected_tags_json ?? $tTask->tags_json ?? ['speech']) }}"
                                       placeholder="Tags: speech, question" class="flex-1 rounded-lg bg-[#102a43] border border-white/20 px-3 py-2 text-xs text-white">
                                <button type="submit" class="rg-pill-btn px-4 py-2 text-xs bg-emerald-600 hover:bg-emerald-500 text-white shrink-0">
                                    Submit &amp; Load Next Task (Earn ₹{{ number_format($tTask->earned_amount, 2) }}) →
                                </button>
                            </div>
                        </form>
                    </div>
                @elseif(($openPoolCount ?? 0) > 0)
                    <div class="rounded-xl border border-[#0ea5e9]/35 bg-[#0b1f3a] p-4 flex flex-wrap items-center justify-between gap-3">
                        <div class="text-xs text-white/80">
                            <strong class="text-white">{{ $openPoolCount }} open segment task(s) available!</strong>
                            Click below to start working immediately — no admin link needed.
                        </div>
                        <form method="POST" action="{{ route('trainer.transcription-tasks.next') }}">
                            @csrf
                            <button type="submit" class="rg-pill-btn px-4 py-2 text-xs bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold">
                                Start Next Task →
                            </button>
                        </form>
                    </div>
                @else
                    <p class="text-xs text-white/55">No transcription segment fix tasks available right now.</p>
                @endif

                @if(($completedTranscriptionTasks ?? collect())->isNotEmpty())
                    <div class="pt-2 border-t border-white/10 space-y-2">
                        <div class="font-mono text-[11px] uppercase tracking-wider text-white/60">
                            Your Completed / Submitted Segments ({{ $completedTranscriptionTasks->count() }})
                        </div>
                        <div class="space-y-2 max-h-60 overflow-y-auto">
                            @foreach($completedTranscriptionTasks->take(20) as $doneTask)
                                <div class="rounded-lg border border-white/10 bg-[#0b1f3a]/70 px-3 py-2 flex flex-wrap items-center justify-between gap-2 text-xs">
                                    <div class="space-y-0.5">
                                        <div class="font-mono text-[11px] text-white">
                                            {{ $doneTask->job->audio_id ?? ('Audio #' . $doneTask->transcription_job_id) }} · Seg #{{ $doneTask->segment_id }}
                                            <span class="text-white/50">({{ number_format($doneTask->duration_seconds, 1) }}s · ₹{{ number_format($doneTask->earned_amount, 2) }})</span>
                                        </div>
                                        @if($doneTask->corrected_text)
                                            <div class="text-emerald-300 text-[11px]"><strong>Your Fix:</strong> {{ $doneTask->corrected_text }}</div>
                                        @endif
                                        @if($doneTask->admin_notes)
                                            <div class="text-amber-300 font-mono text-[10px]"><strong>Admin Note:</strong> {{ $doneTask->admin_notes }}</div>
                                        @endif
                                    </div>
                                    <span class="px-2 py-0.5 rounded-full font-mono text-[10px] uppercase {{ $doneTask->status === 'approved' ? 'bg-emerald-500/20 text-emerald-300' : 'bg-amber-500/20 text-amber-300' }}">
                                        {{ $doneTask->status }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Available Projects to Claim --}}
            <div class="rounded-2xl border border-white/15 bg-[#102a43] p-6">
                <h2 class="font-mono font-bold text-lg text-white mb-4">Available Projects</h2>
                <div class="space-y-3">
                    @foreach($availableProjects as $proj)
                        <div class="rounded-xl border border-white/10 bg-[#0b1f3a]/80 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <div class="font-mono text-xs font-bold text-white">{{ $proj->title }}</div>
                                <div class="text-[11px] text-[#ffffff]/60 mt-0.5">{{ $proj->language }} · ₹{{ number_format($proj->task_rate ?? 50, 2) }}/task</div>
                            </div>
                            <form method="POST" action="{{ route('trainer.projects.claim', $proj) }}">
                                @csrf
                                <button type="submit" class="rg-pill-btn px-4 py-2 text-xs border border-[#0ea5e9] text-[#0ea5e9] hover:bg-[#0ea5e9] hover:text-white">
                                    Claim Task →
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Right Column: Payouts, Profile, Notifications --}}
        <div class="lg:col-span-5 space-y-6">
            {{-- Payout Request --}}
            <div class="rounded-2xl border border-white/15 bg-[#102a43] p-6">
                <h2 class="font-mono font-bold text-base text-white mb-3">Request Payout</h2>
                <form method="POST" action="{{ route('trainer.payouts.request') }}" class="space-y-3 text-xs">
                    @csrf
                    <div class="grid grid-cols-2 gap-3">
                        <input type="number" name="amount" min="100" step="1" required placeholder="Amount (min ₹100)"
                               class="rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                        <select name="method" class="rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                            <option value="UPI">UPI</option>
                            <option value="IMPS">IMPS</option>
                            <option value="NEFT">NEFT</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full rg-pill-btn py-2.5 text-xs bg-[#0ea5e9] text-white">Request Withdrawal</button>
                </form>

                @if($payouts->count() > 0)
                    <div class="mt-4 pt-3 border-t border-white/10 space-y-2 text-xs">
                        @foreach($payouts as $p)
                            <div class="flex items-center justify-between">
                                <span class="font-mono">₹{{ number_format($p->amount, 2) }} · {{ $p->method }}</span>
                                <span class="font-mono text-[10px] uppercase text-[#0ea5e9]">{{ $p->status }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Profile Settings --}}
            <div class="rounded-2xl border border-white/15 bg-[#102a43] p-6">
                <h2 class="font-mono font-bold text-base text-white mb-3">Manage Profile</h2>
                <form method="POST" action="{{ route('trainer.profile.update') }}" class="space-y-3 text-xs">
                    @csrf
                    <input type="text" name="name" value="{{ $user->name }}" required placeholder="Name" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                    <div class="grid grid-cols-2 gap-2.5">
                        <input type="text" name="phone" value="{{ $user->phone }}" required placeholder="Phone" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                        <input type="text" name="city" value="{{ $user->city }}" required placeholder="City" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                    </div>
                    <input type="text" name="languages" value="{{ $user->languages }}" required placeholder="Languages" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                    <input type="text" name="skills" value="{{ $user->skills }}" required placeholder="Skills" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                    <input type="text" name="upi_id" value="{{ $user->upi_id }}" placeholder="UPI ID (e.g. name@upi)" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                    <button type="submit" class="w-full rg-pill-btn py-2.5 text-xs border border-white/25 text-white hover:border-[#0ea5e9]">Save Profile</button>
                </form>
            </div>

            {{-- Manage Account (Change Password) --}}
            <div class="rounded-2xl border border-white/15 bg-[#102a43] p-6">
                <h2 class="font-mono font-bold text-base text-white mb-3">Manage Account · Change Password</h2>
                <form method="POST" action="{{ route('trainer.password.update') }}" class="space-y-3 text-xs">
                    @csrf
                    <input type="password" name="current_password" required placeholder="Current Password *"
                           class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                    <input type="password" name="new_password" required placeholder="New Password *"
                           class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                    <input type="password" name="new_password_confirmation" required placeholder="Confirm New Password *"
                           class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                    <button type="submit" class="w-full rg-pill-btn py-2.5 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">Update Password →</button>
                </form>
            </div>

            {{-- Notifications --}}
            <div class="rounded-2xl border border-white/15 bg-[#102a43] p-6">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="font-mono font-bold text-base text-white">Notifications</h2>
                    <form method="POST" action="{{ route('trainer.notifications.read') }}">
                        @csrf
                        <button type="submit" class="font-mono text-[10px] text-[#0ea5e9] hover:underline">Mark all read</button>
                    </form>
                </div>
                <div class="space-y-2 max-h-56 overflow-y-auto text-xs">
                    @forelse($notifications as $n)
                        <div class="p-2.5 rounded-xl border border-white/10 {{ $n->is_read ? 'opacity-60' : 'bg-white/[0.03]' }}">
                            <div class="font-semibold text-white">{{ $n->title }}</div>
                            <div class="text-[#ffffff]/65 mt-0.5">{{ $n->message }}</div>
                        </div>
                    @empty
                        <p class="text-[#ffffff]/50">No notifications yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function playSegmentWindow(taskId, startSec, endSec) {
        const audio = document.getElementById('seg-audio-' + taskId);
        if (!audio) return;
        const start = Math.max(0, Number(startSec || 0));
        const stopAt = Number(endSec || 0);
        const segDur = Math.max(0.5, stopAt - start);

        const startPlayback = () => {
            // If server delivered a pre-sliced per-segment chunk, play from 0 to end
            const isChunked = isFinite(audio.duration) && audio.duration > 0 && audio.duration <= (segDur + 1.5);
            if (isChunked) {
                audio.currentTime = 0;
                audio.play();
                return;
            }
            audio.currentTime = start;
            audio.play();
            const onTimeUpdate = () => {
                if (stopAt > 0 && audio.currentTime >= stopAt) {
                    audio.pause();
                    audio.removeEventListener('timeupdate', onTimeUpdate);
                }
            };
            audio.addEventListener('timeupdate', onTimeUpdate);
        };

        if (audio.readyState >= 1) {
            startPlayback();
        } else {
            audio.addEventListener('loadedmetadata', startPlayback, { once: true });
            audio.load();
        }
    }
</script>
@endpush
