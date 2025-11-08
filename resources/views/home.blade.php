@extends('layouts.app')

@section('title', 'Beranda - Portal Berita Terkini')
@section('meta_description', 'Temukan berita terkini dan terpercaya dari berbagai kategori di portal berita kami.')

@section('content')
<div class="bg-gradient-to-b from-blue-50 to-white dark:from-gray-800 dark:to-gray-900">
    <div class="container mx-auto px-4 py-12">
        <div class="flex flex-col md:flex-row justify-between items-center mb-12 gap-6">
            <div class="w-full md:w-auto">
                <h1 class="text-4xl font-bold text-blue-800 dark:text-blue-400 mb-2">Artikel Terbaru</h1>
                <p class="text-gray-600 dark:text-gray-400">Temukan berita terkini dan terpercaya</p>
            </div>
            
            <!-- Search Form -->
            <form action="{{ route('home') }}" method="GET" class="w-full md:w-auto">
                <div class="flex gap-3">
                    <div class="relative flex-1 md:w-80">
                        <input type="text" 
                               name="search" 
                               placeholder="Cari artikel..." 
                               value="{{ request('search') }}"
                               class="w-full px-4 py-3 rounded-xl border border-blue-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:border-blue-400 dark:focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100 dark:focus:ring-blue-800 transition-all">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 dark:text-gray-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                    </div>
                    <button type="submit" class="px-6 py-3 bg-blue-600 dark:bg-blue-500 text-white rounded-xl hover:bg-blue-700 dark:hover:bg-blue-600 transition-colors focus:ring-2 focus:ring-blue-100 dark:focus:ring-blue-800">
                        Cari
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="container mx-auto px-4 py-8">

    @if($posts->count())
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($posts as $post)
                <article class="bg-white dark:bg-gray-800 rounded-xl border border-blue-100 dark:border-gray-700 overflow-hidden hover:border-blue-300 dark:hover:border-blue-500 transition-colors">
                    <a href="{{ route('posts.show', $post->id) }}" class="block h-full">
                        <div class="aspect-w-16 aspect-h-9">
                            @if($post->thumbnail)
                                <img src="{{ asset('storage/' . $post->thumbnail) }}" 
                                     alt="{{ $post->title }}" 
                                     class="w-full h-full object-cover"
                                     loading="lazy">
                            @else
                                <div class="w-full h-full bg-blue-50 dark:bg-gray-700 flex items-center justify-center text-blue-800 dark:text-blue-400">
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <div class="p-6">
                            <div class="flex flex-wrap items-center gap-2 mb-3">
                                <span class="inline-flex px-3 py-1.5 bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-full text-sm border border-blue-200 dark:border-blue-800 max-w-full">
                                    <span class="truncate">{{ $post->category?->name ?? 'Uncategorized' }}</span>
                                </span>
                                <time class="text-sm text-gray-500 dark:text-gray-400" datetime="{{ $post->created_at->toISOString() }}">
                                    {{ $post->created_at->diffForHumans() }}
                                </time>
                            </div>
                            <h2 class="text-xl font-semibold text-blue-800 dark:text-blue-400 mb-2 line-clamp-2 text-justify">
                                {{ $post->title }}
                            </h2>
                            <div class="mt-4">
                                <span class="inline-flex items-center text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 transition-colors group">
                                    Baca selengkapnya
                                    <svg class="w-4 h-4 ml-1 flex-shrink-0 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </a>
                </article>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $posts->links() }}
        </div>
    @else
        <div class="text-center py-12 text-gray-600">Belum ada artikel.</div>
    @endif
</div>
@endsection