@extends('layouts.app')

@section('title', 'Upcoming Tasks — ' . ($settings['site_name'] ?? 'Test Web'))

@section('content')
@php
    $whatsappNum = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '8228847398');
    $waPrefix = strlen($whatsappNum) === 10 ? '91' . $whatsappNum : $whatsappNum;
@endphp

<section class="bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-7 sm:py-9">
        <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Action Schedule</p>
        <h1 class="mt-1.5 text-2xl sm:text-3xl font-bold text-slate-900">Upcoming Tasks &amp; Milestones</h1>
        <p class="mt-2 text-sm sm:text-base text-slate-600 max-w-2xl">
            Stay ahead of upcoming deliverables, onboarding sessions, and project milestones.
        </p>
    </div>
</section>

<section class="py-6 sm:py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
            @forelse($upcomingTasks as $task)
                @php
                    $prioColors = [
                        'high' => 'bg-rose-50 text-rose-800 border-rose-200',
                        'medium' => 'bg-amber-50 text-amber-800 border-amber-200',
                        'low' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                    ];
                @endphp
                <div class="p-5 sm:p-6 rounded-xl border border-slate-200 bg-white hover:border-slate-300 transition-colors flex flex-col justify-between min-w-0">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                            <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold border {{ $prioColors[$task->priority] ?? $prioColors['medium'] }}">
                                {{ strtoupper($task->priority) }} PRIORITY
                            </span>
                            <span class="text-xs font-medium text-slate-500">
                                {{ $task->due_date ? $task->due_date->format('d M Y') : 'Flexible' }}
                            </span>
                        </div>
                        <h2 class="font-bold text-slate-900 text-base sm:text-lg">{{ $task->title }}</h2>
                        @if($task->project)
                            <p class="text-xs font-semibold text-emerald-700 mt-1">{{ $task->project->title }}</p>
                        @endif
                        @if($task->description)
                            <p class="text-sm text-slate-600 mt-2 leading-relaxed">{{ $task->description }}</p>
                        @endif
                    </div>
                    <div class="mt-5 pt-3.5 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                        <span class="px-2.5 py-1 rounded-md bg-slate-100 font-semibold text-slate-700 capitalize">{{ str_replace('_', ' ', $task->status) }}</span>
                        <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help with upcoming task: ' . $task->title) }}" target="_blank" rel="noopener"
                           class="inline-flex items-center py-1.5 text-emerald-700 font-semibold hover:underline">Need Help →</a>
                    </div>
                </div>
            @empty
                <div class="col-span-full p-8 sm:p-12 text-center bg-white rounded-xl border border-slate-200">
                    <h3 class="text-lg font-bold text-slate-900">No Upcoming Tasks Scheduled</h3>
                    <p class="mt-1.5 text-sm text-slate-600">Upcoming tasks will appear here once added for active batches.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
