@extends('frontend.layouts.app')

@section('content')

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-12">

        <div class="mb-10 max-w-2xl">
            <p class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 uppercase tracking-widest mb-2">Topics</p>
            <h1 class="font-display text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mb-3">
                Explore by topic
            </h1>
            <p class="text-gray-500 dark:text-gray-400">
                Pick a subject and dive into articles written around it.
            </p>
        </div>

        @if($categories->isEmpty())
            <div class="text-center py-20 bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800">
                <p class="text-lg font-medium text-gray-700 dark:text-gray-300 mb-1">No topics yet</p>
                <p class="text-sm text-gray-400">Topics appear here once articles are published.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($categories as $category)
                    <a href="{{ route('blog.category', $category->slug) }}"
                       class="group flex flex-col overflow-hidden rounded-2xl
                              bg-white dark:bg-gray-900
                              border border-gray-100 dark:border-gray-800
                              hover:border-indigo-200 dark:hover:border-indigo-800
                              shadow-sm hover:shadow-xl hover:-translate-y-0.5
                              transition-all duration-300">

                        <div class="relative aspect-[16/9] overflow-hidden bg-gray-100 dark:bg-gray-800">
                            <x-category-cover :category="$category"
                                              class="absolute inset-0 w-full h-full
                                                     transition-transform duration-500 group-hover:scale-105" />

                            <div class="absolute inset-0 bg-gradient-to-t from-black/45 via-transparent to-transparent"></div>

                            <span class="absolute bottom-3 left-3 inline-flex items-center px-2.5 py-1 rounded-full
                                         text-xs font-semibold backdrop-blur
                                         bg-white/90 dark:bg-gray-900/80
                                         text-gray-800 dark:text-gray-100">
                                {{ $category->posts_count }} {{ Str::plural('article', $category->posts_count) }}
                            </span>
                        </div>

                        <div class="flex flex-col flex-1 p-5">
                            <h2 class="font-display text-lg font-bold text-gray-900 dark:text-white
                                       group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                                {{ $category->name }}
                            </h2>

                            @if($category->description)
                                <p class="mt-1.5 text-sm text-gray-500 dark:text-gray-400 leading-relaxed line-clamp-2">
                                    {{ $category->description }}
                                </p>
                            @endif

                            <span class="mt-4 inline-flex items-center gap-1 text-sm font-medium
                                         text-indigo-600 dark:text-indigo-400">
                                Explore
                                <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                </svg>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>

@endsection
