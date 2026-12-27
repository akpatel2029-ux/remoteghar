@extends('layouts.app')

@section('title', $post->title . ' — REMOTE GHAR AI LLP')

@section('content')
<article class="pt-32 pb-20 px-4 sm:px-6 max-w-3xl mx-auto">
    <a href="{{ route('blog.index') }}" class="font-mono text-xs text-[#0ea5e9] hover:underline">← Back to Blog</a>
    <div class="mt-6 font-mono text-xs text-[#ffffff]/60">{{ $post->category }} · {{ $post->read_time }} · {{ $post->author }}</div>
    <h1 class="mt-3 rg-display-m text-[#ffffff]">{{ $post->title }}</h1>

    <div class="mt-8 space-y-5 text-sm sm:text-base text-[#ffffff]/80 leading-relaxed whitespace-pre-line">
        {{ $post->content }}
    </div>
</article>
@endsection
