@extends('frontend.layouts.app')

@section('content')

    {{-- Reading progress bar — appears at top of browser window --}}
    <x-reading-progress />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

            {{-- =============================================
                 MAIN ARTICLE
                 ============================================= --}}
            <div class="lg:col-span-2 space-y-8">

                {{-- Article Header --}}
                <header>
                    {{-- Category + Tags --}}
                    <div class="flex flex-wrap items-center gap-2 mb-4">
                        @if($post->category)
                            <a href="{{ route('blog.category', $post->category->slug) }}"
                               class="text-xs font-semibold text-indigo-600 dark:text-indigo-400
                                      bg-indigo-50 dark:bg-indigo-950 px-3 py-1 rounded-full
                                      hover:bg-indigo-100 transition-colors">
                                {{ $post->category->name }}
                            </a>
                        @endif
                        @if($post->is_featured)
                            <span class="text-xs font-medium text-amber-600 dark:text-amber-400
                                         bg-amber-50 dark:bg-amber-950 px-3 py-1 rounded-full">
                                ★ Featured
                            </span>
                        @endif
                    </div>

                    {{-- Title --}}
                    <h1 class="font-display text-3xl sm:text-4xl font-bold
                               text-gray-900 dark:text-white leading-tight mb-5">
                        {{ $post->title }}
                    </h1>

                    {{-- Author + Meta + Bookmark Button --}}
                    <div class="flex items-center justify-between pb-6
                                border-b border-gray-100 dark:border-gray-800 flex-wrap gap-4">

                        {{-- Author info (left side) --}}
                        <div class="flex items-center gap-4">
                            <a href="{{ route('author.profile', $post->user->username ?? $post->user->id) }}">
                                <img src="{{ $post->user->avatar_url }}"
                                     alt="{{ $post->user->name }}"
                                     class="w-11 h-11 rounded-full object-cover border-2
                                            border-indigo-100 dark:border-gray-700
                                            hover:opacity-80 transition-opacity">
                            </a>
                            <div>
                                <a href="{{ route('author.profile', $post->user->username ?? $post->user->id) }}"
                                   class="text-sm font-semibold text-gray-900 dark:text-white
                                          hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                                    {{ $post->user->display_name }}
                                </a>

                                <div class="flex items-center gap-2 text-xs text-gray-400 mt-0.5">
                                    <span>{{ $post->published_at?->format('d M Y') ?? $post->created_at->format('d M Y') }}</span>
                                    <span>·</span>
                                    <span>{{ max(1, ceil(str_word_count(strip_tags($post->content)) / 200)) }} min read</span>
                                    <span>·</span>

                                    {{-- View count --}}
                                    <span class="flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7
                                                     -1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        {{ $post->formatted_views }} {{ $post->views === 1 ? 'view' : 'views' }}
                                    </span>
                                    <span>·</span>
<<<<<<< HEAD
                                    <span>{{ $commentCount }} {{ Str::plural('comment', $commentCount) }}</span>
=======
                                    @php $totalComments = $commentCount ?? $post->comments()->approved()->count(); @endphp
                                    <span>{{ $totalComments }} {{ Str::plural('comment', $totalComments) }}</span>
