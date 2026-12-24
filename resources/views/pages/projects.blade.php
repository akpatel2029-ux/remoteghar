@extends('layouts.app')

@section('title', 'Available Projects — ' . ($settings['site_name'] ?? 'Test Web'))

@section('content')
@php
    $siteName = $settings['site_name'] ?? 'Test Web';
    $whatsappNum = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '8228847398');
    $waPrefix = strlen($whatsappNum) === 10 ? '91' . $whatsappNum : $whatsappNum;
@endphp

<section class="bg-white border-b border-zinc-200">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-8">
        <h1 class="text-xl sm:text-2xl font-bold text-zinc-900">Available Projects</h1>
        <p class="mt-1 text-xs sm:text-sm text-zinc-600 max-w-2xl">
            Track start dates, end dates, deadlines, days remaining, and join project WhatsApp groups directly.
        </p>
    </div>
</section>

<section class="py-5 sm:py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-5">
            <input id="projectSearch" type="text" placeholder="Search projects..."
                   class="w-full md:w-72 px-3.5 py-2 min-h-[44px] rounded-md border border-zinc-300 bg-white text-base sm:text-sm text-zinc-900 placeholder-zinc-400 focus:outline-none focus:ring-1 focus:ring-emerald-600 focus:border-emerald-600">
            <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar pb-1 md:pb-0" id="projectFilters">
                @foreach(['all' => 'All', 'available' => 'Available', 'in_progress' => 'In Progress', 'upcoming' => 'Upcoming', 'completed' => 'Completed'] as $key => $label)
                    <button type="button" data-filter="{{ $key }}"
                            class="filter-btn shrink-0 px-3 py-2 min-h-[38px] rounded-md text-xs font-medium border transition-colors {{ $key === 'all' ? 'bg-zinc-900 text-white border-zinc-900' : 'bg-white text-zinc-600 border-zinc-200 hover:bg-zinc-50 hover:text-zinc-900' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5" id="projectsGrid">
            @forelse($projects as $project)
                @php
                    $statusStyles = [
                        'available' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                        'in_progress' => 'bg-sky-50 text-sky-800 border-sky-200',
                        'upcoming' => 'bg-amber-50 text-amber-800 border-amber-200',
                        'completed' => 'bg-zinc-100 text-zinc-700 border-zinc-200',
                    ];
                    $badgeClass = $statusStyles[$project->status] ?? $statusStyles['available'];
                    $helpMsg = "Need help regarding project: {$project->title} ({$siteName})";
                    $waHelpLink = "https://wa.me/{$waPrefix}?text=" . urlencode($helpMsg);
                    $modalPayload = [
                        'title' => $project->title,
                        'category' => $project->category,
                        'description' => $project->description,
                        'status' => strtoupper(str_replace('_', ' ', $project->status)),
                        'start' => $project->start_date->format('d M Y'),
                        'end' => $project->end_date->format('d M Y'),
                        'deadline' => $project->deadline->format('d M Y'),
                        'days_left' => $project->days_left,
                        'community' => $project->community_name ?: 'RemoteGhar Community',
                        'positions' => $project->positions_info ?: 'Open for Teams & Individuals',
                        'group_link' => $project->whatsapp_group_link,
                        'help_link' => $waHelpLink,
                    ];
                @endphp
                <article class="project-card bg-white rounded-lg border border-zinc-200 p-4 sm:p-5 flex flex-col justify-between min-w-0"
                         data-status="{{ $project->status }}"
                         data-title="{{ strtolower($project->title . ' ' . $project->category . ' ' . $project->description) }}">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-2.5">
                            <span class="px-2 py-0.5 rounded text-[11px] font-medium border {{ $badgeClass }}">
                                {{ ucwords(str_replace('_', ' ', $project->status)) }}
                            </span>
                            <span class="text-xs text-zinc-500">{{ $project->category }}</span>
                        </div>
                        <h2 class="text-base sm:text-lg font-bold text-zinc-900">{{ $project->title }}</h2>
                        <p class="mt-1.5 text-xs sm:text-sm text-zinc-600 leading-relaxed">{{ $project->description }}</p>

                        <div class="mt-4 grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs">
                            <div class="p-2 rounded bg-zinc-50 border border-zinc-200/70">
                                <span class="text-zinc-500 block text-[11px]">Start</span>
                                <strong class="text-zinc-900 font-semibold">{{ $project->start_date->format('d M Y') }}</strong>
                            </div>
                            <div class="p-2 rounded bg-zinc-50 border border-zinc-200/70">
                                <span class="text-zinc-500 block text-[11px]">End</span>
                                <strong class="text-zinc-900 font-semibold">{{ $project->end_date->format('d M Y') }}</strong>
                            </div>
                            <div class="p-2 rounded bg-amber-50/70 border border-amber-200/70">
                                <span class="text-amber-800 block text-[11px]">Deadline</span>
                                <strong class="text-amber-950 font-semibold">{{ $project->deadline->format('d M Y') }}</strong>
                            </div>
                            <div class="p-2 rounded bg-emerald-50/70 border border-emerald-200/70">
                                <span class="text-emerald-800 block text-[11px]">Remaining</span>
                                <strong class="text-emerald-950 font-semibold">
                                    @if($project->days_until_start > 0)
                                        In {{ $project->days_until_start }}d
                                    @elseif($project->days_left > 0)
                                        {{ $project->days_left }} Days
                                    @else
                                        Closed
                                    @endif
                                </strong>
                            </div>
                        </div>

                        <div class="mt-3.5">
                            <div class="flex justify-between text-[11px] text-zinc-500 mb-1">
                                <span>Timeline ({{ $project->duration_days }} days)</span>
                                <span class="tabular-nums">{{ $project->progress_percent }}%</span>
                            </div>
                            <div class="w-full h-1.5 rounded-full bg-zinc-100 overflow-hidden">
                                <div class="h-full bg-emerald-600 rounded-full" style="width: {{ $project->progress_percent }}%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3.5 border-t border-zinc-100 flex flex-col sm:flex-row sm:items-center gap-2">
                        @if($project->whatsapp_group_link)
                            <a href="{{ $project->whatsapp_group_link }}" target="_blank" rel="noopener"
                               class="inline-flex items-center justify-center px-3.5 py-2 min-h-[40px] rounded-md bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold transition-colors">
                                Join Group / Community
                            </a>
                        @endif
                        <a href="{{ $waHelpLink }}" target="_blank" rel="noopener"
                           class="inline-flex items-center justify-center px-3.5 py-2 min-h-[40px] rounded-md bg-white hover:bg-zinc-50 text-zinc-800 border border-zinc-300 text-xs font-medium transition-colors">
                            Need Help
                        </a>
                        <button type="button"
                                data-project="{{ json_encode($modalPayload) }}"
                                onclick="openProjectModal(JSON.parse(this.dataset.project))"
                                class="sm:ml-auto inline-flex items-center justify-center px-2 py-2 min-h-[38px] text-xs font-semibold text-emerald-700 hover:underline">
                            View Details
                        </button>
                    </div>
                </article>
            @empty
                <div class="col-span-full p-8 text-center bg-white rounded-lg border border-zinc-200">
                    <h3 class="text-base font-bold text-zinc-900">No Projects Live Right Now</h3>
                    <p class="mt-1 text-xs sm:text-sm text-zinc-600 max-w-md mx-auto">New projects and community groups will appear here as soon as they are published.</p>
                    <div class="mt-4 flex flex-col sm:flex-row justify-center gap-2">
                        <a href="{{ route('vendor.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 min-h-[44px] rounded-md bg-emerald-700 text-white text-xs font-semibold">Apply as Vendor</a>
                        <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help regarding upcoming projects on ' . $siteName) }}" target="_blank" class="inline-flex items-center justify-center px-4 py-2.5 min-h-[44px] rounded-md bg-white text-zinc-800 border border-zinc-300 text-xs font-medium">WhatsApp Us</a>
                    </div>
                </div>
            @endforelse
            <div id="noProjectsMatch" class="hidden col-span-full p-8 text-center bg-white rounded-lg border border-zinc-200">
                <p class="text-sm font-semibold text-zinc-900">No matching projects found</p>
                <p class="mt-1 text-xs text-zinc-500">Try clearing your search or selecting "All" status.</p>
            </div>
        </div>
    </div>
