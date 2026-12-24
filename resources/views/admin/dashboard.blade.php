<!DOCTYPE html>
<html lang="en" class="scroll-smooth overflow-x-hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel — {{ $settings['site_name'] ?? 'Test Web' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        html, body { font-family: 'Inter', system-ui, sans-serif; overflow-x: hidden; max-width: 100%; }
        h1, h2, h3 { font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif; }
    </style>
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased">

    {{-- Top Bar --}}
    <header class="sticky top-0 z-40 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-2 sm:gap-4">
            <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                <img src="{{ route('media.show', ['filename' => $settings['logo_file'] ?? 'l.jfif']) }}" alt="Logo" class="w-9 h-9 sm:w-10 sm:h-10 rounded-lg object-cover border border-slate-200 shrink-0">
                <div class="min-w-0">
                    <h1 class="text-sm sm:text-base font-bold text-slate-900 truncate">Admin Control Center</h1>
                    <p class="text-[11px] text-emerald-700 font-semibold truncate">{{ $settings['site_name'] ?? 'Test Web' }} • Full Management Access</p>
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('home') }}" target="_blank" class="px-3 py-2 min-h-[38px] inline-flex items-center rounded-lg bg-slate-50 hover:bg-slate-100 text-slate-800 border border-slate-200 text-xs font-semibold">
                    Live Site ↗
                </a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-3 py-2 min-h-[38px] rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">
                        Logout
                    </button>
                </form>
            </div>
        </div>
        <div class="bg-slate-900 text-slate-300 text-xs font-medium overflow-x-auto">
            <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-2.5 flex items-center gap-5 whitespace-nowrap">
                <a href="#overview" class="hover:text-white">Overview</a>
                <a href="#projects" class="hover:text-white">Projects &amp; Groups</a>
                <a href="#tasks" class="hover:text-white">Upcoming Tasks</a>
                <a href="#subscribers" class="text-amber-300 hover:text-amber-200">Subscribers ({{ $stats['subscribers'] }})</a>
                <a href="#queries" class="hover:text-white">Queries ({{ $stats['queries_pending'] }} Pending)</a>
                <a href="#team" class="hover:text-white">Team &amp; Trusted</a>
                <a href="#feedbacks" class="hover:text-white">Feedback</a>
                <a href="#vendors" class="hover:text-white">Vendors ({{ $stats['vendors_pending'] }} Pending)</a>
                <a href="#settings" class="hover:text-white">Web Settings</a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6 sm:space-y-8">

        @if(session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-950 text-sm font-semibold">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Overview Metrics --}}
        <section id="overview" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-px bg-slate-200 rounded-xl overflow-hidden border border-slate-200">
            <div class="bg-white p-4 sm:p-5">
                <p class="text-xs font-medium text-slate-500">Projects</p>
                <p class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1 tabular-nums">{{ $stats['projects'] }}</p>
            </div>
            <div class="bg-white p-4 sm:p-5">
                <p class="text-xs font-medium text-slate-500">Upcoming Tasks</p>
                <p class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1 tabular-nums">{{ $stats['tasks'] }}</p>
            </div>
            <div class="bg-white p-4 sm:p-5">
                <p class="text-xs font-medium text-slate-500">Subscribers</p>
                <p class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1 tabular-nums">{{ $stats['subscribers'] }}</p>
            </div>
            <div class="bg-white p-4 sm:p-5">
                <p class="text-xs font-medium text-slate-500">Queries</p>
                <p class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1 tabular-nums">{{ $stats['queries_resolved'] }}</p>
                <p class="text-[11px] text-amber-700 font-medium">{{ $stats['queries_pending'] }} pending</p>
            </div>
            <div class="bg-white p-4 sm:p-5 col-span-2 sm:col-span-1">
                <p class="text-xs font-medium text-slate-500">Vendors</p>
                <p class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1 tabular-nums">{{ $stats['vendors_total'] }}</p>
                <p class="text-[11px] text-amber-700 font-medium">{{ $stats['vendors_pending'] }} pending</p>
            </div>
        </section>

        {{-- 1. Projects & WhatsApp Group Links --}}
        <section id="projects" class="bg-white rounded-xl border border-slate-200 p-4 sm:p-6">
            <h2 class="text-lg sm:text-xl font-bold text-slate-900">1. Manage Projects &amp; WhatsApp Group Links</h2>
            <p class="text-xs text-slate-500 mb-5">Create projects with start/end/deadline dates and WhatsApp community group links.</p>

            <form action="{{ route('admin.projects.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 bg-slate-50 p-4 rounded-lg border border-slate-200 mb-6">
                @csrf
                <input type="text" name="title" required placeholder="Project Title *" class="px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 bg-white text-sm lg:col-span-2">
                <input type="text" name="category" required placeholder="Category (e.g. Data QA) *" class="px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 bg-white text-sm">
                <select name="status" class="px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 bg-white text-sm">
                    <option value="available">Available</option>
                    <option value="upcoming">Upcoming</option>
                    <option value="in_progress">In Progress</option>
                    <option value="completed">Completed</option>
                </select>
                <div>
                    <label class="text-[11px] font-semibold text-slate-600 block mb-1">Start Date *</label>
                    <input type="date" name="start_date" required class="w-full px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 bg-white text-sm">
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-slate-600 block mb-1">End Date *</label>
                    <input type="date" name="end_date" required class="w-full px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 bg-white text-sm">
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-slate-600 block mb-1">Deadline *</label>
                    <input type="date" name="deadline" required class="w-full px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 bg-white text-sm">
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-slate-600 block mb-1">Openings Info</label>
                    <input type="text" name="positions_info" placeholder="e.g. 50 Contributors" class="w-full px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 bg-white text-sm">
                </div>
                <input type="url" name="whatsapp_group_link" placeholder="WhatsApp Group Link (https://chat.whatsapp.com/...)" class="px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 bg-white text-sm lg:col-span-2">
                <input type="text" name="community_name" placeholder="Community Name" class="px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 bg-white text-sm lg:col-span-2">
                <textarea name="description" rows="2" required placeholder="Project Description *" class="px-3 py-2 rounded-lg border border-slate-300 bg-white text-sm sm:col-span-2 lg:col-span-3"></textarea>
                <button type="submit" class="px-4 py-2 min-h-[42px] rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm">+ Add Project</button>
            </form>

            <div class="space-y-3">
                @forelse($projects as $p)
                    <div class="p-4 rounded-lg border border-slate-200 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="space-y-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200 uppercase">{{ str_replace('_', ' ', $p->status) }}</span>
                                <strong class="text-sm text-slate-900">{{ $p->title }}</strong>
                            </div>
                            <p class="text-xs text-slate-500">
                                Start: {{ $p->start_date->format('d M Y') }} | End: {{ $p->end_date->format('d M Y') }} | Deadline: {{ $p->deadline->format('d M Y') }} ({{ $p->days_left }}d left)
                            </p>
                            @if($p->whatsapp_group_link)
                                <p class="text-xs text-emerald-700 truncate">Group: {{ $p->whatsapp_group_link }}</p>
                            @endif
                        </div>
                        <form action="{{ route('admin.projects.delete', $p) }}" method="POST" onsubmit="return confirm('Delete this project?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 min-h-[36px] rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold">Delete</button>
                        </form>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No projects added yet.</p>
                @endforelse
            </div>
        </section>

        {{-- 2. Upcoming Tasks --}}
        <section id="tasks" class="bg-white rounded-xl border border-slate-200 p-4 sm:p-6">
            <h2 class="text-lg sm:text-xl font-bold text-slate-900 mb-4">2. Upcoming Tasks</h2>
            <form action="{{ route('admin.tasks.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 bg-slate-50 p-4 rounded-lg border border-slate-200 mb-5">
                @csrf
                <input type="text" name="title" required placeholder="Task Title *" class="px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 bg-white text-sm lg:col-span-2">
                <select name="project_id" class="px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 bg-white text-sm">
                    <option value="">Standalone Task</option>
                    @foreach($projects as $p)
                        <option value="{{ $p->id }}">{{ $p->title }}</option>
                    @endforeach
                </select>
                <input type="date" name="due_date" class="px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 bg-white text-sm">
                <select name="priority" class="px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 bg-white text-sm">
                    <option value="medium">Medium Priority</option>
                    <option value="high">High Priority</option>
                    <option value="low">Low Priority</option>
                </select>
                <input type="text" name="description" placeholder="Short description..." class="px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 bg-white text-sm sm:col-span-2 lg:col-span-3">
                <select name="status" class="px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 bg-white text-sm">
                    <option value="upcoming">Upcoming</option>
                    <option value="in_progress">In Progress</option>
                    <option value="completed">Completed</option>
                </select>
                <button type="submit" class="px-4 py-2 min-h-[42px] rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm">+ Add Task</button>
            </form>

            <div class="space-y-2.5">
                @forelse($tasks as $t)
                    <div class="p-3.5 rounded-lg border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="min-w-0">
                            <strong class="text-sm text-slate-900">{{ $t->title }}</strong>
                            <span class="text-xs text-slate-500 block sm:inline sm:ml-2">({{ $t->project->title ?? 'General' }} • {{ $t->due_date ? $t->due_date->format('d M Y') : 'Flexible' }})</span>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <form action="{{ route('admin.tasks.update', $t) }}" method="POST" class="flex flex-wrap items-center gap-1.5">
                                @csrf @method('PUT')
                                <select name="priority" class="px-2 py-1.5 rounded border border-slate-300 text-xs bg-white">
                                    @foreach(['low','medium','high'] as $pr)
                                        <option value="{{ $pr }}" @selected($t->priority === $pr)>{{ ucfirst($pr) }}</option>
                                    @endforeach
                                </select>
                                <select name="status" class="px-2 py-1.5 rounded border border-slate-300 text-xs bg-white">
                                    @foreach(['upcoming','in_progress','completed'] as $st)
                                        <option value="{{ $st }}" @selected($t->status === $st)>{{ str_replace('_', ' ', ucfirst($st)) }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="px-2.5 py-1.5 rounded bg-emerald-700 text-white text-xs font-semibold">Save</button>
                            </form>
                            <form action="{{ route('admin.tasks.delete', $t) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-2.5 py-1.5 rounded bg-rose-50 text-rose-700 text-xs font-semibold">Del</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No upcoming tasks yet.</p>
                @endforelse
            </div>
        </section>

        {{-- 3. Subscribers --}}
        <section id="subscribers" class="bg-white rounded-xl border border-slate-200 p-4 sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-lg sm:text-xl font-bold text-slate-900">3. Update Subscribers (Email &amp; Mobile)</h2>
                    <p class="text-xs text-slate-500">Users who subscribed for upcoming project &amp; task alerts.</p>
                </div>
                <a href="{{ route('admin.subscribers.export') }}" class="px-4 py-2 min-h-[38px] inline-flex items-center rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">
                    Export CSV ↓
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs min-w-[540px]">
                    <thead class="bg-slate-100 text-slate-700 uppercase">
                        <tr>
                            <th class="p-3 rounded-l-lg">Email</th>
                            <th class="p-3">Mobile / WhatsApp</th>
                            <th class="p-3">Subscribed On</th>
                            <th class="p-3 rounded-r-lg text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($subscribers as $sub)
                            <tr>
                                <td class="p-3 font-semibold text-slate-900">{{ $sub->email }}</td>
                                <td class="p-3 font-semibold text-emerald-700">{{ $sub->mobile }}</td>
                                <td class="p-3 text-slate-500">{{ $sub->created_at->format('d M Y, h:i A') }}</td>
                                <td class="p-3 text-right space-x-2">
                                    <a href="https://wa.me/{{ preg_replace('/\D+/', '', $sub->mobile) }}" target="_blank" class="px-2.5 py-1 rounded bg-emerald-50 text-emerald-800 font-semibold">WhatsApp</a>
                                    <form action="{{ route('admin.subscribers.delete', $sub) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded bg-rose-50 text-rose-700 font-semibold">Del</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="p-4 text-center text-slate-500">No subscribers yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- 4. Queries --}}
        <section id="queries" class="bg-white rounded-xl border border-slate-200 p-4 sm:p-6">
            <h2 class="text-lg sm:text-xl font-bold text-slate-900 mb-4">4. User Queries — Answer &amp; Resolve</h2>
            <div class="space-y-4">
                @forelse($queries as $q)
                    <div class="p-4 rounded-lg border border-slate-200 bg-slate-50/60">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                            <div class="text-xs">
                                <strong class="text-slate-900 text-sm">{{ $q->name }}</strong>
                                <span class="text-slate-500 ml-1">({{ $q->contact }}) • {{ $q->project_name }}</span>
                            </div>
                            <span class="px-2.5 py-0.5 rounded text-[10px] font-semibold uppercase bg-emerald-50 text-emerald-800 border border-emerald-200">{{ $q->status }}</span>
                        </div>
                        <p class="text-sm font-semibold text-slate-800 mb-3">{{ $q->question }}</p>

                        <form action="{{ route('admin.queries.answer', $q) }}" method="POST" class="flex flex-col sm:flex-row gap-2 items-stretch sm:items-center">
                            @csrf @method('PUT')
                            <input type="text" name="admin_answer" value="{{ $q->admin_answer }}" placeholder="Write admin answer here..."
                                   class="flex-1 min-w-0 px-3 py-2 min-h-[40px] rounded-lg border border-slate-300 bg-white text-sm">
                            <select name="status" class="px-3 py-2 min-h-[40px] rounded-lg border border-slate-300 bg-white text-xs font-semibold">
                                <option value="pending" @selected($q->status === 'pending')>Pending</option>
                                <option value="answered" @selected($q->status === 'answered')>Answered</option>
                                <option value="resolved" @selected($q->status === 'resolved')>Resolved</option>
                            </select>
                            <label class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 px-2">
                                <input type="checkbox" name="is_public" value="1" @checked($q->is_public)> Public
                            </label>
                            <button type="submit" class="px-4 py-2 min-h-[40px] rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold">Save Answer</button>
                        </form>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No queries yet.</p>
                @endforelse
            </div>
        </section>

        {{-- 5. Team --}}
        <section id="team" class="bg-white rounded-xl border border-slate-200 p-4 sm:p-6">
            <h2 class="text-lg sm:text-xl font-bold text-slate-900 mb-1">5. Our Team &amp; Trusted Team Slideshow</h2>
            <p class="text-xs text-slate-500 mb-4">Upload a photo OR pick an image filename placed in the <code>Img/</code> folder.</p>

            <form action="{{ route('admin.team.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 bg-slate-50 p-4 rounded-lg border border-slate-200 mb-5">
                @csrf
                <input type="text" name="name" required placeholder="Member / Partner Name *" class="px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 bg-white text-sm">
                <input type="text" name="role" required placeholder="Role / Subtitle *" class="px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 bg-white text-sm">
                <select name="type" class="px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 bg-white text-sm">
                    <option value="our_team">Our Team</option>
                    <option value="trusted_team">Our Trusted Team (Slideshow)</option>
                </select>
                <select name="image_name" class="px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 bg-white text-sm">
                    <option value="">-- Pick from Img/ folder (optional) --</option>
                    @foreach($availableImages as $img)
                        <option value="{{ $img }}">{{ $img }}</option>
                    @endforeach
                </select>
                <input type="text" name="bio" placeholder="Short bio / specialty" class="px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 bg-white text-sm lg:col-span-2">
                <input type="file" name="image_file" accept="image/*" class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs">
                <button type="submit" class="px-4 py-2 min-h-[42px] rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm">+ Add Member</button>
            </form>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @forelse($teamMembers as $tm)
                    <div class="p-3.5 rounded-lg border border-slate-200 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            @if($tm->image_url)
                                <img src="{{ $tm->image_url }}" class="w-10 h-10 rounded-full object-cover border border-slate-200 shrink-0">
                            @else
                                <div class="w-10 h-10 rounded-full bg-slate-800 text-white text-xs font-bold flex items-center justify-center shrink-0">{{ strtoupper(substr($tm->name, 0, 2)) }}</div>
                            @endif
                            <div class="min-w-0">
                                <strong class="text-sm text-slate-900 block truncate">{{ $tm->name }}</strong>
                                <span class="text-[11px] text-emerald-700 font-semibold block truncate">{{ $tm->type === 'trusted_team' ? 'Trusted Slideshow' : 'Our Team' }} • {{ $tm->role }}</span>
                            </div>
                        </div>
                        <form action="{{ route('admin.team.delete', $tm) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-2.5 py-1 rounded bg-rose-50 text-rose-700 text-xs font-semibold">Del</button>
                        </form>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No team members added yet.</p>
                @endforelse
            </div>
        </section>

        {{-- 6. Feedback --}}
        <section id="feedbacks" class="bg-white rounded-xl border border-slate-200 p-4 sm:p-6">
            <h2 class="text-lg sm:text-xl font-bold text-slate-900 mb-4">6. User Feedback</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @forelse($feedbacks as $fb)
                    <div class="p-4 rounded-lg border border-slate-200 flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <strong class="text-sm text-slate-900">{{ $fb->name }}</strong>
                            <span class="text-xs text-amber-500 ml-1">{{ str_repeat('★', $fb->rating) }}</span>
                            <p class="text-xs text-slate-600 mt-1">{{ $fb->message }}</p>
                        </div>
                        <div class="flex gap-1.5 shrink-0">
                            <form action="{{ route('admin.feedbacks.toggle', $fb) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-2.5 py-1 rounded bg-emerald-50 text-emerald-800 text-xs font-semibold">{{ $fb->is_approved ? 'Visible' : 'Hidden' }}</button>
                            </form>
                            <form action="{{ route('admin.feedbacks.delete', $fb) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-2.5 py-1 rounded bg-rose-50 text-rose-700 text-xs font-semibold">Del</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No feedback submitted yet.</p>
                @endforelse
            </div>
        </section>

        {{-- 7. Vendors --}}
        <section id="vendors" class="bg-white rounded-xl border border-slate-200 p-4 sm:p-6">
            <h2 class="text-lg sm:text-xl font-bold text-slate-900 mb-4">7. Vendor Applications</h2>
            <div class="space-y-3">
                @forelse($vendors as $v)
                    <div class="p-4 rounded-lg border border-slate-200 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="space-y-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <strong class="text-sm text-slate-900">{{ $v->name }}</strong>
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold uppercase bg-amber-50 text-amber-800 border border-amber-200">{{ $v->status }}</span>
                                <span class="text-xs text-slate-500">Team: {{ $v->team_size }} • Exp: {{ $v->experience }}</span>
                            </div>
                            <p class="text-xs text-slate-600 break-words">Email: {{ $v->email }} | WhatsApp: {{ $v->whatsapp }} | Skills: {{ $v->skills ?: 'N/A' }}</p>
                            @if($v->message)<p class="text-xs text-slate-500 italic">"{{ $v->message }}"</p>@endif
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <form action="{{ route('admin.vendors.update', $v) }}" method="POST" class="flex flex-wrap items-center gap-2">
                                @csrf @method('PUT')
                                <select name="status" class="px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs font-semibold bg-white">
                                    @foreach(['pending','approved','rejected'] as $st)
                                        <option value="{{ $st }}" @selected($v->status === $st)>{{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                                <input type="text" name="admin_note" value="{{ $v->admin_note }}" placeholder="Admin note..." class="px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs">
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-700 text-white text-xs font-semibold">Update</button>
                            </form>
                            <a href="https://wa.me/{{ preg_replace('/\D+/', '', $v->whatsapp) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-slate-50 text-slate-800 border border-slate-200 text-xs font-semibold">WhatsApp</a>
                            <form action="{{ route('admin.vendors.delete', $v) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 text-xs font-semibold">Del</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No vendor applications yet.</p>
                @endforelse
            </div>
        </section>

        {{-- 8. Settings --}}
        <section id="settings" class="bg-white rounded-xl border border-slate-200 p-4 sm:p-6">
            <h2 class="text-lg sm:text-xl font-bold text-slate-900 mb-1">8. Website Updates &amp; Global Settings</h2>
            <p class="text-xs text-slate-500 mb-5">Update running headline ticker, hero slideshow text, WhatsApp number, Instagram handle, support mail, and footer.</p>

            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Website Name</label>
                    <input type="text" name="site_name" value="{{ $settings['site_name'] ?? 'Test Web' }}" class="w-full px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Brand Subtitle</label>
                    <input type="text" name="brand_subtitle" value="{{ $settings['brand_subtitle'] ?? '' }}" class="w-full px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Top Running Headline Ticker</label>
                    <input type="text" name="ticker_text" value="{{ $settings['ticker_text'] ?? '' }}" class="w-full px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">WhatsApp Help Number</label>
                    <input type="text" name="whatsapp_number" value="{{ $settings['whatsapp_number'] ?? '8228847398' }}" class="w-full px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Instagram Handle</label>
                    <input type="text" name="instagram_handle" value="{{ $settings['instagram_handle'] ?? 'remotegharai' }}" class="w-full px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Support Email</label>
                    <input type="text" name="support_email" value="{{ $settings['support_email'] ?? 'mdsarfraz.remoteghar.com' }}" class="w-full px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Footer Text</label>
                    <input type="text" name="footer_text" value="{{ $settings['footer_text'] ?? 'Testing Website 2026 • India' }}" class="w-full px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Testing Notice Banner</label>
                    <input type="text" name="testing_notice" value="{{ $settings['testing_notice'] ?? '' }}" class="w-full px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Hero Slide 1 Title</label>
                    <input type="text" name="hero_slide_1_title" value="{{ $settings['hero_slide_1_title'] ?? '' }}" class="w-full px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Hero Slide 2 Title</label>
                    <input type="text" name="hero_slide_2_title" value="{{ $settings['hero_slide_2_title'] ?? '' }}" class="w-full px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Google Sheet Web App URL (Apps Script Webhook)</label>
                    <input type="url" name="google_sheet_webhook_url" value="{{ $settings['google_sheet_webhook_url'] ?? '' }}" placeholder="https://script.google.com/macros/s/.../exec" class="w-full px-3 py-2 min-h-[42px] rounded-lg border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Upload New Logo (optional)</label>
                    <input type="file" name="logo_upload" accept="image/*" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-xs">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full sm:w-auto px-6 py-2.5 min-h-[44px] rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm">
                        Save All Website Updates
                    </button>
                </div>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Google Sheet Full Database Sync</h3>
                    <p class="text-xs text-slate-500">Push all 8 tables (Projects, Tasks, Team, Vendors, Queries, Feedbacks, Subscribers, Settings) to your Google Sheet.</p>
                </div>
                <form action="{{ route('admin.sync.sheet') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-5 py-2.5 min-h-[42px] rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs">
                        Sync Full DB to Google Sheet ↻
                    </button>
                </form>
            </div>
        </section>

    </main>
</body>
</html>
