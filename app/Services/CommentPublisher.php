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
        $comment->loadMissing(['post', 'parent.user']);

        // The post's author: a new comment or reply on their article
        SendNewCommentNotificationJob::dispatch($comment);

        // The author of the comment that was replied to (skipped when it is the replier,
        // or the post's author, who already got the email above)
        $parent = $comment->parent;

        if ($parent && $parent->user
            && $parent->user_id !== $comment->user_id
            && $parent->user_id !== $comment->post?->user_id) {
            $parent->user->notify(new NewReplyNotification($comment));
        }

        if ($comment->post) {
            Cache::forget('author.analytics.' . $comment->post->user_id);
        }
    }
}
