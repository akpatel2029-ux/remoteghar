@extends('layouts.app')

@section('title', 'Available Projects — ' . ($settings['site_name'] ?? 'Test Web'))

@section('content')
@php
    $siteName = $settings['site_name'] ?? 'Test Web';
    $whatsappNum = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '8228847398');
    $waPrefix = strlen($whatsappNum) === 10 ? '91' . $whatsappNum : $whatsappNum;
@endphp

<section class="bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-7 sm:py-9">
        <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Projects &amp; Communities</p>
        <h1 class="mt-1.5 text-2xl sm:text-3xl font-bold text-slate-900">Available Projects</h1>
        <p class="mt-2 text-sm sm:text-base text-slate-600 max-w-2xl">
            Track start dates, end dates, deadlines, days remaining, and join project WhatsApp groups directly.
        </p>
    </div>
</section>

<section class="py-6 sm:py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-6">
            <input id="projectSearch" type="text" placeholder="Search projects..."
                   class="w-full md:w-72 px-3.5 py-2.5 min-h-[44px] rounded-lg border border-slate-300 bg-white text-base sm:text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
            <div class="flex flex-wrap gap-1.5" id="projectFilters">
                @foreach(['all' => 'All', 'available' => 'Available', 'in_progress' => 'In Progress', 'upcoming' => 'Upcoming', 'completed' => 'Completed'] as $key => $label)
                    <button type="button" data-filter="{{ $key }}"
                            class="filter-btn px-3.5 py-2 min-h-[40px] rounded-lg text-xs font-semibold border transition-colors {{ $key === 'all' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50 hover:text-slate-900' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6" id="projectsGrid">
            @forelse($projects as $project)
                @php
                    $statusStyles = [
                        'available' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                        'in_progress' => 'bg-sky-50 text-sky-800 border-sky-200',
                        'upcoming' => 'bg-amber-50 text-amber-800 border-amber-200',
                        'completed' => 'bg-slate-100 text-slate-700 border-slate-200',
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
                <article class="project-card bg-white rounded-xl border border-slate-200 hover:border-slate-300 transition-colors p-5 sm:p-6 flex flex-col justify-between min-w-0"
                         data-status="{{ $project->status }}"
                         data-title="{{ strtolower($project->title . ' ' . $project->category . ' ' . $project->description) }}">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                            <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold border {{ $badgeClass }}">
                                {{ strtoupper(str_replace('_', ' ', $project->status)) }}
                            </span>
                            <span class="text-xs font-medium text-slate-500">{{ $project->category }}</span>
                        </div>
                        <h2 class="text-lg sm:text-xl font-bold text-slate-900">{{ $project->title }}</h2>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $project->description }}</p>

                        <div class="mt-5 grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs">
                            <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200/70">
                                <span class="text-slate-500 block text-[11px]">Start Date</span>
                                <strong class="text-slate-900 font-semibold">{{ $project->start_date->format('d M Y') }}</strong>
                            </div>
                            <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200/70">
                                <span class="text-slate-500 block text-[11px]">End Date</span>
                                <strong class="text-slate-900 font-semibold">{{ $project->end_date->format('d M Y') }}</strong>
                            </div>
                            <div class="p-2.5 rounded-lg bg-amber-50/70 border border-amber-200/70">
                                <span class="text-amber-800 block text-[11px]">Deadline</span>
                                <strong class="text-amber-950 font-semibold">{{ $project->deadline->format('d M Y') }}</strong>
                            </div>
                            <div class="p-2.5 rounded-lg bg-emerald-50/70 border border-emerald-200/70">
                                <span class="text-emerald-800 block text-[11px]">Time Left</span>
                                <strong class="text-emerald-950 font-semibold">
                                    @if($project->days_until_start > 0)
                                        Starts in {{ $project->days_until_start }}d
                                    @elseif($project->days_left > 0)
                                        {{ $project->days_left }} Days Left
                                    @else
                                        Due / Closed
                                    @endif
                                </strong>
                            </div>
                        </div>

                        <div class="mt-4">
                            <div class="flex justify-between text-[11px] font-medium text-slate-500 mb-1.5">
                                <span>Timeline Progress ({{ $project->duration_days }} days)</span>
                                <span class="tabular-nums">{{ $project->progress_percent }}%</span>
                            </div>
                            <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full bg-emerald-600 rounded-full" style="width: {{ $project->progress_percent }}%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2">
                        @if($project->whatsapp_group_link)
                            <a href="{{ $project->whatsapp_group_link }}" target="_blank" rel="noopener"
                               class="inline-flex items-center justify-center px-4 py-2.5 min-h-[40px] rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold transition-colors">
                                Join Group / Community
                            </a>
                        @endif
                        <a href="{{ $waHelpLink }}" target="_blank" rel="noopener"
                           class="inline-flex items-center justify-center px-4 py-2.5 min-h-[40px] rounded-lg bg-white hover:bg-slate-50 text-slate-800 border border-slate-300 text-xs font-semibold transition-colors">
                            Need Help (WhatsApp)
                        </a>
                        <button type="button"
                                data-project="{{ json_encode($modalPayload) }}"
                                onclick="openProjectModal(JSON.parse(this.dataset.project))"
                                class="sm:ml-auto inline-flex items-center justify-center px-3 py-2 min-h-[40px] text-xs font-semibold text-emerald-700 hover:text-emerald-800 hover:underline">
                            Details →
                        </button>
                    </div>
                </article>
            @empty
                <div class="col-span-full p-8 sm:p-12 text-center bg-white rounded-xl border border-slate-200">
                    <h3 class="text-lg font-bold text-slate-900">No Projects Live Right Now</h3>
                    <p class="mt-1.5 text-sm text-slate-600 max-w-md mx-auto">New projects and community groups will appear here as soon as they are published. Meanwhile, you can apply as a vendor or reach us on WhatsApp.</p>
                    <div class="mt-5 flex flex-col sm:flex-row justify-center gap-2.5">
                        <a href="{{ route('vendor.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 min-h-[44px] rounded-lg bg-emerald-700 text-white text-xs font-semibold">Apply as Vendor</a>
                        <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help regarding upcoming projects on ' . $siteName) }}" target="_blank" class="inline-flex items-center justify-center px-4 py-2.5 min-h-[44px] rounded-lg bg-white text-slate-800 border border-slate-300 text-xs font-semibold">WhatsApp Us</a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<div id="projectModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 flex items-center justify-center p-3 sm:p-4">
    <div class="bg-white rounded-xl max-w-lg w-full max-h-[90vh] overflow-y-auto p-5 sm:p-6 shadow-xl border border-slate-200">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <span id="mCategory" class="text-xs font-semibold uppercase tracking-wider text-emerald-700"></span>
                <h3 id="mTitle" class="text-lg sm:text-xl font-bold text-slate-900 mt-1"></h3>
            </div>
            <button type="button" onclick="closeProjectModal()" aria-label="Close modal" class="w-9 h-9 inline-flex items-center justify-center rounded-lg hover:bg-slate-100 text-slate-500 shrink-0">✕</button>
        </div>
        <p id="mDesc" class="mt-3 text-sm text-slate-600 leading-relaxed"></p>
        <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs bg-slate-50 p-4 rounded-lg border border-slate-200">
            <div><span class="text-slate-500 block">Status</span><strong id="mStatus" class="text-slate-900"></strong></div>
            <div><span class="text-slate-500 block">Community</span><strong id="mCommunity" class="text-slate-900"></strong></div>
            <div><span class="text-slate-500 block">Start → End</span><strong id="mDates" class="text-slate-900"></strong></div>
            <div><span class="text-slate-500 block">Deadline</span><strong id="mDeadline" class="text-amber-800"></strong></div>
            <div class="sm:col-span-2"><span class="text-slate-500 block">Openings</span><strong id="mPositions" class="text-slate-900"></strong></div>
        </div>
        <div class="mt-5 flex flex-col sm:flex-row gap-2.5">
            <a id="mGroupLink" href="#" target="_blank" rel="noopener" class="inline-flex items-center justify-center px-4 py-2.5 min-h-[44px] rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold">Join WhatsApp Group</a>
            <a id="mHelpLink" href="#" target="_blank" rel="noopener" class="inline-flex items-center justify-center px-4 py-2.5 min-h-[44px] rounded-lg bg-white hover:bg-slate-50 text-slate-800 border border-slate-300 text-xs font-semibold">Need Help</a>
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
        projectCards.forEach(card => {
            const statusMatch = activeFilter === 'all' || card.dataset.status === activeFilter;
            const textMatch = term === '' || card.dataset.title.includes(term);
            card.classList.toggle('hidden', !(statusMatch && textMatch));
        });
    }

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            activeFilter = btn.dataset.filter;
            filterBtns.forEach(b => {
                const isActive = b === btn;
                b.classList.toggle('bg-slate-900', isActive);
                b.classList.toggle('text-white', isActive);
                b.classList.toggle('border-slate-900', isActive);
                b.classList.toggle('bg-white', !isActive);
                b.classList.toggle('text-slate-600', !isActive);
                b.classList.toggle('border-slate-200', !isActive);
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
</script>
@endpush
