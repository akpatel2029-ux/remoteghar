@extends('layouts.app')

@section('title', 'Services — RemoteGhar AI')

@section('content')
<section class="pt-32 pb-16 px-4 sm:px-6 border-b border-white/10">
    <div class="max-w-[1280px] mx-auto">
        <p class="rg-eyebrow mb-3">[ SERVICES ]</p>
        <h1 class="rg-display-l text-[#ffffff]">
            Human data for <span class="text-[#0ea5e9]">every AI model.</span>
        </h1>
        <p class="mt-5 text-sm sm:text-base text-[#ffffff]/75 max-w-2xl leading-relaxed">
            One workforce, six specialties, 22+ languages — collected and checked by real people. End-to-end human data infrastructure for foundation models, voice AI, computer vision, and enterprise GenAI teams.
        </p>

        <div class="mt-7 flex flex-wrap gap-2 font-mono text-[11px]">
            <a href="#s01" class="px-4 py-2 rounded-full border border-white/15 hover:border-[#0ea5e9] text-white">01 Speech &amp; Voice Data</a>
            <a href="#s02" class="px-4 py-2 rounded-full border border-white/15 hover:border-[#0ea5e9] text-white">02 Egocentric Video</a>
            <a href="#s03" class="px-4 py-2 rounded-full border border-white/15 hover:border-[#0ea5e9] text-white">03 Transcription &amp; QA</a>
            <a href="#s04" class="px-4 py-2 rounded-full border border-white/15 hover:border-[#0ea5e9] text-white">04 Data Annotation</a>
            <a href="#s05" class="px-4 py-2 rounded-full border border-white/15 hover:border-[#0ea5e9] text-white">05 RLHF &amp; Evaluation</a>
            <a href="#s06" class="px-4 py-2 rounded-full border border-white/15 hover:border-[#0ea5e9] text-white">06 Localization</a>
        </div>
    </div>
</section>

<section class="py-16 px-4 sm:px-6 space-y-6 max-w-[1280px] mx-auto">
    @php
        $blocks = [
            [
                'id' => 's01',
                'code' => '01 / DATA COLLECTION & SYNTHESIS',
                'title' => 'Speech & Voice Data',
                'desc' => "Scripted and spontaneous speech, pair conversations, kids' and accented voices across 22+ Indian and global languages with verified consent and acoustic QA.",
                'route' => route('services.detail', 'ai-data-collection'),
            ],
            [
                'id' => 's02',
                'code' => '02 / MULTIMODAL CAPTURE',
                'title' => 'Egocentric Video',
                'desc' => 'First-person capture on iPhone and mobile devices for robotics, AR, and real-world physical AI & computer vision models.',
                'route' => route('services.detail', 'ai-data-collection'),
            ],
            [
                'id' => 's03',
                'code' => '03 / LINGUISTIC QUALITY',
                'title' => 'Transcription & QA',
                'desc' => 'Verbatim and clean transcripts with accurate timestamps, speaker diarization, code-mixed accuracy, and multi-pass human review.',
                'route' => route('services.detail', 'data-annotation'),
            ],
            [
                'id' => 's04',
                'code' => '04 / ANNOTATION & PRECISION',
                'title' => 'Data Annotation',
                'desc' => 'Image, video, and text labeling: bounding boxes, semantic segmentation, named entities (NER), sentiment, and intent with 0.80+ kappa.',
                'route' => route('services.detail', 'data-annotation'),
            ],
            [
                'id' => 's05',
                'code' => '05 / ALIGNMENT & TUNING',
                'title' => 'RLHF & Evaluation',
                'desc' => 'Rank, rate, and rewrite model outputs to improve helpfulness, reasoning, RAG groundedness, and safety through certified native trainers.',
                'route' => route('services.detail', 'ai-model-training'),
            ],
            [
                'id' => 's06',
                'code' => '06 / GLOBAL & INDIC LANGUAGES',
                'title' => 'Localization',
                'desc' => 'Native translators and reviewers across 22+ Indian languages (Hindi, Hinglish, Bengali, Tamil, Telugu, Marathi, Gujarati, Kannada, Malayalam, Punjabi) and global languages.',
                'route' => route('services.detail', 'ai-evaluation'),
            ],
        ];
    @endphp

    @foreach($blocks as $b)
        <div id="{{ $b['id'] }}" class="rounded-2xl border border-white/10 bg-[#102a43]/85 p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6 hover:border-[#0ea5e9]/40 transition-colors">
            <div class="max-w-2xl">
                <div class="font-mono text-xs text-[#0ea5e9] mb-2">{{ $b['code'] }}</div>
                <h2 class="font-mono font-bold text-xl sm:text-2xl text-white">{{ $b['title'] }}</h2>
                <p class="mt-2.5 text-sm text-[#ffffff]/75 leading-relaxed">{{ $b['desc'] }}</p>
            </div>
            <div class="flex flex-wrap gap-3 shrink-0">
                <a href="{{ $b['route'] }}" class="rg-pill-btn px-5 py-2.5 text-xs border border-white/25 text-white hover:border-[#0ea5e9]">Explore details →</a>
                <a href="{{ route('projects.index') }}" class="rg-pill-btn px-5 py-2.5 text-xs bg-[#0ea5e9] text-white hover:bg-[#0284c7]">View Projects</a>
            </div>
        </div>
    @endforeach
</section>
@endsection
