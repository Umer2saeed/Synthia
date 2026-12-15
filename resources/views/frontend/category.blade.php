@extends('frontend.layouts.app')

@section('content')

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10">

        {{-- Banner: the category image with a dark gradient so the text is readable in light AND dark mode --}}
        <section class="relative overflow-hidden rounded-3xl mb-10 min-h-[11rem] sm:min-h-[15rem] flex items-end
                        bg-gray-200 dark:bg-gray-800 shadow-sm">

            <x-category-cover :category="$category" initial-class="text-7xl sm:text-8xl"
                              class="absolute inset-0 w-full h-full" />

            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/30 to-black/10"></div>

            <div class="relative w-full p-6 sm:p-10">
                <nav class="flex items-center gap-2 text-xs text-white/80 mb-3" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a>
                    <span>/</span>
                    <a href="{{ route('categories.index') }}" class="hover:text-white transition-colors">Topics</a>
                    <span>/</span>
                    <span class="text-white">{{ $category->name }}</span>
                </nav>

                <h1 class="font-display text-3xl sm:text-5xl font-bold text-white leading-tight">
                    {{ $category->name }}
                </h1>

                @if($category->description)
                    <p class="mt-3 max-w-2xl text-sm sm:text-base text-white/85 leading-relaxed">
                        {{ $category->description }}
                    </p>
                @endif

                <div class="mt-5 flex flex-wrap items-center gap-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                 bg-white/20 text-white backdrop-blur">
                        {{ $posts->total() }} {{ Str::plural('article', $posts->total()) }}
                    </span>

                    <a href="{{ route('feed.category', $category->slug) }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold
                              bg-white/20 hover:bg-white/30 text-white backdrop-blur transition-colors">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                            <circle cx="5" cy="19" r="2"/>
                            <path d="M4 4v3a13 13 0 0113 13h3A16 16 0 004 4zm0 6v3a7 7 0 017 7h3A10 10 0 004 10z"/>
                        </svg>
                        RSS
                    </a>
                </div>
            </div>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

            <div class="lg:col-span-2">
                @if($posts->isEmpty())
                    <div class="text-center py-20 bg-white dark:bg-gray-900 rounded-2xl
                                border border-gray-100 dark:border-gray-800">
                        <p class="text-lg font-medium text-gray-700 dark:text-gray-300 mb-1">No articles here yet</p>
                        <p class="text-sm text-gray-400 mb-5">Check back soon, or explore another topic.</p>
                        <a href="{{ route('categories.index') }}"
                           class="inline-block px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700
                                  text-white text-sm font-medium rounded-xl transition-colors">
                            All topics
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">
                        @foreach($posts as $post)
                            @include('frontend.partials._post-card', compact('post'))
                        @endforeach
                    </div>

                    {{ $posts->links() }}
                @endif
            </div>

            @include('frontend.partials._sidebar')
        </div>
    </div>

@endsection
