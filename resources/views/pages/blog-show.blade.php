@extends('layouts.app')

@section('title', $post->title . ' — REMOTE GHAR AI LLP')

@section('content')
<article class="pt-32 pb-20 px-4 sm:px-6 max-w-3xl mx-auto">
    <a href="{{ route('blog.index') }}" class="font-mono text-xs text-[#fe5015] hover:underline">← Back to Blog</a>
    <div class="mt-6 font-mono text-xs text-[#f5f3ef]/60">{{ $post->category }} · {{ $post->read_time }} · {{ $post->author }}</div>
    <h1 class="mt-3 rg-display-m text-[#f5f3ef]">{{ $post->title }}</h1>

    <div class="mt-8 space-y-5 text-sm sm:text-base text-[#f5f3ef]/80 leading-relaxed whitespace-pre-line">
        {{ $post->content }}
    </div>
</article>
@endsection
