@extends('layouts.app')

@section('title', 'Projects — Remote Ghar AI')

@section('content')
<section class="pt-32 pb-12 px-4 sm:px-6 border-b border-white/10">
    <div class="max-w-[1280px] mx-auto flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <p class="rg-eyebrow mb-3">[ LIVE &amp; UPCOMING PROJECTS ]</p>
            <h1 class="rg-display-l text-[#ffffff]">Remote Ghar AI <span class="text-[#0ea5e9]">Projects.</span></h1>
            <p class="mt-4 text-sm text-[#ffffff]/75 max-w-2xl">
                Only admin-published projects are listed here. Check status (Upcoming / Ongoing / Completed), language, end date, and apply to get the project group link.
            </p>
        </div>
        <a href="{{ route('live-chat') }}" class="rg-pill-btn px-6 py-3 text-xs border border-white/25 text-white hover:border-[#0ea5e9] self-start md:self-auto">
            Live Chat with Team →
        </a>
    </div>
</section>

<section class="py-12 px-4 sm:px-6 max-w-[1280px] mx-auto">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($projects as $project)
            @php
                $statusLabel = match($project->status) {
                    'upcoming' => 'Upcoming',
                    'completed' => 'Completed / Over',
                    default => 'Ongoing (Chal Raha Hai)',
                };
                $statusColor = match($project->status) {
                    'upcoming' => 'bg-amber-500/15 border-amber-400/30 text-amber-300',
                    'completed' => 'bg-white/10 border-white/20 text-[#ffffff]/70',
                    default => 'bg-emerald-500/15 border-emerald-400/30 text-emerald-300',
                };
                $isApplied = session('applied_project_id') == $project->id;
            @endphp
            <div class="rounded-2xl border {{ $isApplied ? 'border-emerald-400/60' : 'border-white/10' }} bg-[#102a43]/85 p-6 flex flex-col justify-between">
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                        <span class="px-3 py-1 rounded-full border font-mono text-[10px] uppercase {{ $statusColor }}">
                            {{ $statusLabel }}
                        </span>
                        <span class="px-3 py-1 rounded-full bg-[#0ea5e9]/15 border border-[#0ea5e9]/30 font-mono text-[10px] text-[#0ea5e9]">
                            Language: {{ $project->language }}
                        </span>
                    </div>
                    <h2 class="font-mono font-bold text-lg sm:text-xl text-white">{{ $project->title }}</h2>
                    <p class="mt-2 text-xs sm:text-sm text-[#ffffff]/70 leading-relaxed">{{ $project->description }}</p>

                    <div class="mt-4 grid grid-cols-2 gap-2.5 text-[11px] font-mono">
                        <div class="rounded-xl bg-[#0b1f3a]/80 border border-white/10 p-2.5">
                            <span class="text-[#ffffff]/50 block">START DATE</span>
                            <strong class="text-white">{{ optional($project->start_date)->format('d M Y') }}</strong>
                        </div>
                        <div class="rounded-xl bg-[#0b1f3a]/80 border border-white/10 p-2.5">
                            <span class="text-[#ffffff]/50 block">OVER / END DATE</span>
                            <strong class="text-[#0ea5e9]">{{ optional($project->end_date)->format('d M Y') }}</strong>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-white/10 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-3 text-xs font-mono">
                        <div>
                            <span class="text-[#ffffff]/60">Rate:</span>
                            <strong class="text-white">₹{{ number_format($project->task_rate ?? 50, 0) }}/task</strong>
                            <span class="mx-2 text-white/20">·</span>
                            <span class="text-[#ffffff]/60">Deadline: {{ optional($project->deadline)->format('d M Y') }}</span>
                        </div>

                        @if($project->status !== 'completed')
                            <button type="button"
                                    onclick="applyForProject({{ $project->id }}, this)"
                                    class="rg-pill-btn px-4 py-2 text-xs bg-[#0ea5e9] text-white hover:bg-[#0284c7]">
                                Apply This Project →
                            </button>
                        @else
                            <span class="font-mono text-xs text-[#ffffff]/45">Project Closed</span>
                        @endif
                    </div>

                    {{-- Start Task / Join Group Container (revealed after Apply This Project) --}}
                    <div id="join-group-box-{{ $project->id }}" class="{{ $isApplied ? '' : 'hidden' }} rounded-xl bg-emerald-500/10 border border-emerald-400/30 p-3.5 text-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span id="apply-status-text-{{ $project->id }}" class="text-emerald-300 font-semibold">Application submitted! Start working directly:</span>
                            <div class="flex flex-wrap items-center gap-2">
                                <a id="start-task-link-{{ $project->id }}" href="{{ auth()->check() ? route('trainer.dashboard') . '#transcription-tasks' : route('login') }}"
                                   class="rg-pill-btn px-4 py-1.5 text-xs bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold">
                                    {{ auth()->check() ? 'Start Working Now →' : 'Login to Start →' }}
                                </a>
                                @if($project->whatsapp_group_link)
                                    <a href="{{ $project->whatsapp_group_link }}" target="_blank" rel="noopener"
                                       class="rg-pill-btn px-4 py-1.5 text-xs bg-emerald-600 hover:bg-emerald-500 text-white">
                                        Join Group →
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-2xl border border-white/10 bg-[#102a43]/70 p-10 text-center text-sm text-[#ffffff]/60">
                No projects published yet. Projects added by Admin will show here automatically.
            </div>
        @endforelse
    </div>
</section>
@endsection

@push('scripts')
<script>
    async function applyForProject(projectId, btn) {
        const originalText = btn.textContent;
        btn.disabled = true;
        btn.textContent = 'Applying...';

        try {
            const res = await fetch(`/projects/${projectId}/apply`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({})
            });
            const data = await res.json();
            const box = document.getElementById(`join-group-box-${projectId}`);
            if (box) {
                box.classList.remove('hidden');
            }
            const statusText = document.getElementById(`apply-status-text-${projectId}`);
            if (statusText && data.message) {
                statusText.textContent = data.message;
            }
            const startLink = document.getElementById(`start-task-link-${projectId}`);
            if (startLink && data.dashboard_url) {
                startLink.href = data.dashboard_url;
                startLink.textContent = data.requires_login ? 'Login to Start →' : 'Start Working Now →';
            }
            btn.textContent = 'Applied ✓';
            btn.classList.remove('bg-[#0ea5e9]', 'hover:bg-[#0284c7]');
            btn.classList.add('bg-emerald-700');
        } catch (e) {
            btn.disabled = false;
            btn.textContent = originalText;
        }
    }
</script>
@endpush
