@extends('layouts.app')

@section('title', $post->title)
@section('meta_description', $metaDescription)

@section('content')
<div class="bg-gradient-to-b from-blue-50 to-white dark:from-gray-800 dark:to-gray-900 transition-colors">
    <div class="container mx-auto px-4 py-12">
        <article class="max-w-4xl mx-auto bg-white dark:bg-gray-800 rounded-xl border border-blue-100 dark:border-gray-700 overflow-hidden">
            <div class="p-8">
                <h1 class="text-4xl font-bold text-blue-800 dark:text-blue-400 mb-4 break-words">{{ $post->title }}</h1>
                
                <div class="flex flex-wrap items-center gap-4 mb-8">
                    <span class="inline-flex px-4 py-2 bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-full border border-blue-200 dark:border-blue-800">
                        <span class="truncate">{{ $post->category?->name ?? 'Uncategorized' }}</span>
                    </span>
                    <time class="text-gray-500 dark:text-gray-400 flex items-center gap-2 flex-shrink-0" datetime="{{ $post->created_at->toISOString() }}">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        {{ $post->created_at->diffForHumans() }}
                    </time>
                </div>

                @if($post->thumbnail)
                    <div class="relative aspect-w-16 aspect-h-9 rounded-xl border border-blue-100 dark:border-gray-700 overflow-hidden mb-8">
                        <img src="{{ asset('storage/' . $post->thumbnail) }}" 
                             alt="{{ $post->title }}" 
                             class="w-full h-full object-cover"
                             loading="lazy">
                    </div>
                @endif            <div class="prose prose-lg max-w-none prose-blue dark:prose-invert dark:prose-dark">
                <div class="text-justify break-words">
                    {!! $post->content !!}
                </div>
            </div>
            
            <div class="mt-12 pt-8 border-t border-blue-100 dark:border-gray-700">
                <a href="{{ route('home') }}" 
                   class="inline-flex items-center px-6 py-3 bg-blue-600 dark:bg-blue-500 text-white rounded-xl hover:bg-blue-700 dark:hover:bg-blue-600 transition-colors">
                    <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        </div>
    </article>
</div>
@endsection
