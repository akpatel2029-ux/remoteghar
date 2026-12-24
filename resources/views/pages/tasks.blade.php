@extends('layouts.app')

@section('title', 'Upcoming Tasks — ' . ($settings['site_name'] ?? 'Test Web'))

@section('content')
@php
    $whatsappNum = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '8228847398');
    $waPrefix = strlen($whatsappNum) === 10 ? '91' . $whatsappNum : $whatsappNum;
@endphp

<section class="bg-white border-b border-zinc-200">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-8">
        <h1 class="text-xl sm:text-2xl font-bold text-zinc-900">Upcoming Tasks &amp; Milestones</h1>
        <p class="mt-1 text-xs sm:text-sm text-zinc-600 max-w-2xl">
            Stay ahead of upcoming deliverables, onboarding sessions, and project milestones.
        </p>
    </div>
</section>

<section class="py-5 sm:py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($upcomingTasks as $task)
                @php
                    $prioColors = [
                        'high' => 'bg-rose-50 text-rose-800 border-rose-200',
                        'medium' => 'bg-amber-50 text-amber-800 border-amber-200',
                        'low' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                    ];
                @endphp
                <div class="p-4 sm:p-5 rounded-lg border border-zinc-200 bg-white flex flex-col justify-between min-w-0">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2.5">
                            <span class="px-2 py-0.5 rounded text-[11px] font-medium border {{ $prioColors[$task->priority] ?? $prioColors['medium'] }}">
                                {{ ucfirst($task->priority) }} priority
                            </span>
                            <span class="text-xs text-zinc-500">
                                {{ $task->due_date ? $task->due_date->format('d M Y') : 'Flexible' }}
                            </span>
                        </div>
                        <h2 class="font-bold text-zinc-900 text-base">{{ $task->title }}</h2>
                        @if($task->project)
                            <p class="text-xs font-medium text-emerald-700 mt-0.5">{{ $task->project->title }}</p>
                        @endif
                        @if($task->description)
                            <p class="text-xs sm:text-sm text-zinc-600 mt-2 leading-relaxed">{{ $task->description }}</p>
                        @endif
                    </div>
                    <div class="mt-4 pt-3 border-t border-zinc-100 flex items-center justify-between gap-2 text-xs">
                        <span class="px-2 py-0.5 rounded bg-zinc-100 font-medium text-zinc-700 capitalize">{{ str_replace('_', ' ', $task->status) }}</span>
                        <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help with upcoming task: ' . $task->title) }}" target="_blank" rel="noopener"
                           class="py-1 text-emerald-700 font-semibold hover:underline">Need Help</a>
                    </div>
                </div>
            @empty
                <div class="col-span-full p-8 text-center bg-white rounded-lg border border-zinc-200">
                    <h3 class="text-base font-bold text-zinc-900">No Upcoming Tasks Scheduled</h3>
                    <p class="mt-1 text-xs sm:text-sm text-zinc-600">Upcoming tasks will appear here once added for active batches.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
