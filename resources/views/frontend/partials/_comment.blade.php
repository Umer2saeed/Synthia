@php
    $commentsOpen = $commentsOpen ?? true;
    $isReply      = (bool) $comment->parent_id;
    $isOwn        = auth()->check() && auth()->id() === $comment->user_id;
    $authorName   = $comment->user->display_name ?? $comment->user->name;
    $profileUrl   = route('author.profile', $comment->user->username ?: $comment->user->id);

<<<<<<< HEAD
    $canReply = $commentsOpen && $comment->is_approved && auth()->check()
                && auth()->user()->hasVerifiedEmail() && ! $isOwn;

    $canDelete = auth()->check() && ($isOwn || auth()->user()->can('delete comments'));

    $isLiked   = isset($likedCommentIds) && in_array($comment->id, $likedCommentIds);
    $likeCount = $comment->likes_count ?? 0;

    $alreadyReported = auth()->check() && ! $isOwn && (
=======
    $canReply  = $commentsOpen && $comment->is_approved && auth()->check()
                 && auth()->user()->hasVerifiedEmail() && ! $isOwn;
    $canDelete = auth()->check() && ($isOwn || auth()->user()->can('delete comments'));
    $canReport = auth()->check() && ! $isOwn && $comment->is_approved;

    $isLiked   = isset($likedCommentIds) && in_array($comment->id, $likedCommentIds);
    $likeCount = $comment->likes_count ?? 0;

    $alreadyReported = $canReport && (
>>>>>>> 7bc20e38b10380bda29ecc8b9cecf9be150b6a61
        isset($flaggedCommentIds)
            ? in_array($comment->id, $flaggedCommentIds)
            : $comment->isFlaggedByUser(auth()->id())
    );

    $replies = $comment->relationLoaded('replies') ? $comment->replies : collect();

<<<<<<< HEAD
    // Always visible on touch screens, revealed on hover on desktop
    $reveal = 'transition opacity-100 md:opacity-0 md:group-hover:opacity-100 focus:opacity-100';
=======
    $menuItem = 'w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm text-left transition-colors';
>>>>>>> 7bc20e38b10380bda29ecc8b9cecf9be150b6a61
@endphp

<div class="comment-item" id="comment-{{ $comment->id }}" data-comment-id="{{ $comment->id }}">

<<<<<<< HEAD
    {{-- This row is the hover group: replies below sit OUTSIDE it, so hovering a reply never reveals the parent's links --}}
=======
    {{-- Hover group for the Reply link. Replies sit OUTSIDE it, so hovering a reply never reveals the parent's link. --}}
>>>>>>> 7bc20e38b10380bda29ecc8b9cecf9be150b6a61
    <div class="group flex gap-3">

        <a href="{{ $profileUrl }}" class="shrink-0 mt-0.5" title="View {{ $authorName }}'s profile">
            <img src="{{ $comment->user->avatar_url }}"
                 alt="{{ $authorName }}"
                 class="{{ $isReply ? 'w-7 h-7' : 'w-8 h-8' }} rounded-full object-cover
                        border border-gray-200 dark:border-gray-700
                        hover:opacity-80 transition-opacity">
        </a>

        <div class="flex-1 min-w-0">
            <div class="bg-gray-50 dark:bg-gray-700 rounded-xl px-4 py-3
                        {{ $comment->is_approved ? '' : 'border border-dashed border-yellow-300 dark:border-yellow-700' }}">

<<<<<<< HEAD
                <div class="flex items-center justify-between mb-1 flex-wrap gap-1">
                    <div class="flex items-center gap-2">
                        <a href="{{ $profileUrl }}"
                           class="text-sm font-semibold text-gray-800 dark:text-gray-200
=======
                <div class="flex items-center justify-between mb-1 gap-2">
                    <div class="flex items-center gap-2 min-w-0">
                        <a href="{{ $profileUrl }}"
                           class="text-sm font-semibold text-gray-800 dark:text-gray-200 truncate
>>>>>>> 7bc20e38b10380bda29ecc8b9cecf9be150b6a61
                                  hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                            {{ $authorName }}
                        </a>
                        @if(! $comment->is_approved)
<<<<<<< HEAD
                            <span class="px-2 py-0.5 bg-yellow-100 dark:bg-yellow-900
=======
                            <span class="px-2 py-0.5 shrink-0 bg-yellow-100 dark:bg-yellow-900
>>>>>>> 7bc20e38b10380bda29ecc8b9cecf9be150b6a61
                                         text-yellow-700 dark:text-yellow-400 text-xs rounded-full">
                                Pending
                            </span>
                        @endif
                    </div>
<<<<<<< HEAD
                    <span class="text-xs text-gray-400 dark:text-gray-500">
                        {{ $comment->created_at->diffForHumans() }}
                    </span>
                </div>

                <p class="text-sm text-gray-700 dark:text-gray-300 leading-relaxed whitespace-pre-line">{{ $comment->content }}</p>
            </div>

            <div class="flex items-center justify-between mt-1.5 px-1">

                {{-- Left: Reply / Delete / Report --}}
                <div class="flex items-center gap-3">

                    @if($canReply)
                        <button type="button"
                                class="reply-btn text-xs font-medium text-gray-400 dark:text-gray-500
                                       hover:text-indigo-600 dark:hover:text-indigo-400 {{ $reveal }}"
                                data-reply-to="{{ $authorName }}"
                                data-is-reply="{{ $isReply ? '1' : '0' }}">
                            Reply
                        </button>
                    @endif

                    @if($canDelete)
                        <button type="button"
                                class="delete-comment-btn text-xs text-red-400 dark:text-red-500
                                       hover:text-red-600 dark:hover:text-red-400 {{ $reveal }}"
                                data-comment-id="{{ $comment->id }}">
                            Delete
                        </button>
                    @endif

                    @if(auth()->check() && ! $isOwn && $comment->is_approved)
                        <button type="button"
                                class="report-comment-btn text-xs text-gray-400 dark:text-gray-500
                                       {{ $alreadyReported ? 'cursor-default' : 'hover:text-amber-500 dark:hover:text-amber-400 ' . $reveal }}"
                                data-comment-id="{{ $comment->id }}"
                            {{ $alreadyReported ? 'disabled' : '' }}>
                            {{ $alreadyReported ? '✓ Reported' : '🚩 Report' }}
                        </button>
                    @endif
                </div>

                {{-- Right: Like --}}
                <div class="flex items-center">
                    @auth
                        @if(! $isOwn)
                            <button type="button"
                                    class="like-btn flex items-center gap-1.5 text-xs font-medium transition-all duration-200
                                           {{ $isLiked
                                               ? 'text-red-500 dark:text-red-400'
                                               : 'text-gray-400 dark:text-gray-500 hover:text-red-400 dark:hover:text-red-400' }}"
                                    data-comment-id="{{ $comment->id }}"
                                    data-liked="{{ $isLiked ? 'true' : 'false' }}">

                                @if($isLiked)
                                    <svg class="like-icon w-3.5 h-3.5 transition-transform duration-200" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 21.593c-5.63-5.539-11-10.297-11-14.402C1 3.518 2.995 2 5 2c1.557 0 3.064.749 4 2 .937-1.25 2.443-2 4-2 2.006 0 4 1.518 4 5.191 0 4.104-5.369 8.862-11 14.402z"/>
                                    </svg>
                                @else
                                    <svg class="like-icon w-3.5 h-3.5 transition-transform duration-200" viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                                    </svg>
                                @endif

=======

                    <div class="flex items-center gap-1 shrink-0">
                        <span class="text-xs text-gray-400 dark:text-gray-500">
                            {{ $comment->created_at->diffForHumans() }}
                        </span>

                        @if($canDelete || $canReport)
                            <div class="relative">
                                <button type="button"
                                        class="comment-menu-btn w-7 h-7 -mr-1.5 inline-flex items-center justify-center rounded-lg
                                               text-gray-400 dark:text-gray-500
                                               hover:bg-gray-200/70 dark:hover:bg-gray-600/60
                                               hover:text-gray-600 dark:hover:text-gray-200 transition-colors"
                                        aria-haspopup="menu" aria-expanded="false" aria-label="Comment options">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                                        <circle cx="12" cy="5" r="1.7"/><circle cx="12" cy="12" r="1.7"/><circle cx="12" cy="19" r="1.7"/>
                                    </svg>
                                </button>

                                <div class="comment-menu bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700" role="menu">
                                    @if($canReport)
                                        <button type="button" role="menuitem"
                                                class="report-comment-btn {{ $menuItem }} text-gray-700 dark:text-gray-300
                                                       hover:bg-gray-100 dark:hover:bg-gray-700
                                                       disabled:opacity-60 disabled:cursor-default disabled:hover:bg-transparent"
                                                data-comment-id="{{ $comment->id }}"
                                            {{ $alreadyReported ? 'disabled' : '' }}>
                                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1zM4 22v-7"/>
                                            </svg>
                                            <span data-label>{{ $alreadyReported ? 'Reported' : 'Report' }}</span>
                                        </button>
                                    @endif

                                    @if($canDelete)
                                        <button type="button" role="menuitem"
                                                class="delete-comment-btn {{ $menuItem }} text-red-600 dark:text-red-400
                                                       hover:bg-red-50 dark:hover:bg-red-950/40"
                                                data-comment-id="{{ $comment->id }}">
                                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M3 6h18M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2m3 0v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6h14zM10 11v6M14 11v6"/>
                                            </svg>
                                            <span>Delete</span>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <p class="text-sm text-gray-700 dark:text-gray-300 leading-relaxed whitespace-pre-line">{{ $comment->content }}</p>
            </div>

            <div class="flex items-center justify-between mt-1.5 px-1">

                {{-- Left: Reply (hover on desktop, always visible on touch screens) --}}
                <div class="flex items-center gap-3">
                    @if($canReply)
                        <button type="button"
                                class="reply-btn text-xs font-medium text-gray-400 dark:text-gray-500
                                       hover:text-indigo-600 dark:hover:text-indigo-400
                                       transition opacity-100 md:opacity-0 md:group-hover:opacity-100 focus:opacity-100"
                                data-reply-to="{{ $authorName }}"
                                data-is-reply="{{ $isReply ? '1' : '0' }}"
                                aria-expanded="false">
                            Reply
                        </button>
                    @endif
                </div>

                {{-- Right: Like --}}
                <div class="flex items-center">
                    @auth
                        @if(! $isOwn)
                            <button type="button"
                                    class="like-btn flex items-center gap-1.5 text-xs font-medium transition-all duration-200
                                           {{ $isLiked
                                               ? 'text-red-500 dark:text-red-400'
                                               : 'text-gray-400 dark:text-gray-500 hover:text-red-400 dark:hover:text-red-400' }}"
                                    data-comment-id="{{ $comment->id }}"
                                    data-liked="{{ $isLiked ? 'true' : 'false' }}">

                                @if($isLiked)
                                    <svg class="like-icon w-3.5 h-3.5 transition-transform duration-200" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 21.593c-5.63-5.539-11-10.297-11-14.402C1 3.518 2.995 2 5 2c1.557 0 3.064.749 4 2 .937-1.25 2.443-2 4-2 2.006 0 4 1.518 4 5.191 0 4.104-5.369 8.862-11 14.402z"/>
                                    </svg>
                                @else
                                    <svg class="like-icon w-3.5 h-3.5 transition-transform duration-200" viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                                    </svg>
                                @endif

>>>>>>> 7bc20e38b10380bda29ecc8b9cecf9be150b6a61
                                <span class="like-count">{{ $likeCount > 0 ? $likeCount : '' }}</span>
                            </button>
                        @elseif($likeCount > 0)
                            <span class="flex items-center gap-1.5 text-xs text-gray-400 dark:text-gray-500">
                                <svg class="w-3.5 h-3.5 text-red-400" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 21.593c-5.63-5.539-11-10.297-11-14.402C1 3.518 2.995 2 5 2c1.557 0 3.064.749 4 2 .937-1.25 2.443-2 4-2 2.006 0 4 1.518 4 5.191 0 4.104-5.369 8.862-11 14.402z"/>
                                </svg>
                                {{ $likeCount }}
                            </span>
                        @endif
                    @else
                        @if($likeCount > 0)
                            <span class="flex items-center gap-1.5 text-xs text-gray-400 dark:text-gray-500">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                                </svg>
                                {{ $likeCount }}
                            </span>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </div>

    {{-- The animated reply form is placed here by JavaScript --}}
    <div class="reply-slot {{ $isReply ? 'ml-10' : 'ml-11' }}"></div>

    {{-- Replies (top-level comments only). Hidden by CSS while empty. --}}
    @unless($isReply)
<<<<<<< HEAD
        <div class="replies mt-3 ml-4 sm:ml-11 pl-4 border-l-2 border-gray-100 dark:border-gray-700 space-y-4"
=======
        <div class="replies mt-3 ml-4 sm:ml-11 pl-4 border-l-2 border-gray-100 dark:border-gray-700 space-y-4 {{ $replies->isEmpty() ? 'hidden' : '' }}"
>>>>>>> 7bc20e38b10380bda29ecc8b9cecf9be150b6a61
             data-replies-for="{{ $comment->id }}">
            @foreach($replies as $reply)
                @include('frontend.partials._comment', ['comment' => $reply])
            @endforeach
        </div>
    @endunless
</div>
