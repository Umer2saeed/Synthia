<?php

namespace App\Services;

use App\Jobs\SendNewCommentNotificationJob;
use App\Models\Comment;
use App\Notifications\NewReplyNotification;
use Illuminate\Support\Facades\Cache;

class CommentPublisher
{
    public function published(Comment $comment): void
    {
        $comment->loadMissing(['post.user', 'user', 'parent.user']);

        // Email to post author
        SendNewCommentNotificationJob::dispatch($comment);

        // Email to parent commenter (skip self and post author who already received the email above)
        $parent = $comment->parent;

        if ($parent && $parent->user
            && $parent->user_id !== $comment->user_id
            && $parent->user_id !== $comment->post?->user_id) {
            $parent->user->notify(new NewReplyNotification($comment));
        }

        // In-app + real-time Reverb notifications (Events 1 & 2)
        app(NotificationDispatcher::class)->notifyCommentPublished($comment);

        if ($comment->post) {
            Cache::forget('author.analytics.' . $comment->post->user_id);
        }
    }
}