</section>

<div id="projectModal" role="dialog" aria-modal="true" aria-labelledby="mTitle" class="fixed inset-0 z-50 hidden bg-zinc-900/50 flex items-center justify-center p-3">
    <div class="bg-white rounded-lg max-w-lg w-full max-h-[90vh] overflow-y-auto p-5 shadow-xl border border-zinc-200">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <span id="mCategory" class="text-xs font-medium text-emerald-700"></span>
                <h3 id="mTitle" class="text-lg font-bold text-zinc-900 mt-0.5"></h3>
            </div>
            <button type="button" onclick="closeProjectModal()" aria-label="Close" class="w-8 h-8 inline-flex items-center justify-center rounded-md hover:bg-zinc-100 text-zinc-500 shrink-0">✕</button>
        </div>
        <p id="mDesc" class="mt-2.5 text-sm text-zinc-600 leading-relaxed"></p>
        <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs bg-zinc-50 p-3.5 rounded-md border border-zinc-200">
            <div><span class="text-zinc-500 block">Status</span><strong id="mStatus" class="text-zinc-900"></strong></div>
            <div><span class="text-zinc-500 block">Community</span><strong id="mCommunity" class="text-zinc-900"></strong></div>
            <div><span class="text-zinc-500 block">Start → End</span><strong id="mDates" class="text-zinc-900"></strong></div>
            <div><span class="text-zinc-500 block">Deadline</span><strong id="mDeadline" class="text-amber-800"></strong></div>
            <div class="sm:col-span-2"><span class="text-zinc-500 block">Openings</span><strong id="mPositions" class="text-zinc-900"></strong></div>
        </div>
        <div class="mt-4 flex flex-col sm:flex-row gap-2">
            <a id="mGroupLink" href="#" target="_blank" rel="noopener" class="inline-flex items-center justify-center px-4 py-2.5 min-h-[44px] rounded-md bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold">Join WhatsApp Group</a>
            <a id="mHelpLink" href="#" target="_blank" rel="noopener" class="inline-flex items-center justify-center px-4 py-2.5 min-h-[44px] rounded-md bg-white hover:bg-zinc-50 text-zinc-800 border border-zinc-300 text-xs font-medium">Need Help</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let activeFilter = 'all';
    const filterBtns = document.querySelectorAll('.filter-btn');
    const searchInput = document.getElementById('projectSearch');
    const projectCards = document.querySelectorAll('.project-card');

    function applyProjectFilters() {
        const term = (searchInput?.value || '').toLowerCase().trim();
        let visibleCount = 0;
        projectCards.forEach(card => {
            const statusMatch = activeFilter === 'all' || card.dataset.status === activeFilter;
            const textMatch = term === '' || card.dataset.title.includes(term);
            const show = statusMatch && textMatch;
            card.classList.toggle('hidden', !show);
            if (show) visibleCount++;
        });
        const emptyNotice = document.getElementById('noProjectsMatch');
        if (emptyNotice && projectCards.length > 0) {
            emptyNotice.classList.toggle('hidden', visibleCount > 0);
        }
    }

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            activeFilter = btn.dataset.filter;
            filterBtns.forEach(b => {
                const isActive = b === btn;
                b.classList.toggle('bg-zinc-900', isActive);
                b.classList.toggle('text-white', isActive);
                b.classList.toggle('border-zinc-900', isActive);
                b.classList.toggle('bg-white', !isActive);
                b.classList.toggle('text-zinc-600', !isActive);
                b.classList.toggle('border-zinc-200', !isActive);
            });
            applyProjectFilters();
        });
    });
    searchInput?.addEventListener('input', applyProjectFilters);

    function openProjectModal(data) {
        document.getElementById('mCategory').textContent = data.category;
        document.getElementById('mTitle').textContent = data.title;
        document.getElementById('mDesc').textContent = data.description;
        document.getElementById('mStatus').textContent = data.status;
        document.getElementById('mCommunity').textContent = data.community;
        document.getElementById('mDates').textContent = data.start + ' → ' + data.end;
        document.getElementById('mDeadline').textContent = data.deadline + ' (' + data.days_left + ' days left)';
        document.getElementById('mPositions').textContent = data.positions;
        const grp = document.getElementById('mGroupLink');
        if (data.group_link) { grp.href = data.group_link; grp.classList.remove('hidden'); }
        else { grp.classList.add('hidden'); }
        document.getElementById('mHelpLink').href = data.help_link;
        document.getElementById('projectModal').classList.remove('hidden');
    }
    function closeProjectModal() { document.getElementById('projectModal').classList.add('hidden'); }
    document.getElementById('projectModal')?.addEventListener('click', (e) => {
        if (e.target.id === 'projectModal') closeProjectModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeProjectModal();
    });
</script>
@endpush
