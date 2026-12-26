@extends('layouts.app')

@section('title', 'Admin Dashboard — Remote Ghar AI')

@section('content')
<section class="pt-28 sm:pt-32 pb-20 px-4 sm:px-6 max-w-[1280px] mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-white/10">
        <div>
            <p class="rg-eyebrow mb-1">[ ADMIN CONTROL CENTER ]</p>
            <h1 class="font-mono font-bold text-2xl sm:text-3xl text-white">Remote Ghar AI Control Center</h1>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ $sheetUrl ?? 'https://docs.google.com/spreadsheets/d/1jUkiKyINuN46-TPYocTNsvK6bgl_UeSwJmNBLFxKTCQ/edit' }}"
               target="_blank" rel="noopener"
               class="rg-pill-btn px-4 py-2 text-xs bg-[#fe5015] hover:bg-[#e5450e] text-white">
                Open Google Sheet ↗
            </a>
            <form method="POST" action="{{ route('admin.sheets.sync') }}">
                @csrf
                <button type="submit" class="rg-pill-btn px-4 py-2 text-xs bg-emerald-600 hover:bg-emerald-500 text-white">
                    Sync to Sheet
                </button>
            </form>
            <form method="POST" action="{{ route('admin.sheets.restore') }}">
                @csrf
                <button type="submit" class="rg-pill-btn px-4 py-2 text-xs border border-emerald-400/50 text-emerald-300 hover:bg-emerald-600/20">
                    Restore from Sheet
                </button>
            </form>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="rg-pill-btn px-5 py-2 text-xs border border-white/20 text-white hover:border-[#fe5015]">Logout</button>
            </form>
        </div>
    </div>

    {{-- Analytics KPI Grid --}}
    <div class="grid grid-cols-2 md:grid-cols-6 gap-3 mt-6">
        <div class="rounded-2xl border border-white/10 bg-[#13132b] p-4">
            <div class="font-mono text-[10px] uppercase text-[#f5f3ef]/55">Projects</div>
            <div class="mt-1 font-mono text-2xl font-bold text-white">{{ $stats['projects'] }}</div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-[#13132b] p-4">
            <div class="font-mono text-[10px] uppercase text-[#f5f3ef]/55">Pending Vendors</div>
            <div class="mt-1 font-mono text-2xl font-bold text-[#fe5015]">{{ $stats['vendors_pending'] }}</div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-[#13132b] p-4">
            <div class="font-mono text-[10px] uppercase text-[#f5f3ef]/55">Team Members</div>
            <div class="mt-1 font-mono text-2xl font-bold text-white">{{ $teamMembers->count() }}</div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-[#13132b] p-4">
            <div class="font-mono text-[10px] uppercase text-[#f5f3ef]/55">Pending Tickets</div>
            <div class="mt-1 font-mono text-2xl font-bold text-amber-300">{{ $stats['queries_pending'] }}</div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-[#13132b] p-4">
            <div class="font-mono text-[10px] uppercase text-[#f5f3ef]/55">Trainers / QA</div>
            <div class="mt-1 font-mono text-2xl font-bold text-emerald-400">{{ $stats['trainers'] }} / {{ $stats['pending_reviews'] }}</div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-[#13132b] p-4">
            <div class="font-mono text-[10px] uppercase text-[#f5f3ef]/55">Mail Pass / Fail</div>
            <div class="mt-1 font-mono text-2xl font-bold">
                <span class="text-emerald-400">{{ $mailStats['passed'] ?? 0 }}</span>
                <span class="text-[#f5f3ef]/35 text-lg">/</span>
                <span class="text-rose-400">{{ $mailStats['failed'] ?? 0 }}</span>
            </div>
            <div class="text-[10px] text-[#f5f3ef]/50 mt-0.5">Total: {{ $mailStats['total'] ?? 0 }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mt-8">
        {{-- Left Column: Vendors, Certificates, Live Chat / Inquiries, Projects List --}}
        <div class="lg:col-span-7 space-y-6">
            {{-- Certificate Applications (Approve & Send Email with Attachment) --}}
            <div class="rounded-2xl border border-white/15 bg-[#13132b] p-6">
                <h2 class="font-mono font-bold text-lg text-white mb-4">Certificate Applications</h2>
                @forelse($certifications as $cert)
                    <div class="mb-3 last:mb-0 rounded-xl border border-white/10 bg-[#0f0f24]/85 p-4 text-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <strong class="text-white text-sm">{{ $cert->applicant_name ?? ($cert->user->name ?? 'Candidate') }}</strong>
                            <span class="font-mono text-[10px] uppercase px-2.5 py-0.5 rounded-full {{ $cert->status === 'passed' ? 'bg-emerald-500/20 text-emerald-300' : ($cert->status === 'failed' ? 'bg-rose-500/20 text-rose-300' : 'bg-amber-500/20 text-amber-300') }}">
                                {{ $cert->status === 'passed' ? 'Approved' : ucfirst($cert->status) }}
                            </span>
                        </div>
                        <div class="text-[#f5f3ef]/70 mt-1">
                            Email: {{ $cert->applicant_email ?? ($cert->user->email ?? 'N/A') }} · Track: <strong class="text-white">{{ $cert->language }}</strong>
                            @if($cert->certificate_code) · Code: <strong class="text-[#fe5015]">{{ $cert->certificate_code }}</strong>@endif
                        </div>
                        @if($cert->status !== 'passed')
                            <div class="mt-3 flex flex-wrap gap-2">
                                <form method="POST" action="{{ route('admin.certifications.approve', $cert) }}">
                                    @csrf @method('PUT')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-mono">Approve &amp; Email Certificate</button>
                                </form>
                                <form method="POST" action="{{ route('admin.certifications.reject', $cert) }}">
                                    @csrf @method('PUT')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-500 text-white font-mono">Reject</button>
                                </form>
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-xs text-[#f5f3ef]/50">No certificate applications yet.</p>
                @endforelse
            </div>

            {{-- Vendor Applications (Approve / Reject / Contact) --}}
            <div class="rounded-2xl border border-white/15 bg-[#13132b] p-6">
                <h2 class="font-mono font-bold text-lg text-white mb-4">Vendor Applications</h2>
                @forelse($vendors as $v)
                    @php
                        $vWa = preg_replace('/\D+/', '', $v->whatsapp);
                        $vWaUrl = 'https://wa.me/' . (strlen($vWa) === 10 ? '91' . $vWa : $vWa);
                    @endphp
                    <div class="mb-4 last:mb-0 rounded-xl border border-white/10 bg-[#0f0f24]/85 p-4 text-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <strong class="text-white text-sm">{{ $v->name }}</strong>
                            <span class="font-mono text-[10px] uppercase px-2.5 py-0.5 rounded-full {{ $v->status === 'approved' ? 'bg-emerald-500/20 text-emerald-300' : ($v->status === 'rejected' ? 'bg-rose-500/20 text-rose-300' : 'bg-amber-500/20 text-amber-300') }}">
                                {{ $v->status }}
                            </span>
                        </div>
                        <div class="text-[#f5f3ef]/70 mt-1">
                            Email: {{ $v->email }} · WhatsApp: <strong class="text-white">{{ $v->whatsapp }}</strong> · Team Size: <strong class="text-white">{{ $v->team_size }}</strong>
                        </div>
                        @if($v->message)
                            <p class="mt-1.5 text-[#f5f3ef]/65">{{ $v->message }}</p>
                        @endif
                        <form method="POST" action="{{ route('admin.vendors.update', $v) }}" class="mt-3 flex flex-wrap gap-2 items-center">
                            @csrf @method('PUT')
                            <input type="text" name="admin_note" value="{{ $v->admin_note }}" placeholder="Admin note..." class="flex-1 min-w-[140px] rounded-lg bg-[#13132b] border border-white/20 px-2.5 py-1.5 text-white">
                            <button type="submit" name="status" value="approved" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-mono">Approve</button>
                            <button type="submit" name="status" value="rejected" class="px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-500 text-white font-mono">Reject</button>
                            @if($v->status === 'approved')
                                <a href="{{ $vWaUrl }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded-lg bg-[#fe5015] text-white font-mono">Contact on WhatsApp →</a>
                            @endif
                        </form>
                    </div>
                @empty
                    <p class="text-xs text-[#f5f3ef]/50">No vendor applications yet.</p>
                @endforelse
            </div>

            {{-- Live Chat & Contact Inquiries (Support Tickets) --}}
            <div class="rounded-2xl border border-white/15 bg-[#13132b] p-6">
                <h2 class="font-mono font-bold text-lg text-white mb-4">Support Tickets &amp; Live Chat</h2>
                @forelse($queries as $q)
                    <div class="mb-3 last:mb-0 rounded-xl border border-white/10 bg-[#0f0f24]/85 p-4 text-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-[10px] px-2 py-0.5 rounded bg-[#fe5015]/20 border border-[#fe5015]/40 text-[#fe5015] font-bold">
                                    {{ $q->ticket_id ?? ('RG-TKT-' . str_pad((string) $q->id, 5, '0', STR_PAD_LEFT)) }}
                                </span>
                                <strong class="text-white">{{ $q->name }} ({{ $q->persona_type }})</strong>
                            </div>
                            <span class="font-mono text-[10px] uppercase px-2 py-0.5 rounded-full {{ in_array($q->status, ['answered', 'resolved']) ? 'bg-emerald-500/20 text-emerald-300' : 'bg-amber-500/20 text-amber-300' }}">
                                {{ $q->status === 'resolved' ? 'Solved' : ucfirst($q->status) }}
                            </span>
                        </div>
                        <div class="text-[#f5f3ef]/55 mt-1">{{ $q->contact }} @if($q->company)· {{ $q->company }}@endif @if($q->service_interest)· {{ $q->service_interest }}@endif</div>
                        <p class="mt-2 text-[#f5f3ef]/90">{{ $q->question }}</p>
                        @if($q->admin_answer)
                            <div class="mt-2 p-2.5 rounded-lg bg-emerald-500/10 border border-emerald-500/25 text-emerald-200">
                                <strong class="font-mono text-[10px] uppercase">Solution:</strong> {{ $q->admin_answer }}
                            </div>
                        @endif
                        <form method="POST" action="{{ route('admin.queries.answer', $q) }}" class="mt-3 flex flex-wrap gap-2">
                            @csrf @method('PUT')
                            <input type="text" name="admin_answer" value="{{ $q->admin_answer }}" required placeholder="Write solution / reply to user..." class="flex-1 min-w-[180px] rounded-lg bg-[#13132b] border border-white/20 px-2.5 py-1.5 text-white">
                            <input type="hidden" name="status" value="resolved">
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#fe5015] hover:bg-[#e5450e] text-white font-mono">Solve &amp; Email Ticket</button>
                        </form>
                    </div>
                @empty
                    <p class="text-xs text-[#f5f3ef]/50">No inquiries or live chat messages yet.</p>
                @endforelse
            </div>

            {{-- Manage Existing Projects --}}
            <div class="rounded-2xl border border-white/15 bg-[#13132b] p-6">
                <h2 class="font-mono font-bold text-lg text-white mb-4">Published Projects</h2>
                @forelse($projects as $pr)
                    <div class="mb-3 last:mb-0 rounded-xl border border-white/10 bg-[#0f0f24]/85 p-4 text-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <strong class="text-white text-sm">{{ $pr->title }}</strong>
                            <span class="font-mono text-[10px] uppercase text-[#fe5015]">{{ $pr->status }} · {{ $pr->language }}</span>
                        </div>
                        <div class="text-[#f5f3ef]/60 mt-1">Ends: {{ optional($pr->end_date)->format('d M Y') }} · Group: {{ $pr->whatsapp_group_link ?: 'Not set' }}</div>
                        <div class="mt-3 flex flex-wrap gap-2 items-center">
                            <form method="POST" action="{{ route('admin.projects.update', $pr) }}" class="flex-1 flex flex-wrap gap-2">
                                @csrf @method('PUT')
                                <select name="status" class="rounded-lg bg-[#13132b] border border-white/20 px-2.5 py-1.5 text-white">
                                    <option value="available" @selected($pr->status==='available')>Ongoing (Available)</option>
                                    <option value="in_progress" @selected($pr->status==='in_progress')>In Progress</option>
                                    <option value="upcoming" @selected($pr->status==='upcoming')>Upcoming</option>
                                    <option value="completed" @selected($pr->status==='completed')>Completed / Over</option>
                                </select>
                                <input type="text" name="whatsapp_group_link" value="{{ $pr->whatsapp_group_link }}" placeholder="Group Link (https://...)" class="flex-1 min-w-[160px] rounded-lg bg-[#13132b] border border-white/20 px-2.5 py-1.5 text-white">
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white font-mono">Update</button>
                            </form>
                            <form method="POST" action="{{ route('admin.projects.delete', $pr) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-600/80 hover:bg-rose-600 text-white font-mono">Delete</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-[#f5f3ef]/50">No projects published yet.</p>
                @endforelse
            </div>

            {{-- Task Submission Verification --}}
            <div class="rounded-2xl border border-white/15 bg-[#13132b] p-6">
                <h2 class="font-mono font-bold text-lg text-white mb-4">Task Submissions &amp; QA Review</h2>
                @forelse($assignments as $a)
                    <div class="mb-4 last:mb-0 rounded-xl border border-white/10 bg-[#0f0f24]/85 p-4 text-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <strong class="text-white">{{ $a->title }}</strong>
                            <span class="font-mono text-[10px] uppercase text-[#fe5015]">{{ $a->status }}</span>
                        </div>
                        <div class="text-[#f5f3ef]/60 mt-1">Trainer: {{ $a->user->name ?? 'N/A' }} · ₹{{ number_format($a->payout_amount, 2) }}</div>
                        @if($a->submission_text)
                            <p class="mt-2 p-2.5 rounded-lg bg-white/5 text-[#f5f3ef]/85">{{ $a->submission_text }}</p>
                        @endif
                        @if($a->status === 'submitted')
                            <form method="POST" action="{{ route('admin.assignments.review', $a) }}" class="mt-3 flex flex-wrap gap-2">
                                @csrf @method('PUT')
                                <input type="number" name="qa_score" min="0" max="100" value="95" required class="w-20 rounded-lg bg-[#13132b] border border-white/20 px-2.5 py-1.5 text-white">
                                <input type="text" name="reviewer_notes" placeholder="QA notes..." class="flex-1 rounded-lg bg-[#13132b] border border-white/20 px-2.5 py-1.5 text-white">
                                <button type="submit" name="status" value="approved" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white font-mono">Approve</button>
                                <button type="submit" name="status" value="rejected" class="px-3 py-1.5 rounded-lg bg-rose-600 text-white font-mono">Reject</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <p class="text-xs text-[#f5f3ef]/50">No task submissions yet.</p>
                @endforelse
            </div>
        </div>

        {{-- Right Column: Create Project, Manage Your Team, Subscribers, Trainers --}}
        <div class="lg:col-span-5 space-y-6">
            {{-- Create Project --}}
            <div class="rounded-2xl border border-white/15 bg-[#13132b] p-6">
                <h2 class="font-mono font-bold text-base text-white mb-3">Add New Project</h2>
                <form method="POST" action="{{ route('admin.projects.store') }}" class="space-y-3 text-xs">
                    @csrf
                    <input type="text" name="title" required placeholder="Project Name *" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3 py-2.5 text-white">
                    <div class="grid grid-cols-2 gap-2.5">
                        <select name="status" required class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3 py-2.5 text-white">
                            <option value="available">Ongoing (Chal Raha Hai)</option>
                            <option value="upcoming">Upcoming</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed / Over</option>
                        </select>
                        <input type="text" name="language" required placeholder="Language (e.g. Hindi)" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3 py-2.5 text-white">
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <input type="text" name="category" value="AI Operations" required placeholder="Category" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3 py-2.5 text-white">
                        <input type="number" name="task_rate" value="50" min="1" required placeholder="Rate ₹" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3 py-2.5 text-white">
                    </div>
                    <input type="hidden" name="service_type" value="AI Data & Training">
                    <input type="url" name="whatsapp_group_link" placeholder="Related Group Link (https://chat.whatsapp.com/...)" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3 py-2.5 text-white">
                    <textarea name="description" rows="2" required placeholder="Project details & instructions..." class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3 py-2.5 text-white"></textarea>
                    <div class="grid grid-cols-3 gap-2">
                        <div>
                            <label class="block text-[10px] text-[#f5f3ef]/50 mb-1">Start Date</label>
                            <input type="date" name="start_date" value="{{ date('Y-m-d') }}" required class="w-full rounded-lg bg-[#0f0f24] border border-white/20 px-2 py-2 text-white">
                        </div>
                        <div>
                            <label class="block text-[10px] text-[#f5f3ef]/50 mb-1">Kab Over Hoga</label>
                            <input type="date" name="end_date" value="{{ date('Y-m-d', strtotime('+30 days')) }}" required class="w-full rounded-lg bg-[#0f0f24] border border-white/20 px-2 py-2 text-white">
                        </div>
                        <div>
                            <label class="block text-[10px] text-[#f5f3ef]/50 mb-1">Deadline</label>
                            <input type="date" name="deadline" value="{{ date('Y-m-d', strtotime('+25 days')) }}" required class="w-full rounded-lg bg-[#0f0f24] border border-white/20 px-2 py-2 text-white">
                        </div>
                    </div>
                    <button type="submit" class="w-full rg-pill-btn py-2.5 text-xs bg-[#fe5015] text-white hover:bg-[#e5450e]">Publish Project</button>
                </form>
            </div>

            {{-- Manage Your Team (Upload Image + Write About) --}}
            <div class="rounded-2xl border border-white/15 bg-[#13132b] p-6">
                <h2 class="font-mono font-bold text-base text-white mb-3">Your Team (Add Photo &amp; Bio)</h2>
                <form method="POST" action="{{ route('admin.team.store') }}" enctype="multipart/form-data" class="space-y-3 text-xs">
                    @csrf
                    <input type="text" name="name" required placeholder="Member Name *" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3 py-2.5 text-white">
                    <input type="text" name="role" required placeholder="Role / Title *" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3 py-2.5 text-white">
                    <div>
                        <label class="block text-[10px] text-[#f5f3ef]/60 mb-1">Upload Team Image (or leave empty)</label>
                        <input type="file" name="image_file" accept="image/*" class="w-full text-xs text-[#f5f3ef]/75 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-[#fe5015] file:text-white">
                    </div>
                    <textarea name="bio" rows="2" placeholder="Write about this team member..." class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3 py-2.5 text-white"></textarea>
                    <button type="submit" class="w-full rg-pill-btn py-2.5 text-xs bg-[#fe5015] text-white hover:bg-[#e5450e]">Add to Your Team</button>
                </form>

                <div class="mt-4 space-y-2 max-h-48 overflow-y-auto text-xs">
                    @foreach($teamMembers as $tm)
                        <div class="flex items-center justify-between gap-2 p-2.5 rounded-xl border border-white/10 bg-[#0f0f24]/80">
                            <div class="min-w-0">
                                <div class="font-bold text-white truncate">{{ $tm->name }}</div>
                                <div class="text-[#f5f3ef]/55 truncate">{{ $tm->role }}</div>
                            </div>
                            <form method="POST" action="{{ route('admin.team.delete', $tm) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-600/80 text-white font-mono text-[10px]">Delete</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Google Sheet Webhook Settings --}}
            <div class="rounded-2xl border border-white/15 bg-[#13132b] p-6">
                <div class="flex items-center justify-between gap-2 mb-2">
                    <h2 class="font-mono font-bold text-base text-white">Google Sheet &amp; App Settings</h2>
                    <a href="{{ $sheetUrl ?? 'https://docs.google.com/spreadsheets/d/1jUkiKyINuN46-TPYocTNsvK6bgl_UeSwJmNBLFxKTCQ/edit' }}"
                       target="_blank" rel="noopener"
                       class="font-mono text-[11px] text-[#fe5015] hover:underline">View Sheet ↗</a>
                </div>
                <p class="text-[11px] text-[#f5f3ef]/60 mb-3">Website auto-syncs with your Google Sheet. Use the link above to open your live sheet directly.</p>
                <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-3 text-xs">
                    @csrf
                    <div>
                        <label class="block text-[10px] text-[#f5f3ef]/60 mb-1">Google Apps Script Web App URL</label>
                        <input type="url" name="google_sheet_webhook_url" value="{{ $settings['google_sheet_webhook_url'] ?? '' }}" required placeholder="https://script.google.com/macros/s/.../exec" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3 py-2.5 text-white">
                    </div>
                    <button type="submit" class="w-full rg-pill-btn py-2.5 text-xs border border-[#fe5015] text-[#fe5015] hover:bg-[#fe5015] hover:text-white">Save Sheet URL</button>
                </form>
            </div>

            {{-- Mail Delivery Stats & Logs --}}
            <div class="rounded-2xl border border-white/15 bg-[#13132b] p-6">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <h2 class="font-mono font-bold text-base text-white">Mail Delivery Logs</h2>
                    <div class="font-mono text-[11px]">
                        <span class="text-emerald-400">Pass: {{ $mailStats['passed'] ?? 0 }}</span>
                        <span class="text-white/30 mx-1">·</span>
                        <span class="text-rose-400">Fail: {{ $mailStats['failed'] ?? 0 }}</span>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2 mb-3 text-[11px] font-mono">
                    <div class="p-2 rounded-lg bg-[#0f0f24]/80 border border-white/10 text-[#f5f3ef]/75">
                        SMTP Pass: <strong class="text-white">{{ $mailStats['smtp_passed'] ?? 0 }}</strong>
                    </div>
                    <div class="p-2 rounded-lg bg-[#0f0f24]/80 border border-white/10 text-[#f5f3ef]/75">
                        Apps Script Pass: <strong class="text-white">{{ $mailStats['script_passed'] ?? 0 }}</strong>
                    </div>
                </div>
                <div class="space-y-1.5 text-xs max-h-48 overflow-y-auto">
                    @forelse($recentMailLogs ?? [] as $ml)
                        <div class="p-2 rounded-lg bg-[#0f0f24]/80 border border-white/10">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-white truncate">{{ $ml->to_email }}</span>
                                <span class="font-mono text-[10px] uppercase px-1.5 py-0.5 rounded {{ $ml->status === 'passed' ? 'bg-emerald-500/20 text-emerald-300' : 'bg-rose-500/20 text-rose-300' }}">
                                    {{ $ml->status }} ({{ $ml->driver }})
                                </span>
                            </div>
                            <div class="text-[11px] text-[#f5f3ef]/60 truncate">{{ $ml->subject }}</div>
                            @if($ml->error_message)
                                <div class="text-[10px] text-rose-300/90 mt-0.5 truncate">{{ $ml->error_message }}</div>
                            @endif
                        </div>
                    @empty
                        <p class="text-[#f5f3ef]/50">No emails sent yet.</p>
                    @endforelse
                </div>
            </div>

            {{-- Subscribers --}}
            <div class="rounded-2xl border border-white/15 bg-[#13132b] p-6">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="font-mono font-bold text-base text-white">Subscribers ({{ $subscribers->count() }})</h2>
                    <a href="{{ route('admin.subscribers.export') }}" class="font-mono text-[11px] text-[#fe5015] hover:underline">Export CSV →</a>
                </div>
                <div class="space-y-1.5 text-xs max-h-40 overflow-y-auto">
                    @forelse($subscribers as $sub)
                        <div class="p-2 rounded-lg bg-[#0f0f24]/80 border border-white/10 text-[#f5f3ef]/80">
                            {{ $sub->email }} @if($sub->mobile && $sub->mobile !== 'N/A') · {{ $sub->mobile }} @endif
                        </div>
                    @empty
                        <p class="text-[#f5f3ef]/50">No subscribers yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
