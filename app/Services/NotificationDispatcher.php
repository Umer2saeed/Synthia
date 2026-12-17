<?php

namespace App\Services;

use App\Jobs\NotifyFollowersOfNewPostJob;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use App\Notifications\App\CommentApprovedNotification;
use App\Notifications\App\CommentReplyNotification;
use App\Notifications\App\NewFollowerNotification;
use App\Notifications\App\NewPostCommentNotification;
use App\Notifications\App\NewPostFromFollowedAuthorNotification;
use App\Notifications\App\PendingModerationNotification;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class NotificationDispatcher
{
    /**
     * Future user-preference hook (Phase 6 UI). Returns true for all events in Release 1.
     */
    public function wantsNotification(User $recipient, string $type): bool
    {
        return true;
    }

    /**
     * Relative avatar path so notifications render cleanly on both synthia.test and localhost:8000.
     */
    public function relativeAvatar(?User $user): ?string
    {
        if (! $user) {
            return null;
        }

        if ($user->avatar) {
            return str_starts_with($user->avatar, 'http')
                ? $user->avatar
                : '/storage/' . ltrim($user->avatar, '/');
        }

        return 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=6366f1&color=fff&size=128';
    }

    /**
     * Events 1 & 2: Reply to your comment + New comment on your post.
     */
    public function notifyCommentPublished(Comment $comment): void
    {
        $comment->loadMissing(['user', 'post.user', 'parent.user']);

        $actor = $comment->user;
        $post  = $comment->post;

        if (! $actor || ! $post) {
            return;
        }

        $url     = route('blog.post', $post->slug, false) . '#comment-' . $comment->id;
        $excerpt = strip_tags((string) $comment->content);
        $avatar  = $this->relativeAvatar($actor);

        $parentAuthor = $comment->parent?->user;

        // Event 1: Reply to a comment (never notify self).
        if ($parentAuthor
            && $parentAuthor->id !== $actor->id
            && $this->wantsNotification($parentAuthor, 'comment_reply')) {
            $parentAuthor->notify(new CommentReplyNotification(
                commentId:   $comment->id,
                actorId:     $actor->id,
                actorName:   $actor->name,
                actorAvatar: $avatar,
                postTitle:   $post->title,
                excerpt:     $excerpt,
                url:         $url,
            ));
        }

        // Event 2: New comment/reply on post author's article (skip self & skip if already notified above).
        $postAuthor = $post->user;

        if ($postAuthor
            && $postAuthor->id !== $actor->id
            && $postAuthor->id !== $parentAuthor?->id
            && $this->wantsNotification($postAuthor, 'new_post_comment')) {
            $postAuthor->notify(new NewPostCommentNotification(
                commentId:   $comment->id,
                actorId:     $actor->id,
                actorName:   $actor->name,
                actorAvatar: $avatar,
                postTitle:   $post->title,
                excerpt:     $excerpt,
                url:         $url,
            ));
        }
    }

    /**
     * Event 3: Comment or reply approved by a moderator.
     */
    public function notifyCommentApproved(Comment $comment, ?int $moderatorId = null): void
    {
        $comment->loadMissing(['user', 'post']);

        $recipient = $comment->user;
        $post      = $comment->post;

        if (! $recipient || ! $post || $recipient->id === $moderatorId) {
            return;
        }

        if (! $this->wantsNotification($recipient, 'comment_approved')) {
            return;
        }

        $recipient->notify(new CommentApprovedNotification(
            commentId: $comment->id,
            isReply:   (bool) $comment->parent_id,
            postTitle: $post->title,
            url:       route('blog.post', $post->slug, false) . '#comment-' . $comment->id,
        ));
    }

    /**
     * Event 4: New follower (strictly once per follower so re-follows never spam).
     */
    public function notifyNewFollower(User $author, User $follower): void
    {
        if ($author->id === $follower->id || ! $this->wantsNotification($author, 'new_follower')) {
            return;
        }

        $alreadyNotified = DB::table('notifications')
            ->where('notifiable_type', User::class)
            ->where('notifiable_id', $author->id)
            ->where('type', NewFollowerNotification::class)
            ->where('data->actor_id', $follower->id)
            ->exists();

        if ($alreadyNotified) {
            return;
        }

        $author->notify(new NewFollowerNotification(
            actorId:     $follower->id,
            actorName:   $follower->name,
            actorAvatar: $this->relativeAvatar($follower),
            url:         route('author.profile', $follower->username ?: $follower->id, false),
        ));
    }

    /**
     * Event 5: New post from a followed author (strictly once when first published).
     */
    public function notifyFollowersOfNewPost(Post $post): void
    {
        if ($post->status !== 'published') {
            return;
        }

        // Atomic cache lock + DB check prevent duplicate sends if a post is unpublished & republished.
        $lockKey = 'notified_post_published_' . $post->id;
        if (! Cache::add($lockKey, true, now()->addDays(30))) {
            return;
        }

        $alreadySent = DB::table('notifications')
            ->where('type', NewPostFromFollowedAuthorNotification::class)
            ->where('data->post_id', $post->id)
            ->exists();

        if ($alreadySent) {
            return;
        }

        NotifyFollowersOfNewPostJob::dispatch($post->id);
    }

    /**
     * Event 6: Grouped pending-moderation notification for staff with `delete comments`.
     * Replaces/updates one single grouped line per staff member so the count stays accurate.
     */
    public function syncPendingModeration(bool $showToast = true): void
    {
        $pendingCount = Comment::where('is_approved', false)->count();
        $staff        = User::permission('delete comments')->where('status', 'active')->get();

        if ($staff->isEmpty()) {
            return;
        }

        $moderationUrl = route('admin.moderation.index', [], false);

        foreach ($staff as $member) {
            // Queue is empty: remove the grouped moderation row completely.
            if ($pendingCount === 0) {
                $member->notifications()
                    ->where('type', PendingModerationNotification::class)
                    ->delete();
                continue;
            }

            // When count decreased (moderator approved/rejected), quietly update the existing row without popping a toast.
            if (! $showToast) {
                $existing = $member->notifications()
                    ->where('type', PendingModerationNotification::class)
                    ->latest()
                    ->first();

                if ($existing) {
                    $noun = Str::plural('comment', $pendingCount);
                    $data = $existing->data;
                    $data['pending_count'] = $pendingCount;
                    $data['title']         = "{$pendingCount} {$noun} waiting for approval";
                    $existing->forceFill(['data' => $data])->save();
                    continue;
                }
            }

            if (! $this->wantsNotification($member, 'pending_moderation')) {
                continue;
            }

            // Replace old grouped row and broadcast the fresh live count.
            $member->notifications()
                ->where('type', PendingModerationNotification::class)
                ->delete();

            $member->notify(new PendingModerationNotification(
                pendingCount: $pendingCount,
                url:          $moderationUrl,
                showToast:    $showToast,
            ));
        }
    }
}
