<?php

namespace App\Services;

use App\Models\CommentFlag;
use App\Models\CommentLike;
use App\Models\Post;

class CommentThreadService
{
    public function forPost(Post $post, ?int $viewerId): array
    {
        $comments = $post->comments()
            ->whereNull('parent_id')
            ->visibleTo($viewerId)
            ->with([
                'user',
                'replies' => fn ($q) => $q->visibleTo($viewerId)
                    ->with('user')->withCount('likes')->oldest()->orderBy('id'),
            ])
            ->withCount('likes')
            ->latest()
            ->orderByDesc('id')
            ->get();

        // Every comment AND reply on the page, so like/report buttons know their state in one query each
        $threadIds = $comments->pluck('id')->merge(
            $comments->flatMap(fn ($c) => $c->replies)->pluck('id')
        );

        return [
            'comments'          => $comments,
            'commentCount'      => $post->comments()->approved()->count(),
            'likedCommentIds'   => $viewerId
                ? CommentLike::where('user_id', $viewerId)->whereIn('comment_id', $threadIds)->pluck('comment_id')->all()
                : [],
            'flaggedCommentIds' => $viewerId
                ? CommentFlag::where('user_id', $viewerId)->whereIn('comment_id', $threadIds)->pluck('comment_id')->all()
                : [],
        ];
    }
}
