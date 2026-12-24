@extends('layouts.app')

@section('title', 'Queries & Feedback — ' . ($settings['site_name'] ?? 'Test Web'))

@section('content')
@php
    $siteName = $settings['site_name'] ?? 'Test Web';
    $whatsappNum = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '8228847398');
    $waPrefix = strlen($whatsappNum) === 10 ? '91' . $whatsappNum : $whatsappNum;
@endphp

<section class="bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-7 sm:py-9">
        <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Support &amp; Reviews</p>
        <h1 class="mt-1.5 text-2xl sm:text-3xl font-bold text-slate-900">Queries Desk &amp; User Feedback</h1>
        <p class="mt-2 text-sm sm:text-base text-slate-600 max-w-2xl">
            Ask any question for direct admin answers &amp; status updates, or share your feedback about {{ $siteName }}.
        </p>
    </div>
</section>

<section class="py-6 sm:py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10 sm:space-y-12">
        {{-- Queries Section --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
            <div class="lg:col-span-5 bg-white rounded-xl border border-slate-200 p-5 sm:p-6">
                <h2 class="text-xl font-bold text-slate-900 mb-1">Submit a Query</h2>
                <p class="text-xs text-slate-500 mb-5">Admin answers queries directly with live Pending / Answered / Resolved status.</p>

                @if(session('query_success'))
                    <div class="mb-4 p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-semibold">
                        {{ session('query_success') }}
                    </div>
                @endif

                <form action="{{ route('query.store') }}" method="POST" class="space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Your Name *</label>
                        <input type="text" name="name" required
                               class="w-full px-3.5 py-2.5 min-h-[44px] rounded-lg border border-slate-300 text-base sm:text-sm text-slate-900 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">WhatsApp or Email *</label>
                        <input type="text" name="contact" required
                               class="w-full px-3.5 py-2.5 min-h-[44px] rounded-lg border border-slate-300 text-base sm:text-sm text-slate-900 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Related Project</label>
                        <select name="project_name"
                                class="w-full px-3.5 py-2.5 min-h-[44px] rounded-lg border border-slate-300 text-base sm:text-sm text-slate-900 bg-white focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none">
                            <option value="General Inquiry">General Inquiry</option>
                            @foreach($projects as $p)
                                <option value="{{ $p->title }}">{{ $p->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Your Question *</label>
                        <textarea name="question" rows="3" required
                                  class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-base sm:text-sm text-slate-900 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none"></textarea>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-2.5 pt-1">
                        <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 min-h-[44px] rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold transition-colors">
                            Post Query
                        </button>
                        <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help: I have a query on ' . $siteName) }}" target="_blank" rel="noopener"
                           class="inline-flex items-center justify-center px-4 py-2.5 min-h-[44px] rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-800 text-sm font-semibold transition-colors">
                            Need Help (WhatsApp)
                        </a>
                    </div>
                </form>
            </div>

            <div class="lg:col-span-7 min-w-0">
                <h2 class="text-xl font-bold text-slate-900 mb-4">Queries &amp; Admin Answers</h2>
                <div class="space-y-3.5">
                    @forelse($queries as $q)
                        @php
                            $qBadge = [
                                'pending' => 'bg-amber-50 text-amber-800 border-amber-200',
                                'answered' => 'bg-sky-50 text-sky-800 border-sky-200',
                                'resolved' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                            ][$q->status] ?? 'bg-slate-100 text-slate-600 border-slate-200';
                        @endphp
                        <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="text-xs text-slate-500 min-w-0">
                                    <strong class="text-slate-900 font-semibold">{{ $q->name }}</strong>
                                    @if($q->project_name)
                                        <span class="mx-1">•</span>
                                        <span class="text-emerald-700 font-medium">{{ $q->project_name }}</span>
                                    @endif
                                </div>
                                <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold border {{ $qBadge }}">{{ strtoupper($q->status) }}</span>
                            </div>
                            <p class="mt-2 text-sm font-semibold text-slate-900 leading-relaxed">{{ $q->question }}</p>
                            @if($q->admin_answer)
                                <div class="mt-3 p-3.5 rounded-lg bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-700">
                                    <span class="font-semibold text-emerald-800 block mb-0.5 text-xs">Admin Response:</span>
                                    {{ $q->admin_answer }}
                                </div>
                            @else
                                <p class="mt-2 text-xs text-slate-400 italic">Awaiting admin response...</p>
                            @endif
                        </div>
                    @empty
                        <div class="p-8 bg-white rounded-xl border border-slate-200 text-center text-slate-500 text-sm">
                            No queries posted yet. Ask a question using the form!
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Feedback Section --}}
        <div id="feedback" class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 pt-8 border-t border-slate-200 items-start">
            <div class="lg:col-span-7 min-w-0">
                <h2 class="text-xl font-bold text-slate-900 mb-4">Community Feedback</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @forelse($feedbacks as $fb)
                        <div class="p-5 rounded-xl bg-white border border-slate-200 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-2.5">
                                    <div class="text-amber-500 text-sm tracking-tight">{{ str_repeat('★', $fb->rating) }}{{ str_repeat('☆', max(0, 5 - $fb->rating)) }}</div>
                                    <span class="text-[11px] text-slate-400">{{ $fb->created_at->format('d M Y') }}</span>
                                </div>
                                <p class="text-sm text-slate-700 leading-relaxed">"{{ $fb->message }}"</p>
                            </div>
                            <div class="mt-3.5 pt-2.5 border-t border-slate-100 text-xs">
                                <strong class="text-slate-900 font-semibold">{{ $fb->name }}</strong>
                                @if($fb->role) <span class="text-slate-500"> • {{ $fb->role }}</span> @endif
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full p-8 bg-white rounded-xl border border-slate-200 text-center text-slate-500 text-sm">
                            No feedback submitted yet. Share yours!
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="lg:col-span-5 bg-white rounded-xl border border-slate-200 p-5 sm:p-6">
                <h3 class="text-lg font-bold text-slate-900 mb-4">Share Your Feedback</h3>
                @if(session('feedback_success'))
                    <div class="mb-4 p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-semibold">
                        {{ session('feedback_success') }}
                    </div>
                @endif
                <form action="{{ route('feedback.store') }}" method="POST" class="space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Your Name *</label>
                        <input type="text" name="name" required
                               class="w-full px-3.5 py-2.5 min-h-[44px] rounded-lg border border-slate-300 text-base sm:text-sm text-slate-900 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Role / City</label>
                            <input type="text" name="role"
                                   class="w-full px-3.5 py-2.5 min-h-[44px] rounded-lg border border-slate-300 text-base sm:text-sm text-slate-900 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Rating *</label>
                            <select name="rating"
                                    class="w-full px-3.5 py-2.5 min-h-[44px] rounded-lg border border-slate-300 text-base sm:text-sm text-slate-900 bg-white focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none">
                                <option value="5">5 ★ Excellent</option>
                                <option value="4">4 ★ Very Good</option>
                                <option value="3">3 ★ Good</option>
                                <option value="2">2 ★ Fair</option>
                                <option value="1">1 ★ Needs Work</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Message *</label>
                        <textarea name="message" rows="3" required
                                  class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-base sm:text-sm text-slate-900 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none"></textarea>
                    </div>
                    <button type="submit" class="w-full py-2.5 min-h-[44px] rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm transition-colors">
                        Submit Feedback
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