>>>>>>> 7bc20e38b10380bda29ecc8b9cecf9be150b6a61
                                </div>
                            </div>
                        </div>

                        {{-- Bookmark Button (right side) --}}
                        <div class="flex items-center gap-2">
                        @auth
                            <button
                                id="bookmark-btn"
                                data-post-id="{{ $post->id }}"
                                data-bookmarked="{{ $isBookmarked ? 'true' : 'false' }}"
                                class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm
                                       font-medium border transition-all duration-200
                                       {{ $isBookmarked
                                           ? 'bg-indigo-600 border-indigo-600 text-white hover:bg-indigo-700'
                                           : 'bg-white dark:bg-gray-900 border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-400 hover:border-indigo-300 dark:hover:border-indigo-700 hover:text-indigo-600 dark:hover:text-indigo-400' }}">
                                <svg class="w-4 h-4" fill="{{ $isBookmarked ? 'currentColor' : 'none' }}"
                                     stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                                </svg>
                                <span id="bookmark-label">
                                    {{ $isBookmarked ? 'Saved' : 'Save' }}
                                </span>
                            </button>
                        @else
                            <a href="{{ route('login') }}"
                               class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm
                                      font-medium border border-gray-200 dark:border-gray-700
                                      text-gray-600 dark:text-gray-400
                                      hover:border-indigo-300 hover:text-indigo-600 transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                                </svg>
                                Save
                            </a>
                        @endauth

                        {{-- Reading List Dropdown --}}
                        @auth
                            <div class="relative" id="reading-list-dropdown-wrapper">

                                <button type="button"
                                        id="reading-list-btn"
                                        class="flex items-center gap-1.5 px-3 py-2
                                               text-sm font-medium rounded-xl border
                                               border-gray-200 dark:border-gray-700
                                               bg-white dark:bg-gray-800
                                               text-gray-600 dark:text-gray-400
                                               hover:border-indigo-300 dark:hover:border-indigo-700
                                               hover:text-indigo-600 dark:hover:text-indigo-400
                                               transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                    Save to List
                                </button>

                                {{-- Dropdown panel --}}
                                <div id="reading-list-panel"
                                     class="hidden absolute right-0 top-full mt-2 w-72
                                            bg-white dark:bg-gray-800
                                            border border-gray-200 dark:border-gray-700
                                            rounded-2xl shadow-lg z-20 overflow-hidden">

                                    <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-700">
                                        <p class="text-xs font-semibold text-gray-700 dark:text-gray-300">
                                            Save to reading list
                                        </p>
                                    </div>

                                    {{-- Lists will be injected here by JS --}}
                                    <div id="reading-list-items"
                                         class="max-h-48 overflow-y-auto py-2">
                                        <p class="px-4 py-2 text-xs text-gray-400 dark:text-gray-500">
                                            Loading...
                                        </p>
                                    </div>

                                    <div class="px-4 py-3 border-t border-gray-100 dark:border-gray-700">
                                        <a href="{{ route('reading-lists.index') }}"
                                           class="text-xs text-indigo-500 dark:text-indigo-400 hover:underline">
                                            Manage lists →
                                        </a>
                                    </div>

                                </div>
                            </div>
                        @endauth

                        </div>

                    </div>
                </header>

                {{-- Cover Image --}}
                <div class="rounded-2xl overflow-hidden aspect-[16/9] bg-gray-100 dark:bg-gray-800">
                    <img src="{{ $post->cover_image_url }}"
                         alt="{{ $post->title }}"
                         class="w-full h-full object-cover">
                </div>

                {{-- AI Summary --}}
                @if($post->ai_summary)
                    <div class="bg-indigo-50 dark:bg-indigo-950/50 border border-indigo-100
                                dark:border-indigo-900 rounded-2xl p-5">
                        <p class="text-xs font-bold text-indigo-500 uppercase tracking-widest mb-2">
                            ✦ Summary
                        </p>
                        <p class="text-sm text-indigo-800 dark:text-indigo-300 leading-relaxed">
                            {{ $post->ai_summary }}
                        </p>
                    </div>
                @endif


                {{-- Series Navigation Banner --}}
                @if($postSeries)
                    <div class="mb-6 rounded-2xl overflow-hidden
                border border-indigo-100 dark:border-indigo-900
                bg-indigo-50 dark:bg-indigo-950/50">

                        {{-- Series header --}}
                        <div class="px-5 py-4 border-b border-indigo-100 dark:border-indigo-900">
                            <a href="{{ route('series.show', $postSeries->slug) }}"
                               class="flex items-center gap-3 group">
                                <img src="{{ $postSeries->cover_image_url }}"
                                     alt="{{ $postSeries->title }}"
                                     class="w-10 h-10 rounded-xl object-cover shrink-0
                            border border-indigo-200 dark:border-indigo-800">
                                <div>
                                    <p class="text-xs font-semibold text-indigo-500 dark:text-indigo-400
                               uppercase tracking-widest mb-0.5">
                                        Series
                                    </p>
                                    <h3 class="text-sm font-bold text-indigo-900 dark:text-indigo-200
                                group-hover:text-indigo-600 dark:group-hover:text-indigo-400
                                transition-colors">
                                        {{ $postSeries->title }}
                                    </h3>
                                </div>
                                <div class="ml-auto text-xs text-indigo-400 dark:text-indigo-500">
                                    {{ $seriesAllPosts->count() }}
                                    {{ Str::plural('part', $seriesAllPosts->count()) }}
                                </div>
                            </a>
                        </div>

                        {{-- Prev / Next navigation --}}
                        <div class="grid grid-cols-2 divide-x divide-indigo-100 dark:divide-indigo-900">

                            {{-- Previous --}}
                            <div class="p-4">
                                @if($seriesPrev)
                                    <a href="{{ route('blog.post', $seriesPrev->slug) }}"
                                       class="group flex items-start gap-2">
                                        <svg class="w-4 h-4 mt-0.5 shrink-0
                                    text-indigo-400 dark:text-indigo-500
                                    group-hover:text-indigo-600 dark:group-hover:text-indigo-300
                                    transition-colors"
                                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  stroke-width="2" d="M15 19l-7-7 7-7"/>
                                        </svg>
                                        <div>
                                            <p class="text-xs text-indigo-400 dark:text-indigo-500 mb-0.5">
                                                Previous
                                            </p>
                                            <p class="text-xs font-semibold
                                       text-indigo-700 dark:text-indigo-300
                                       group-hover:text-indigo-900 dark:group-hover:text-indigo-100
                                       transition-colors line-clamp-2">
                                                {{ $seriesPrev->title }}
                                            </p>
                                        </div>
                                    </a>
                                @else
                                    <p class="text-xs text-indigo-300 dark:text-indigo-700 italic">
                                        First in series
                                    </p>
                                @endif
                            </div>

                            {{-- Next --}}
                            <div class="p-4 text-right">
                                @if($seriesNext)
                                    <a href="{{ route('blog.post', $seriesNext->slug) }}"
                                       class="group flex items-start justify-end gap-2">
                                        <div>
                                            <p class="text-xs text-indigo-400 dark:text-indigo-500 mb-0.5">
                                                Next
                                            </p>
                                            <p class="text-xs font-semibold
                                       text-indigo-700 dark:text-indigo-300
                                       group-hover:text-indigo-900 dark:group-hover:text-indigo-100
                                       transition-colors line-clamp-2">
                                                {{ $seriesNext->title }}
                                            </p>
                                        </div>
                                        <svg class="w-4 h-4 mt-0.5 shrink-0
                                    text-indigo-400 dark:text-indigo-500
                                    group-hover:text-indigo-600 dark:group-hover:text-indigo-300
                                    transition-colors"
                                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </a>
                                @else
                                    <p class="text-xs text-indigo-300 dark:text-indigo-700 italic">
                                        Last in series
                                    </p>
                                @endif
                            </div>

                        </div>
                    </div>
                @endif

                {{-- =============================================
                     ARTICLE CONTENT
                     id="post-content" is required by:
                       1. Reading progress bar (tracks scroll within this div)
                       2. TOC (extracts h2/h3/h4 headings from this div)
                     scroll-mt-24 offsets heading anchors for sticky navbar
                ============================================= --}}
                <div id="post-content"
                     class="prose prose-lg prose-indigo dark:prose-invert max-w-none
                            prose-headings:font-bold prose-headings:scroll-mt-24
                            prose-headings:text-gray-900 dark:prose-headings:text-white
                            prose-p:text-gray-700 dark:prose-p:text-gray-300 prose-p:leading-relaxed
                            prose-a:text-indigo-600 dark:prose-a:text-indigo-400
                            prose-strong:text-gray-900 dark:prose-strong:text-white
                            prose-code:text-indigo-600 dark:prose-code:text-indigo-400
                            prose-pre:bg-gray-900 prose-pre:text-gray-100
                            prose-blockquote:border-indigo-500 prose-blockquote:text-gray-600
                            dark:prose-blockquote:text-gray-400">
                    {!! $post->content !!}
                </div>


                {{-- =============================================
                                REACTIONS SECTION
                 ============================================= --}}
                @if(auth()->check() && $post->user_id === auth()->id())
                    {{-- Post owner sees read-only reaction counts --}}
                    <p class="text-center text-xs text-gray-400 dark:text-gray-500 mt-2">
                        Readers have reacted {{ number_format(array_sum($reactionCounts)) }} times
                    </p>
                @else
                    {{-- Reaction buttons shown to everyone else --}}
                    {{-- ... the reaction buttons code above ... --}}
                    <div class="py-6 border-t border-gray-100 dark:border-gray-800">

                        <p class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-3 text-center">
                            How did this make you feel?
                        </p>

                        <div class="flex items-center justify-center gap-3 flex-wrap"
                             id="reactions-container"
                             data-post-id="{{ $post->id }}"
                             data-user-reaction="{{ $userReaction ?? '' }}">

                            @foreach(\App\Models\Reaction::DISPLAY as $type => $display)
                                @php
                                    $isActive = $userReaction === $type;
                                    $count    = $reactionCounts[$type] ?? 0;
                                @endphp

                                {{-- Each reaction button --}}
                                <button
                                    type="button"
                                    data-reaction-type="{{ $type }}"
                                    class="reaction-btn flex flex-col items-center gap-1
                       px-4 py-2.5 rounded-2xl border-2 transition-all duration-200
                       {{ $isActive
                           ? 'border-indigo-400 dark:border-indigo-500 bg-indigo-50 dark:bg-indigo-950 scale-105'
                           : 'border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 hover:border-indigo-200 dark:hover:border-indigo-800 hover:bg-indigo-50 dark:hover:bg-indigo-950' }}
                       @guest cursor-default @endguest"
                                    @guest disabled @endguest
                                    title="{{ $display['label'] }}{{ auth()->guest() ? ' (login to react)' : '' }}">

                                    <span class="text-xl leading-none">{{ $display['emoji'] }}</span>
                                    <span class="text-xs font-semibold
                             {{ $isActive
                                 ? 'text-indigo-600 dark:text-indigo-400'
                                 : 'text-gray-500 dark:text-gray-400' }}"
                                          data-reaction-count="{{ $type }}">
                    {{ $count > 0 ? $count : '' }}
                </span>
                                    <span class="text-xs text-gray-400 dark:text-gray-500">
                    {{ $display['label'] }}
                </span>
                                </button>
                            @endforeach

                        </div>

                        {{-- Login prompt for guests --}}
                        @guest
                            <p class="text-center text-xs text-gray-400 dark:text-gray-500 mt-3">
                                <a href="{{ route('login') }}"
                                   class="text-indigo-500 dark:text-indigo-400 hover:underline">
                                    Log in
                                </a>
                                to react to this post
                            </p>
                        @endguest

                        {{-- Total reactions count --}}
                        @php $totalReactions = array_sum($reactionCounts); @endphp
                        @if($totalReactions > 0)
                            <p class="text-center text-xs text-gray-400 dark:text-gray-500 mt-2"
                               id="reactions-total">
                                {{ number_format($totalReactions) }}
                                {{ Str::plural('reaction', $totalReactions) }}
                            </p>
                        @else
                            <p class="text-center text-xs text-gray-400 dark:text-gray-500 mt-2"
                               id="reactions-total">
                                Be the first to react
                            </p>
                        @endif

                    </div>
                @endif



                {{-- =============================================
                     CLAP BUTTON SECTION
                ============================================= --}}
                <div class="flex items-center justify-center py-8 border-t border-b
                            border-gray-100 dark:border-gray-800 my-6">
                    <div class="flex flex-col items-center gap-3">

                        @auth
                            @if(!auth()->user()->hasVerifiedEmail())
                                <div class="flex flex-col items-center gap-1">
                                    <span class="text-3xl opacity-50">👏</span>
                                    <p class="text-lg font-bold text-gray-800 dark:text-white">
                                        {{ number_format($totalClaps) }}
                                    </p>
                                    <p class="text-xs text-gray-400 text-center">
                                        Verify your email to clap
                                    </p>
                                </div>

                            @elseif($post->user_id !== auth()->id())
                                <div class="flex flex-col items-center gap-2">
                                    <button
                                        id="clap-btn"
                                        data-post-id="{{ $post->id }}"
                                        data-user-claps="{{ $userClaps }}"
                                        data-max-claps="{{ $maxClaps }}"
                                        {{ $userClaps >= $maxClaps ? 'disabled' : '' }}
                                        class="relative group flex flex-col items-center gap-1
                                               w-16 h-16 rounded-full border-2 transition-all duration-200
                                               focus:outline-none select-none
                                               {{ $userClaps >= $maxClaps
                                                   ? 'border-gray-200 dark:border-gray-700 cursor-not-allowed opacity-60'
                                                   : 'border-indigo-200 dark:border-indigo-800 hover:border-indigo-400 dark:hover:border-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-950 cursor-pointer active:scale-95' }}">
                                        <span id="clap-emoji"
                                              class="text-2xl transition-transform duration-150
                                                     group-active:scale-125">
                                            👏
                                        </span>
                                        <span id="user-clap-count"
                                              class="text-xs font-bold
                                                     {{ $userClaps >= $maxClaps ? 'text-gray-400' : 'text-indigo-600 dark:text-indigo-400' }}">
                                            {{ $userClaps > 0 ? ($userClaps >= $maxClaps ? 'Max' : '+' . $userClaps) : '' }}
                                        </span>
                                    </button>

                                    <div class="text-center">
                                        <p id="total-clap-count"
                                           class="text-lg font-bold text-gray-800 dark:text-white">
                                            {{ number_format($totalClaps) }}
                                        </p>
                                        <p class="text-xs text-gray-400">
                                            {{ Str::plural('clap', $totalClaps) }}
                                        </p>
                                    </div>

                                    @if($userClaps > 0)
                                        <div class="w-16 mt-1">
                                            <div class="w-full bg-gray-100 dark:bg-gray-800 rounded-full h-1">
                                                <div id="clap-progress"
                                                     class="h-1 rounded-full bg-indigo-500 transition-all duration-300"
                                                     style="width: {{ min(100, ($userClaps / $maxClaps) * 100) }}%">
                                                </div>
                                            </div>
                                            <p class="text-xs text-gray-400 text-center mt-1">
                                                {{ $userClaps }}/{{ $maxClaps }}
                                            </p>
                                        </div>
                                    @else
                                        <div class="w-16 mt-1" id="clap-progress-wrapper" style="display:none">
                                            <div class="w-full bg-gray-100 dark:bg-gray-800 rounded-full h-1">
                                                <div id="clap-progress"
                                                     class="h-1 rounded-full bg-indigo-500 transition-all duration-300"
                                                     style="width: 0%">
                                                </div>
                                            </div>
                                            <p class="text-xs text-gray-400 text-center mt-1"
                                               id="clap-progress-text">
                                                0/{{ $maxClaps }}
                                            </p>
                                        </div>
                                    @endif
                                </div>

                            @else
                                <div class="flex flex-col items-center gap-1">
                                    <span class="text-3xl">👏</span>
                                    <p class="text-lg font-bold text-gray-800 dark:text-white">
                                        {{ number_format($totalClaps) }}
                                    </p>
                                    <p class="text-xs text-gray-400">
                                        {{ Str::plural('clap', $totalClaps) }} on your post
                                    </p>
                                </div>
                            @endif

                        @else
                            <div class="flex flex-col items-center gap-2">
                                <a href="{{ route('login') }}"
                                   class="w-16 h-16 rounded-full border-2 border-indigo-200
                                          dark:border-indigo-800 flex items-center justify-center
                                          text-2xl hover:bg-indigo-50 dark:hover:bg-indigo-950
                                          hover:border-indigo-400 transition-all duration-200">
                                    👏
                                </a>
                                <p class="text-lg font-bold text-gray-800 dark:text-white">
                                    {{ number_format($totalClaps) }}
                                </p>
                                <p class="text-xs text-gray-400">
                                    <a href="{{ route('login') }}"
                                       class="text-indigo-500 hover:underline">Log in</a>
                                    to clap
                                </p>
                            </div>
                        @endauth

                    </div>
                </div>

                {{-- Tags --}}
                @if($post->tags->isNotEmpty())
                    <div class="flex flex-wrap items-center gap-2 pt-6 border-t
                                border-gray-100 dark:border-gray-800">
                        <span class="text-xs font-semibold text-gray-400 uppercase tracking-wide mr-1">
                            Tags:
                        </span>
                        @foreach($post->tags as $tag)
                            <a href="{{ route('blog.tag', $tag->slug) }}"
                               class="px-3 py-1 text-xs font-medium rounded-full
                                      bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400
                                      hover:bg-indigo-100 dark:hover:bg-indigo-950
                                      hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                                # {{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                @endif


            </div>
            {{-- End Main Article --}}

            {{-- =============================================
                 RIGHT SIDEBAR
                 sticky top-24 keeps it fixed while scrolling.
                 top-24 = 96px — adjust if your navbar is taller.
            ============================================= --}}
            <aside class="space-y-6">

                <div class="lg:sticky lg:top-24 space-y-6 lg:max-h-[calc(100vh-7rem)] lg:overflow-y-auto lg:pr-1">

                    {{-- ==========================================
                         TABLE OF CONTENTS
                         hidden by default — JavaScript shows it
                         only when the post has 2+ headings.
                    ========================================== --}}
                    <div id="toc-wrapper"
                         class="hidden bg-white dark:bg-gray-900
                                border border-gray-100 dark:border-gray-800
                                rounded-2xl overflow-hidden">

                        {{-- TOC Header --}}
                        <div class="flex items-center justify-between px-4 py-3
                                    border-b border-gray-100 dark:border-gray-800">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-indigo-500" fill="none"
                                     stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="2" d="M4 6h16M4 10h16M4 14h10"/>
                                </svg>
                                <h3 class="text-sm font-semibold text-gray-900 dark:text-white">
                                    Contents
                                </h3>
                            </div>
                            <span data-toc-count
                                  class="text-xs text-gray-400 dark:text-gray-500">
                            </span>
                        </div>

                        {{-- TOC List — JavaScript fills this --}}
                        <div class="px-3 py-3 max-h-[50vh] overflow-y-auto">
                            <nav data-toc-list aria-label="Table of contents">
                            </nav>
                        </div>

                    </div>
                    {{-- End TOC --}}

                    {{-- ==========================================
                         AUTHOR CARD
                    ========================================== --}}
                    <div class="bg-white dark:bg-gray-900 rounded-2xl border
                                border-gray-100 dark:border-gray-800 p-5 text-center">

                        <a href="{{ route('author.profile', $post->user->username ?? $post->user->id) }}">
                            <img src="{{ $post->user->avatar_url }}"
                                 alt="{{ $post->user->name }}"
                                 class="w-16 h-16 rounded-full object-cover border-4
                                        border-indigo-100 dark:border-gray-700 mx-auto mb-3
                                        hover:opacity-80 transition-opacity">
                        </a>

                        <a href="{{ route('author.profile', $post->user->username ?? $post->user->id) }}"
                           class="font-semibold text-gray-900 dark:text-white
                                  hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                            {{ $post->user->display_name }}
                        </a>

                        @if($post->user->bio)
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 leading-relaxed">
                                {{ $post->user->bio }}
                            </p>
                        @endif

                        <div class="mt-3 pt-3 border-t border-gray-50 dark:border-gray-800 space-y-1">
                            <span class="text-xs text-gray-400 block">
                                {{ $post->user->posts()->published()->count() }}
                                {{ Str::plural('article', $post->user->posts()->published()->count()) }} published
                            </span>
                            <a href="{{ route('author.profile', $post->user->username ?? $post->user->id) }}"
                               class="text-xs text-indigo-600 dark:text-indigo-400 hover:underline">
                                View all articles →
                            </a>
                        </div>
                    </div>

                    {{-- ==========================================
                         CATEGORIES & TAGS SIDEBAR
                    ========================================== --}}
{{--                    @include('frontend.partials._sidebar')--}}

                    {{-- ==========================================
                         SHARE
                    ========================================== --}}
                    <div class="bg-white dark:bg-gray-900 rounded-2xl border
                                border-gray-100 dark:border-gray-800 p-5">
                        <h3 class="font-display font-bold text-gray-900 dark:text-white text-base mb-4">
                            Share
                        </h3>
                        <div class="flex gap-2">
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($post->title) }}"
                               target="_blank"
                               class="flex-1 py-2 text-xs font-medium text-center rounded-xl
                                      bg-sky-50 dark:bg-sky-950 text-sky-600 dark:text-sky-400
                                      hover:bg-sky-100 transition-colors">
                                Twitter/X
                            </a>
                            <button onclick="navigator.clipboard.writeText('{{ request()->url() }}'); this.textContent='Copied!';"
                                    class="flex-1 py-2 text-xs font-medium text-center rounded-xl
                                           bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400
                                           hover:bg-gray-200 transition-colors">
                                Copy Link
                            </button>
                        </div>
                    </div>

                </div>
                {{-- End sticky wrapper --}}

            </aside>
            {{-- End Sidebar --}}

        </div>
        {{-- End main grid --}}


        {{-- COMMENTS: their own grid row, so the sticky sidebar above is never stretched when replies open --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 mt-14">

            <div class="lg:col-span-2">
                {{-- PASTE the <section id="comments"> ... </section> block you cut in step (a) HERE --}}

                {{-- =============================================
                    COMMENTS SECTION
               ============================================= --}}
                <section id="comments" class="pt-2" data-post-id="{{ $post->id }}">
                    <h2 class="font-display text-2xl font-bold text-gray-900 dark:text-white mb-6">
                        Comments
                        <span id="comment-count"
                              class="ml-1 px-2 py-0.5
                                     bg-indigo-50 dark:bg-indigo-950
                                     text-indigo-600 dark:text-indigo-400
                                     text-xs font-medium rounded-full">
<<<<<<< HEAD
                            {{ $commentCount }}
=======
                           {{ $commentCount ?? $post->comments()->approved()->count() }}
>>>>>>> 7bc20e38b10380bda29ecc8b9cecf9be150b6a61
                        </span>
                    </h2>


                    @auth
                        @if(!auth()->user()->hasVerifiedEmail())
                            <div class="mb-8 px-5 py-4 bg-amber-50 dark:bg-amber-950
                                        border border-amber-200 dark:border-amber-800 rounded-2xl">
                                <p class="text-sm font-semibold text-amber-800 dark:text-amber-300 mb-1">
                                    ✉️ Verify your email to join the conversation
                                </p>
                                <p class="text-sm text-amber-700 dark:text-amber-400 mb-3">
                                    Please check your inbox and click the verification link we sent you.
                                </p>
                                <form method="POST" action="{{ route('verification.send') }}" class="inline">
                                    @csrf
                                    <button type="submit"
                                            class="text-xs font-semibold text-amber-700 dark:text-amber-300
                                                   underline hover:no-underline">
                                        Resend verification email
                                    </button>
                                </form>
                            </div>
                        @else
                            <form id="comment-form" class="mb-8" novalidate>
                                @csrf
                                <input type="hidden" name="post_id" value="{{ $post->id }}">

                                @unless($commentsOpen)
                                    <div class="mb-3 flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm
                                                bg-gray-50 dark:bg-gray-900
                                                border border-gray-200 dark:border-gray-700
                                                text-gray-500 dark:text-gray-400">
                                        🔒 Comments are currently closed.
                                    </div>
                                @endunless

                                <div class="flex gap-3">
                                    <img src="{{ auth()->user()->avatar_url }}"
                                         alt="{{ auth()->user()->name }}"
                                         class="w-9 h-9 rounded-full object-cover border-2
                                                border-indigo-100 dark:border-gray-700 shrink-0 mt-1">
                                    <div class="flex-1 space-y-3">
                                    <textarea id="comment-content"
                                              name="content"
                                              rows="3"
                                              maxlength="1000"
                                              @disabled(! $commentsOpen)
                                              placeholder="{{ $commentsOpen ? 'Share your thoughts...' : 'Comments are currently closed.' }}"
                                              class="w-full border border-gray-200 dark:border-gray-700
                                                     rounded-2xl px-4 py-3 text-sm
                                                     bg-white dark:bg-gray-900
                                                     text-gray-700 dark:text-gray-300
                                                     placeholder-gray-400 dark:placeholder-gray-600
                                                     focus:outline-none focus:ring-2 focus:ring-indigo-300
                                                     dark:focus:ring-indigo-700
                                                     resize-none transition-all
                                                     disabled:opacity-60 disabled:cursor-not-allowed
                                                     disabled:bg-gray-50 dark:disabled:bg-gray-800"></textarea>
                                        <p id="comment-error" class="text-red-500 text-xs hidden"></p>
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs text-gray-400">
                                                <span id="char-count">0</span>/1000
                                            </span>
                                            <button type="submit"
                                                    id="comment-submit-btn"
                                                    @disabled(! $commentsOpen)
                                                    class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700
                                                           text-white text-sm font-medium rounded-xl
                                                           transition-colors disabled:opacity-50
                                                           disabled:cursor-not-allowed disabled:hover:bg-indigo-600">
                                                {{ $commentsOpen ? 'Post Comment' : 'Comments closed' }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        @endif
                    @else
                        <div class="mb-8 px-5 py-4 bg-gray-50 dark:bg-gray-900
                                     border border-gray-200 dark:border-gray-700 rounded-2xl">
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                @if($commentsOpen)
                                    <a href="{{ route('login') }}"
                                       class="text-indigo-600 dark:text-indigo-400 font-semibold hover:underline">
                                        Log in
                                    </a>
                                    to join the conversation.
                                @else
                                    🔒 Comments are currently closed.
                                @endif
                            </p>
                        </div>
                    @endauth

                     Comments list
                    <div id="comments-list" class="space-y-5">
                        @forelse($comments as $comment)
                            @include('frontend.partials._comment', compact('comment'))
                        @empty
                            <p id="no-comments-msg"
                               class="text-sm text-gray-400 dark:text-gray-500 text-center py-4">
                                No comments yet. Be the first to comment!
                            </p>
                        @endforelse
                    </div>

                </section>
            </div>

            <aside class="space-y-6">
                @include('frontend.partials._sidebar')
            </aside>

        </div>


        {{-- Related Posts --}}
        @if($relatedPosts->isNotEmpty())
            <div class="mt-16 pt-10 border-t border-gray-100 dark:border-gray-800">
                <h2 class="font-display text-2xl font-bold text-gray-900 dark:text-white mb-6">
                    Related Articles
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($relatedPosts as $relatedPost)
                        @include('frontend.partials._post-card', ['post' => $relatedPost])
                    @endforeach
                </div>
            </div>
        @endif

    </div>
    {{-- End max-w-7xl --}}

    {{-- =============================================
         MOBILE TOC TOGGLE
         Only visible below lg breakpoint.
         Floating button in bottom-right corner.
    ============================================= --}}
    <div class="lg:hidden">

        {{-- Floating button — hidden until user scrolls 300px --}}
        <button
            id="mobile-toc-toggle"
            type="button"
            class="fixed bottom-6 right-6 z-40 hidden
                   w-12 h-12 rounded-full shadow-lg
                   bg-indigo-600 hover:bg-indigo-700
                   text-white flex items-center justify-center
                   transition-all duration-200"
            aria-label="Toggle table of contents">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 6h16M4 10h16M4 14h10"/>
            </svg>
        </button>

        {{-- Mobile overlay panel --}}
        <div id="mobile-toc-overlay"
             class="hidden fixed inset-0 z-50 bg-black bg-opacity-50"
             role="dialog"
             aria-modal="true">

            <div class="absolute right-0 top-0 bottom-0 w-72 max-w-[85vw]
                        bg-white dark:bg-gray-900 shadow-xl flex flex-col">

                <div class="flex items-center justify-between px-4 py-4
                            border-b border-gray-100 dark:border-gray-800">
                    <h3 class="font-semibold text-gray-900 dark:text-white">
                        Contents
                    </h3>
                    <button id="mobile-toc-close"
                            class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto px-3 py-3">
                    <nav id="mobile-toc-list" aria-label="Table of contents mobile">
                    </nav>
                </div>

            </div>
        </div>

    </div>
    {{-- End Mobile TOC --}}

    {{-- =============================================
         JAVASCRIPT SECTION
    ============================================= --}}

    {{-- Comment Form JS --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            const form        = document.getElementById('comment-form');
            const textarea    = document.getElementById('comment-content');
            const submitBtn   = document.getElementById('comment-submit-btn');
            const errorMsg    = document.getElementById('comment-error');
            const commentList = document.getElementById('comments-list');
            const countBadge  = document.getElementById('comment-count');
            const charCount   = document.getElementById('char-count');
            const noMsg       = document.getElementById('no-comments-msg');

            if (textarea) {
                textarea.addEventListener('input', function () {
                    if (charCount) charCount.textContent = this.value.length;
                });
            }

            if (form) {
                form.addEventListener('submit', async function (e) {
                    e.preventDefault();

                    const formData = new FormData(form);

                    submitBtn.disabled    = true;
                    submitBtn.textContent = 'Posting...';
                    errorMsg.classList.add('hidden');
                    errorMsg.textContent = '';

                    try {
                        const response = await fetch('{{ route('comments.store') }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN':     csrfToken,
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept':           'application/json',
                            },
                            body: formData,
                        });

                        const data = await response.json();

                        if (response.ok && data.success) {
                            if (noMsg) noMsg.remove();
                            commentList.insertAdjacentHTML('afterbegin', data.html);
                            countBadge.textContent = data.count;
                            textarea.value = '';
                            if (data.pending && window.toast) toast.info(data.message);
                            if (charCount) charCount.textContent = '0';

                        } else if (response.status === 422) {
                            const firstError = Object.values(data.errors)[0][0];
                            errorMsg.textContent = firstError;
                            errorMsg.classList.remove('hidden');
                        } else {
                            errorMsg.textContent = data.message || 'Something went wrong.';
                            errorMsg.classList.remove('hidden');
                        }

                    } catch (err) {
                        errorMsg.textContent = 'Network error. Please check your connection.';
                        errorMsg.classList.remove('hidden');
                    } finally {
                        submitBtn.disabled    = false;
                        submitBtn.textContent = 'Post Comment';
                    }
                });
            }

            if (commentList) {
                commentList.addEventListener('click', async function (e) {

                    // closest(): the button now contains an icon, so e.target may be the icon
                    const deleteBtn = e.target.closest('.delete-comment-btn');
                    if (!deleteBtn) return;
                    if (!confirm('Delete this comment?')) return;

                    const commentId = deleteBtn.dataset.commentId;
                    const commentEl = document.querySelector(`.comment-item[data-comment-id="${commentId}"]`);

                    try {
                        const response = await fetch(`/comments/${commentId}`, {
                            method:  'DELETE',
                            headers: {
                                'X-CSRF-TOKEN':     csrfToken,
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept':           'application/json',
                                'Content-Type':     'application/json',
                            },
                        });

                        const data = await response.json().catch(() => ({}));

                        if (response.ok && data.success) {
                            toast.success(data.message || 'Comment deleted.');

                            if (commentEl) {
                                commentEl.style.transition = 'opacity 0.3s ease';
                                commentEl.style.opacity    = '0';
                            }

                            setTimeout(() => {
<<<<<<< HEAD
                                commentEl.remove();
                                const currentCount = parseInt(countBadge.textContent) || 0;
                                countBadge.textContent = (typeof data.count === 'number') ? data.count : Math.max(0, currentCount - 1);
=======
                                commentEl?.remove();

                                // The server count includes replies that were deleted with the comment
                                countBadge.textContent = (typeof data.count === 'number')
                                    ? data.count
                                    : Math.max(0, (parseInt(countBadge.textContent) || 0) - 1);

>>>>>>> 7bc20e38b10380bda29ecc8b9cecf9be150b6a61
                                if (commentList.querySelectorAll('.comment-item').length === 0) {
                                    commentList.innerHTML =
                                        '<p id="no-comments-msg" class="text-sm text-gray-400 dark:text-gray-500 text-center py-4">No comments yet. Be the first to comment!</p>';
                                }
                            }, 300);
                        } else {
                            toast.error(data.message || 'Could not delete comment.');
                        }

                    } catch (err) {
                        toast.error('Network error. Please try again.');
                    }
                });
            }

            /*
            |----------------------------------------------------------------------
            | Comment Like — AJAX toggle
            |----------------------------------------------------------------------
            | We use event delegation on commentList so this works for comments
            | added dynamically via AJAX (new comments posted without page reload).
            |
            | FLOW per click:
            |   1. Read current state from data-liked attribute
            |   2. Optimistically update the UI immediately (feels instant)
            |   3. Send request to server
            |   4. On success: update data-liked with server response
            |   5. On failure: revert the optimistic update
            */
            if (commentList) {
                commentList.addEventListener('click', async function (e) {

                    const likeBtn = e.target.closest('.like-btn');
                    if (!likeBtn) return;

                    const commentId  = likeBtn.dataset.commentId;
                    const isLiked    = likeBtn.dataset.liked === 'true';
                    const countEl    = likeBtn.querySelector('.like-count');
                    const iconEl     = likeBtn.querySelector('.like-icon');

                    /*
                    | Current count from the DOM.
                    | parseInt with fallback to 0 handles empty string (count hidden when 0).
                    */
                    const currentCount = parseInt(countEl.textContent) || 0;

                    /*
                    |------------------------------------------------------------------
                    | Optimistic UI update — change the icon and count immediately.
                    |
                    | WHY optimistic?
                    | If we wait for the server response, there is a noticeable delay
                    | between click and visual feedback. Optimistic updates make the
                    | interaction feel instant — we revert if the server fails.
                    |------------------------------------------------------------------
                    */
                    if (isLiked) {
                        /*
                        | Currently liked → optimistically unlike
                        */
                        setUnlikedState(likeBtn, iconEl, countEl, currentCount - 1);
                    } else {
                        /*
                        | Currently not liked → optimistically like
                        */
                        setLikedState(likeBtn, iconEl, countEl, currentCount + 1);
                    }

                    /*
                    | Animate the heart with a quick scale pulse
                    */
                    iconEl.style.transform = 'scale(1.4)';
                    setTimeout(() => { iconEl.style.transform = 'scale(1)'; }, 200);

                    try {
                        const response = await fetch(`/comments/${commentId}/like`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN':     csrfToken,
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept':           'application/json',
                                'Content-Type':     'application/json',
                            },
                        });

                        const data = await response.json();

                        if (response.ok && data.success) {
                            /*
                            | Server confirmed — update with real count from DB.
                            | The count may differ from our optimistic value if
                            | another user liked at the same moment.
                            */
                            if (data.liked) {
                                setLikedState(likeBtn, iconEl, countEl, data.count);
                            } else {
                                setUnlikedState(likeBtn, iconEl, countEl, data.count);
                            }
                        } else {
                            /*
                            | Server rejected (e.g. self-like attempt via API).
                            | Revert the optimistic update.
                            */
                            if (isLiked) {
                                setLikedState(likeBtn, iconEl, countEl, currentCount);
                            } else {
                                setUnlikedState(likeBtn, iconEl, countEl, currentCount);
                            }
                        }

                    } catch (err) {
                        /*
                        | Network error — revert optimistic update.
                        */
                        console.error('Like error:', err);
                        if (isLiked) {
                            setLikedState(likeBtn, iconEl, countEl, currentCount);
                        } else {
                            setUnlikedState(likeBtn, iconEl, countEl, currentCount);
                        }
                    }
                });
            }

            /*
            |--------------------------------------------------------------------------
            | setLikedState() — Update button to "liked" appearance
            |--------------------------------------------------------------------------
            */
            function setLikedState(btn, iconEl, countEl, count) {
                btn.dataset.liked = 'true';

                /*
                | Switch to filled heart SVG
                */
                iconEl.setAttribute('fill', 'currentColor');
                iconEl.setAttribute('stroke', 'none');
                iconEl.innerHTML = '<path d="M12 21.593c-5.63-5.539-11-10.297-11-14.402C1 3.518 2.995 2 5 2c1.557 0 3.064.749 4 2 .937-1.25 2.443-2 4-2 2.006 0 4 1.518 4 5.191 0 4.104-5.369 8.862-11 14.402z"/>';

                /*
                | Switch to red color
                */
                btn.classList.remove('text-gray-400', 'dark:text-gray-500',
                    'hover:text-red-400', 'dark:hover:text-red-400');
                btn.classList.add('text-red-500', 'dark:text-red-400');

                /*
                | Update count — hide if zero
                */
                countEl.textContent = count > 0 ? count : '';
            }

            /*
            |--------------------------------------------------------------------------
            | setUnlikedState() — Update button to "not liked" appearance
            |--------------------------------------------------------------------------
            */
            function setUnlikedState(btn, iconEl, countEl, count) {
                btn.dataset.liked = 'false';

                /*
                | Switch to outline heart SVG
                */
                iconEl.setAttribute('fill', 'none');
                iconEl.setAttribute('stroke', 'currentColor');
                iconEl.setAttribute('stroke-width', '2');
                iconEl.setAttribute('stroke-linecap', 'round');
                iconEl.setAttribute('stroke-linejoin', 'round');
                iconEl.innerHTML = '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>';

                /*
                | Switch to gray color with red hover
                */
                btn.classList.remove('text-red-500', 'dark:text-red-400');
                btn.classList.add('text-gray-400', 'dark:text-gray-500',
                    'hover:text-red-400', 'dark:hover:text-red-400');

                /*
                | Update count — hide if zero
                */
                countEl.textContent = count > 0 ? count : '';
            }



        });
    </script>

    {{-- Clap Button JS --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const clapBtn   = document.getElementById('clap-btn');
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

            if (!clapBtn) return;

            const postId          = clapBtn.dataset.postId;
            let   userClaps       = parseInt(clapBtn.dataset.userClaps);
            const maxClaps        = parseInt(clapBtn.dataset.maxClaps);
            const totalClapCount  = document.getElementById('total-clap-count');
            const userClapCount   = document.getElementById('user-clap-count');
            const clapProgress    = document.getElementById('clap-progress');
            const clapProgressText = document.getElementById('clap-progress-text');
            const clapProgressWrap = document.getElementById('clap-progress-wrapper');
            const clapEmoji       = document.getElementById('clap-emoji');
            let   isRequesting    = false;

            clapBtn.addEventListener('click', async function () {
                if (isRequesting || clapBtn.disabled) return;
                isRequesting = true;

                userClaps++;
                const optimisticTotal = parseInt(totalClapCount.textContent.replace(/,/g, '')) + 1;

                clapEmoji.style.transform = 'scale(1.4) translateY(-4px)';
                setTimeout(() => { clapEmoji.style.transform = ''; }, 150);

                if (userClapCount) {
                    userClapCount.textContent = userClaps >= maxClaps ? 'Max' : '+' + userClaps;
                }

                totalClapCount.textContent = optimisticTotal.toLocaleString();

                if (clapProgressWrap) clapProgressWrap.style.display = 'block';
                if (clapProgress) {
                    clapProgress.style.width = Math.min(100, (userClaps / maxClaps) * 100) + '%';
                }
                if (clapProgressText) {
                    clapProgressText.textContent = userClaps + '/' + maxClaps;
                }

                try {
                    const response = await fetch(`/posts/${postId}/clap`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN':     csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type':     'application/json',
                        },
                    });

                    const data = await response.json();

                    if (response.ok && data.success) {
                        totalClapCount.textContent = parseInt(data.total_claps).toLocaleString();

                        if (userClapCount) {
                            userClapCount.textContent = data.maxed ? 'Max' : '+' + data.user_claps;
                        }
                        if (clapProgress) {
                            clapProgress.style.width = Math.min(100, (data.user_claps / maxClaps) * 100) + '%';
                        }
                        if (clapProgressText) {
                            clapProgressText.textContent = data.user_claps + '/' + maxClaps;
                        }

                        if (data.maxed) {
                            clapBtn.disabled = true;
                            clapBtn.classList.remove(
                                'border-indigo-200', 'hover:border-indigo-400',
                                'hover:bg-indigo-50', 'cursor-pointer', 'active:scale-95'
                            );
                            clapBtn.classList.add('border-gray-200', 'cursor-not-allowed', 'opacity-60');
                            if (userClapCount) {
                                userClapCount.classList.remove('text-indigo-600');
                                userClapCount.classList.add('text-gray-400');
                            }
                        }
                    } else {
                        userClaps--;
                        totalClapCount.textContent =
                            (parseInt(totalClapCount.textContent.replace(/,/g, '')) - 1).toLocaleString();
                    }
                } catch (error) {
                    userClaps--;
                    totalClapCount.textContent =
                        (parseInt(totalClapCount.textContent.replace(/,/g, '')) - 1).toLocaleString();
                    console.error('Network error:', error);
                } finally {
                    isRequesting = false;
                }
            });
        });
    </script>

    {{-- Bookmark Button JS --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const bookmarkBtn = document.getElementById('bookmark-btn');
            const csrfToken   = document.querySelector('meta[name="csrf-token"]')?.content;

            if (!bookmarkBtn) return;

            const postId       = bookmarkBtn.dataset.postId;
            let   isBookmarked = bookmarkBtn.dataset.bookmarked === 'true';
            let   isRequesting = false;

            const bookmarkLabel = document.getElementById('bookmark-label');
            const bookmarkIcon  = bookmarkBtn.querySelector('svg');

            function updateButtonState(saved) {
                if (saved) {
                    bookmarkBtn.classList.remove(
                        'bg-white', 'dark:bg-gray-900', 'border-gray-200',
                        'dark:border-gray-700', 'text-gray-600', 'dark:text-gray-400',
                        'hover:border-indigo-300', 'dark:hover:border-indigo-700',
                        'hover:text-indigo-600', 'dark:hover:text-indigo-400'
                    );
                    bookmarkBtn.classList.add(
                        'bg-indigo-600', 'border-indigo-600', 'text-white', 'hover:bg-indigo-700'
                    );
                    bookmarkIcon.setAttribute('fill', 'currentColor');
                    bookmarkLabel.textContent = 'Saved';
                } else {
                    bookmarkBtn.classList.remove(
                        'bg-indigo-600', 'border-indigo-600', 'text-white', 'hover:bg-indigo-700'
                    );
                    bookmarkBtn.classList.add(
                        'bg-white', 'dark:bg-gray-900', 'border-gray-200',
                        'dark:border-gray-700', 'text-gray-600', 'dark:text-gray-400',
                        'hover:border-indigo-300', 'dark:hover:border-indigo-700',
                        'hover:text-indigo-600', 'dark:hover:text-indigo-400'
                    );
                    bookmarkIcon.setAttribute('fill', 'none');
                    bookmarkLabel.textContent = 'Save';
                }
            }

            bookmarkBtn.addEventListener('click', async function () {
                if (isRequesting) return;
                isRequesting = true;

                isBookmarked = !isBookmarked;
                updateButtonState(isBookmarked);

                try {
                    const response = await fetch('/bookmarks', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN':     csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type':     'application/json',
                        },
                        body: JSON.stringify({ post_id: postId }),
                    });

                    const data = await response.json();

                    if (response.ok && data.success) {
                        isBookmarked = data.bookmarked;
                        updateButtonState(isBookmarked);
                    } else {
                        isBookmarked = !isBookmarked;
                        updateButtonState(isBookmarked);
                    }
                } catch (error) {
                    isBookmarked = !isBookmarked;
                    updateButtonState(isBookmarked);
                    console.error('Network error:', error);
                } finally {
                    isRequesting = false;
                }
            });
        });
    </script>

    {{-- Mobile TOC JS --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggle     = document.getElementById('mobile-toc-toggle');
            const overlay    = document.getElementById('mobile-toc-overlay');
            const closeBtn   = document.getElementById('mobile-toc-close');
            const mobileList = document.getElementById('mobile-toc-list');

            if (!toggle || !overlay) return;

            // Show floating button after scrolling 300px
            window.addEventListener('scroll', function () {
                const tocWrapper = document.getElementById('toc-wrapper');
                // Only show if TOC has content (post has headings)
                if (tocWrapper && !tocWrapper.classList.contains('hidden')) {
                    toggle.classList.toggle('hidden', window.scrollY <= 300);
                }
            }, { passive: true });

            function openMobileToc() {
                // Clone desktop TOC content into mobile panel
                const desktopList = document.querySelector('[data-toc-list]');
                if (desktopList && mobileList) {
                    mobileList.innerHTML = desktopList.innerHTML;
                }
                overlay.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }

            function closeMobileToc() {
                overlay.classList.add('hidden');
                document.body.style.overflow = '';
            }

            toggle.addEventListener('click', openMobileToc);
            closeBtn?.addEventListener('click', closeMobileToc);

            overlay.addEventListener('click', function (e) {
                if (e.target === overlay) closeMobileToc();
            });

            overlay.addEventListener('click', function (e) {
                if (e.target.closest('[data-toc-link]')) closeMobileToc();
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeMobileToc();
            });
        });
    </script>

    <script>
        /*
        |--------------------------------------------------------------------------
        | Reactions JavaScript
        |--------------------------------------------------------------------------
        */
        document.addEventListener('DOMContentLoaded', function () {

            const container  = document.getElementById('reactions-container');
            if (!container) return;

            const csrfToken  = document.querySelector('meta[name="csrf-token"]')?.content;
            const postId     = container.dataset.postId;
            const buttons    = container.querySelectorAll('.reaction-btn');
            const totalEl    = document.getElementById('reactions-total');

            /*
            | Track which reaction is currently active for this user.
            | Read from data attribute set by blade (server state).
            */
            let activeType = container.dataset.userReaction || null;

            /*
            | isRequesting prevents double-clicks from sending multiple requests.
            */
            let isRequesting = false;

            buttons.forEach(function (button) {
                button.addEventListener('click', async function () {

                    /*
                    | Do not process if already waiting for a response
                    | or if button is disabled (guest user).
                    */
                    if (isRequesting || button.disabled) return;
                    isRequesting = true;

                    const clickedType = button.dataset.reactionType;

                    try {
                        const response = await fetch(`/posts/${postId}/react`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN':  csrfToken,
                                'Content-Type':  'application/json',
                                'Accept':        'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: JSON.stringify({ type: clickedType }),
                        });

                        const data = await response.json();

                        if (response.ok && data.success) {
                            /*
                            | Update the active type tracking variable.
                            | null means no reaction (was toggled off).
                            */
                            activeType = data.active_type;

                            /*
                            | Update all button counts and active states.
                            */
                            updateReactionUI(data.counts, data.active_type, data.total);
                        }

                    } catch (err) {
                        console.error('Reaction error:', err);
                    } finally {
                        isRequesting = false;
                    }
                });
            });

            /*
            |--------------------------------------------------------------------------
            | updateReactionUI() — Refresh all buttons after server response
            |--------------------------------------------------------------------------
            */
            function updateReactionUI(counts, activeType, total) {

                buttons.forEach(function (btn) {
                    const type     = btn.dataset.reactionType;
                    const countEl  = btn.querySelector(`[data-reaction-count="${type}"]`);
                    const isActive = activeType === type;

                    /*
                    | Update the count display.
                    | Show empty string instead of "0" to keep the UI clean.
                    */
                    if (countEl) {
                        countEl.textContent = counts[type] > 0 ? counts[type] : '';
                    }

                    /*
                    | Update active/inactive border and background styling.
                    */
                    if (isActive) {
                        btn.classList.add(
                            'border-indigo-400', 'dark:border-indigo-500',
                            'bg-indigo-50', 'dark:bg-indigo-950', 'scale-105'
                        );
                        btn.classList.remove(
                            'border-gray-200', 'dark:border-gray-700',
                            'bg-white', 'dark:bg-gray-900'
                        );
                        if (countEl) {
                            countEl.classList.add('text-indigo-600', 'dark:text-indigo-400');
                            countEl.classList.remove('text-gray-500', 'dark:text-gray-400');
                        }
                    } else {
                        btn.classList.remove(
                            'border-indigo-400', 'dark:border-indigo-500',
                            'bg-indigo-50', 'dark:bg-indigo-950', 'scale-105'
                        );
                        btn.classList.add(
                            'border-gray-200', 'dark:border-gray-700',
                            'bg-white', 'dark:bg-gray-900'
                        );
                        if (countEl) {
                            countEl.classList.remove('text-indigo-600', 'dark:text-indigo-400');
                            countEl.classList.add('text-gray-500', 'dark:text-gray-400');
                        }
                    }
                });

                /*
                | Update total reactions text
                */
                if (totalEl) {
                    totalEl.textContent = total > 0
                        ? number_format(total) + (total === 1 ? ' reaction' : ' reactions')
                        : 'Be the first to react';
                }
            }

            /*
            | Simple number formatter matching PHP's number_format()
            */
            function number_format(n) {
                return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            }
        });
    </script>


    <script>
        /*
        | Reading List Dropdown
        */
        (function () {
            const btn     = document.getElementById('reading-list-btn');
            const panel   = document.getElementById('reading-list-panel');
            const itemsEl = document.getElementById('reading-list-items');

            if (!btn || !panel) return;

            const postId    = {{ $post->id }};
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            let   loaded    = false;

            /*
            | Open/close the dropdown.
            */
            btn.addEventListener('click', async function (e) {
                e.stopPropagation();
                panel.classList.toggle('hidden');

                /*
                | Load lists only once per page visit.
                */
                if (!loaded) {
                    loaded = true;
                    await loadLists();
                }
            });

            document.addEventListener('click', function () {
                panel.classList.add('hidden');
            });

            panel.addEventListener('click', e => e.stopPropagation());

            /*
            | Fetch user's lists and render them in the dropdown.
            */
            async function loadLists() {
                try {
                    const response = await fetch(
                        `/reading-lists/user-lists?post_id=${postId}`,
                        {
                            headers: {
                                'Accept':           'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                        }
                    );

                    const data = await response.json();

                    if (!data.lists || data.lists.length === 0) {
                        itemsEl.innerHTML =
                            '<p class="px-4 py-3 text-xs text-gray-400 dark:text-gray-500">' +
                            'No lists yet. <a href="/reading-lists" class="text-indigo-500 underline">Create one</a>.' +
                            '</p>';
                        return;
                    }

                    itemsEl.innerHTML = data.lists.map(list => `
                <button type="button"
                        data-list-id="${list.id}"
                        class="list-toggle-btn w-full flex items-center justify-between
                               px-4 py-2.5 text-sm text-left
                               hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                    <span class="text-gray-700 dark:text-gray-300 font-medium truncate">
                        ${escapeHtml(list.name)}
                    </span>
                    <span class="flex items-center gap-2 shrink-0 ml-2">
                        <span class="text-xs text-gray-400 dark:text-gray-500">
                            ${list.count} posts
                        </span>
                        ${list.in_list
                        ? '<svg class="check-icon w-4 h-4 text-indigo-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>'
                        : '<svg class="check-icon w-4 h-4 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>'
                    }
                    </span>
                </button>
            `).join('');

                    /*
                    | Bind toggle events to list buttons.
                    */
                    itemsEl.querySelectorAll('.list-toggle-btn').forEach(listBtn => {
                        listBtn.addEventListener('click', async function () {
                            const listId   = this.dataset.listId;
                            const checkIcon = this.querySelector('.check-icon');

                            try {
                                const res = await fetch(`/reading-lists/${listId}/items`, {
                                    method:  'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': csrfToken,
                                        'Content-Type': 'application/json',
                                        'Accept':       'application/json',
                                    },
                                    body: JSON.stringify({ post_id: postId }),
                                });

                                const result = await res.json();

                                if (res.ok && result.success) {
                                    /*
                                    | Update the icon based on new in_list state.
                                    */
                                    if (result.in_list) {
                                        checkIcon.outerHTML = '<svg class="check-icon w-4 h-4 text-indigo-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>';
                                    } else {
                                        checkIcon.outerHTML = '<svg class="check-icon w-4 h-4 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>';
                                    }
                                }
                            } catch (err) {
                                console.error('Reading list toggle error:', err);
                            }
                        });
                    });

                } catch (err) {
                    itemsEl.innerHTML =
                        '<p class="px-4 py-3 text-xs text-red-400">Failed to load lists.</p>';
                }
            }

            function escapeHtml(str) {
                return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
            }

        })();
    </script>

    <script>
        document.addEventListener('click', async function (e) {
            const btn = e.target.closest('.report-comment-btn');
            if (!btn || btn.disabled) return;
            if (!confirm('Report this comment as inappropriate?')) return;

            btn.disabled = true;

            try {
                const res = await fetch('/comments/' + btn.dataset.commentId + '/flag', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                const data = await res.json().catch(() => ({}));

                if (res.ok && data.success) {
                    const label = btn.querySelector('[data-label]');
                    if (label) label.textContent = 'Reported';
                    toast.success(data.message);
                } else {
                    btn.disabled = false;
                    toast.error(data.message || 'Could not report this comment.');
                }
            } catch (err) {
                btn.disabled = false;
                toast.error('Network error. Please try again.');
            }
        });
    </script>


<<<<<<< HEAD



    <style>
        /* The reply form opens with a smooth height + fade, and closes the same way */
        .reply-slot { display: grid; grid-template-rows: 0fr; opacity: 0;
            transition: grid-template-rows .3s cubic-bezier(.2,.8,.2,1), opacity .22s ease; }
        .reply-slot.is-open { grid-template-rows: 1fr; opacity: 1; }
        .reply-slot-inner { overflow: hidden; min-height: 0; }

        .replies:not(:has(> .comment-item)) { display: none; }

        .reply-enter { animation: reply-in .32s cubic-bezier(.2,.8,.2,1); }
        @keyframes reply-in { from { opacity: 0; transform: translateY(-8px); } to { opacity: 1; transform: none; } }

        @media (prefers-reduced-motion: reduce) {
            .reply-slot, .reply-enter { transition-duration: .01ms; animation-duration: .01ms; }
        }
=======
    <style>
        /* Three-dot menu: fades and scales in from the corner */
        .comment-menu { position: absolute; right: 0; top: calc(100% + 6px); z-index: 30; min-width: 10rem;
            padding: .25rem; border-radius: .75rem;
            box-shadow: 0 14px 34px -12px rgba(17,24,39,.35);
            opacity: 0; visibility: hidden; transform: translateY(-4px) scale(.97); transform-origin: top right;
            transition: opacity .15s ease, transform .15s ease, visibility 0s linear .15s; }
        .comment-menu.is-open { opacity: 1; visibility: visible; transform: none;
            transition: opacity .15s ease, transform .15s ease; }
        @media (prefers-reduced-motion: reduce) { .comment-menu { transition-duration: .01ms; } }
>>>>>>> 7bc20e38b10380bda29ecc8b9cecf9be150b6a61
    </style>

    <script>
        (function () {
<<<<<<< HEAD
=======
            function closeAll(except) {
                document.querySelectorAll('.comment-menu.is-open').forEach(function (menu) {
                    if (menu === except) return;
                    menu.classList.remove('is-open');
                    menu.parentElement.querySelector('.comment-menu-btn')?.setAttribute('aria-expanded', 'false');
                });
            }

            document.addEventListener('click', function (e) {
                const toggle = e.target.closest('.comment-menu-btn');

                if (toggle) {
                    const menu     = toggle.parentElement.querySelector('.comment-menu');
                    const willOpen = !menu.classList.contains('is-open');

                    closeAll(willOpen ? menu : null);
                    menu.classList.toggle('is-open', willOpen);
                    toggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
                    return;
                }

                // A click outside the menu, or on one of its items, closes it
                if (!e.target.closest('.comment-menu') || e.target.closest('.comment-menu [role="menuitem"]')) {
                    closeAll(null);
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeAll(null);
            });
        })();
    </script>


    {{-- REPLY INTERFACE --}}
    <script data-reply-ui>
        (function () {
>>>>>>> 7bc20e38b10380bda29ecc8b9cecf9be150b6a61
            const list = document.getElementById('comments-list');
            if (!list) return;

            const csrf      = document.querySelector('meta[name="csrf-token"]')?.content;
<<<<<<< HEAD
            const POST_ID   = {{ $post->id }};
            const STORE_URL = '{{ route('comments.store') }}';
            const MY_AVATAR = @json(auth()->check() ? auth()->user()->avatar_url : '');
=======
            const POST_ID   = Number(document.getElementById('comments').dataset.postId);
            const STORE_URL = '{{ route('comments.store') }}';
            const MY_AVATAR = @json(auth()->check() ? auth()->user()->avatar_url : '');
            const EASE      = 'cubic-bezier(.2,.8,.2,1)';
>>>>>>> 7bc20e38b10380bda29ecc8b9cecf9be150b6a61

            const esc     = s => String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
            const isEmpty = ta => ta.value.trim() === (ta.dataset.prefill || '').trim();
            const notify  = (msg, type) => window.toast ? window.toast[type](msg) : alert(msg);

<<<<<<< HEAD
            function buildForm(commentId, name, prefill) {
                const box = document.createElement('div');
                box.className = 'reply-slot-inner';
=======
            /*
            | Animations use the Web Animations API, so they need no CSS and work in light AND dark mode.
            | Height + fade, 260 ms.
            */
            function expand(el, done) {
                const height = el.scrollHeight;
                el.style.overflow = 'hidden';

                const anim = el.animate(
                    [{ height: '0px', opacity: 0 }, { height: height + 'px', opacity: 1 }],
                    { duration: 260, easing: EASE }
                );

                anim.onfinish = () => { el.style.overflow = ''; if (done) done(); };
            }

            function collapse(el, done) {
                const height = el.getBoundingClientRect().height;
                el.style.overflow = 'hidden';

                const anim = el.animate(
                    [{ height: height + 'px', opacity: 1 }, { height: '0px', opacity: 0 }],
                    { duration: 220, easing: EASE, fill: 'forwards' }
                );

                anim.onfinish = () => { anim.cancel(); el.style.overflow = ''; done(); };
            }

            const replyButtonOf = slot => slot.parentElement.querySelector(':scope > .group .reply-btn');

            function buildForm(commentId, name, prefill) {
                const box = document.createElement('div');
>>>>>>> 7bc20e38b10380bda29ecc8b9cecf9be150b6a61
                box.innerHTML = `
            <div class="pt-3">
                <form class="reply-form flex gap-3" data-parent-id="${commentId}" data-no-spinner novalidate>
                    <img src="${esc(MY_AVATAR)}" alt="" class="w-7 h-7 rounded-full object-cover shrink-0 mt-1
                         border border-gray-200 dark:border-gray-700">
                    <div class="flex-1 space-y-2">
                        <textarea name="content" rows="2" maxlength="1000"
                                  data-prefill="${esc(prefill)}"
                                  placeholder="Write a reply to ${esc(name)}…"
                                  class="w-full border border-gray-200 dark:border-gray-700 rounded-xl px-3 py-2 text-sm
                                         bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-300
                                         placeholder-gray-400 dark:placeholder-gray-600 resize-none
                                         focus:outline-none focus:ring-2 focus:ring-indigo-300 dark:focus:ring-indigo-700"></textarea>
                        <p class="reply-error text-red-500 text-xs hidden"></p>
                        <div class="flex items-center justify-end gap-2">
                            <button type="button" class="reply-cancel px-3 py-1.5 text-xs font-medium rounded-lg
                                    text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                                Cancel
                            </button>
                            <button type="submit" class="reply-submit px-4 py-1.5 text-xs font-semibold rounded-lg
                                    bg-indigo-600 hover:bg-indigo-700 text-white transition disabled:opacity-50">
                                Reply
                            </button>
                        </div>
                    </div>
                </form>
            </div>`;
                return box;
            }

            function openForm(item, slot, btn) {
                const name    = btn.dataset.replyTo;
                const prefill = btn.dataset.isReply === '1' ? '@' + name + ' ' : '';

<<<<<<< HEAD
                slot.replaceChildren(buildForm(item.dataset.commentId, name, prefill));
=======
                slot.getAnimations().forEach(a => a.cancel());
                slot.replaceChildren(buildForm(item.dataset.commentId, name, prefill));
                slot.dataset.open = '1';
                btn.setAttribute('aria-expanded', 'true');
>>>>>>> 7bc20e38b10380bda29ecc8b9cecf9be150b6a61

                const ta = slot.querySelector('textarea');
                ta.value = prefill;

<<<<<<< HEAD
                requestAnimationFrame(() => requestAnimationFrame(() => {
                    slot.classList.add('is-open');
                    ta.focus();
                    ta.setSelectionRange(ta.value.length, ta.value.length);
                }));
            }

            function closeForm(slot) {
                if (!slot.classList.contains('is-open')) return;
                slot.classList.remove('is-open');
                setTimeout(() => { if (!slot.classList.contains('is-open')) slot.replaceChildren(); }, 320);
=======
                // preventScroll: focusing must not make the page jump while the box is still growing
                ta.focus({ preventScroll: true });
                ta.setSelectionRange(ta.value.length, ta.value.length);

                expand(slot, () => slot.scrollIntoView({ behavior: 'smooth', block: 'nearest' }));
            }

            function closeForm(slot, focusButton) {
                if (slot.dataset.open !== '1') return;

                slot.dataset.open = '0';
                const btn = replyButtonOf(slot);
                btn?.setAttribute('aria-expanded', 'false');

                collapse(slot, () => {
                    // Only clear it if the user did not reopen it while it was closing
                    if (slot.dataset.open === '0') slot.replaceChildren();
                });

                if (focusButton && btn) btn.focus({ preventScroll: true });
>>>>>>> 7bc20e38b10380bda29ecc8b9cecf9be150b6a61
            }

            // Reply link: open the form, or close it again if it is still empty
            list.addEventListener('click', function (e) {
                const btn = e.target.closest('.reply-btn');
                if (!btn) return;

                const item = btn.closest('.comment-item');
                const slot = item.querySelector(':scope > .reply-slot');
                const ta   = slot.querySelector('textarea');

<<<<<<< HEAD
                if (slot.classList.contains('is-open')) {
                    if (ta && isEmpty(ta)) closeForm(slot); else if (ta) ta.focus();
=======
                if (slot.dataset.open === '1') {
                    if (ta && isEmpty(ta)) closeForm(slot, false); else if (ta) ta.focus();
>>>>>>> 7bc20e38b10380bda29ecc8b9cecf9be150b6a61
                    return;
                }

                openForm(item, slot, btn);
            });

            list.addEventListener('click', function (e) {
                const cancel = e.target.closest('.reply-cancel');
<<<<<<< HEAD
                if (cancel) closeForm(cancel.closest('.reply-slot'));
            });

            // Click outside an EMPTY form closes it. A form with text in it stays open.
            document.addEventListener('mousedown', function (e) {
                document.querySelectorAll('.reply-slot.is-open').forEach(function (slot) {
                    if (slot.contains(e.target)) return;

                    const ownBtn = slot.parentElement.querySelector(':scope > .group .reply-btn');
                    if (ownBtn && ownBtn.contains(e.target)) return;

                    const ta = slot.querySelector('textarea');
                    if (ta && isEmpty(ta)) closeForm(slot);
=======
                if (cancel) closeForm(cancel.closest('.reply-slot'), true);
            });

            // Click outside an EMPTY form closes it. A form with text in it stays open, so nothing typed is ever lost.
            document.addEventListener('mousedown', function (e) {
                document.querySelectorAll('.reply-slot[data-open="1"]').forEach(function (slot) {
                    if (slot.contains(e.target)) return;

                    const ownBtn = replyButtonOf(slot);
                    if (ownBtn && ownBtn.contains(e.target)) return;

                    const ta = slot.querySelector('textarea');
                    if (ta && isEmpty(ta)) closeForm(slot, false);
>>>>>>> 7bc20e38b10380bda29ecc8b9cecf9be150b6a61
                });
            });

            document.addEventListener('keydown', function (e) {
                const slot = e.target.closest ? e.target.closest('.reply-slot') : null;
                if (!slot) return;

                if (e.key === 'Escape') {
                    const ta = slot.querySelector('textarea');
<<<<<<< HEAD
                    if (ta && isEmpty(ta)) closeForm(slot);
=======
                    if (ta && isEmpty(ta)) closeForm(slot, true);
>>>>>>> 7bc20e38b10380bda29ecc8b9cecf9be150b6a61
                }

                if (e.key === 'Enter' && (e.ctrlKey || e.metaKey)) {
                    slot.querySelector('form')?.requestSubmit();
                }
            });

<<<<<<< HEAD
            function insertReply(data) {
                const box = list.querySelector('.replies[data-replies-for="' + data.parent_id + '"]');
                if (!box) return;
=======
            // Put the new reply under its comment right away (even when it is pending)
            function insertReply(data) {
                const root = list.querySelector('.comment-item[data-comment-id="' + data.parent_id + '"]');
                if (!root) return false;

                const box = root.querySelector(':scope > .replies');
                if (!box) return false;

                box.classList.remove('hidden');
>>>>>>> 7bc20e38b10380bda29ecc8b9cecf9be150b6a61

                const tmp = document.createElement('div');
                tmp.innerHTML = data.html.trim();

                const node = tmp.firstElementChild;
<<<<<<< HEAD
                node.classList.add('reply-enter');
                box.appendChild(node);
                node.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
=======
                box.appendChild(node);
                expand(node);
                node.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

                return true;
>>>>>>> 7bc20e38b10380bda29ecc8b9cecf9be150b6a61
            }

            document.addEventListener('submit', async function (e) {
                const form = e.target.closest('.reply-form');
                if (!form) return;

                e.preventDefault();

<<<<<<< HEAD
                const ta    = form.querySelector('textarea');
                const err   = form.querySelector('.reply-error');
                const btn   = form.querySelector('.reply-submit');
                const slot  = form.closest('.reply-slot');
=======
                const ta   = form.querySelector('textarea');
                const err  = form.querySelector('.reply-error');
                const btn  = form.querySelector('.reply-submit');
                const slot = form.closest('.reply-slot');
>>>>>>> 7bc20e38b10380bda29ecc8b9cecf9be150b6a61
                const showError = msg => { err.textContent = msg; err.classList.remove('hidden'); };

                err.classList.add('hidden');

                if (isEmpty(ta)) { showError('Please write something first.'); return; }

                btn.disabled = true;
                btn.textContent = 'Posting…';

                const body = new FormData();
                body.append('post_id', POST_ID);
                body.append('parent_id', form.dataset.parentId);
                body.append('content', ta.value.trim());

                try {
                    const res  = await fetch(STORE_URL, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                        body,
                    });
                    const data = await res.json().catch(() => ({}));

                    if (res.ok && data.success) {
<<<<<<< HEAD
                        insertReply(data);
=======
                        const placed = insertReply(data);
>>>>>>> 7bc20e38b10380bda29ecc8b9cecf9be150b6a61

                        const badge = document.getElementById('comment-count');
                        if (badge && typeof data.count === 'number') badge.textContent = data.count;

                        ta.value = ta.dataset.prefill || '';
<<<<<<< HEAD
                        closeForm(slot);
                        notify(data.message, data.pending ? 'info' : 'success');
=======
                        closeForm(slot, true);
                        notify(data.message, data.pending ? 'info' : 'success');

                        // Safety net: if the parent is no longer on the page, reload so the reply is shown
                        if (!placed) setTimeout(() => location.reload(), 900);
>>>>>>> 7bc20e38b10380bda29ecc8b9cecf9be150b6a61
                    } else if (res.status === 422 && data.errors) {
                        showError(Object.values(data.errors)[0][0]);
                    } else {
                        showError(data.message || 'Something went wrong. Please try again.');
                    }
                } catch (error) {
                    showError('Network error. Please check your connection.');
                } finally {
                    btn.disabled = false;
                    btn.textContent = 'Reply';
                }
            });
<<<<<<< HEAD
        })();
    </script>

=======

            // Links from emails (#comment-123): scroll to that comment and flash it
            if (location.hash.startsWith('#comment-')) {
                const target = document.querySelector(location.hash);
                const bubble = target?.querySelector(':scope > .group .rounded-xl');

                if (target && bubble) {
                    setTimeout(() => {
                        target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        bubble.animate(
                            [{ boxShadow: '0 0 0 3px rgba(99,102,241,.6)' }, { boxShadow: '0 0 0 3px rgba(99,102,241,0)' }],
                            { duration: 1800, easing: 'ease-out' }
                        );
                    }, 300);
                }
            }
        })();
    </script>
>>>>>>> 7bc20e38b10380bda29ecc8b9cecf9be150b6a61
@endsection
