<?php

namespace App\Jobs;

use App\Models\Post;
use App\Models\User;
use App\Notifications\App\NewPostFromFollowedAuthorNotification;
use App\Services\NotificationDispatcher;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class NotifyFollowersOfNewPostJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(public readonly int $postId) {}

    public function handle(NotificationDispatcher $dispatcher): void
    {
        $post = Post::with('user')->published()->find($this->postId);

        if (! $post || ! $post->user) {
            return;
        }

        $author      = $post->user;
        $authorAvatar = $dispatcher->relativeAvatar($author);
        $url         = route('blog.post', $post->slug, false);

        // Chunk followers so publishing stays fast even with thousands of followers.
        User::whereHas('following', fn ($q) => $q->where('following_id', $author->id))
            ->where('id', '!=', $author->id)
            ->where('status', 'active')
            ->chunkById(100, function ($followers) use ($dispatcher, $post, $author, $authorAvatar, $url) {
                foreach ($followers as $follower) {
                    if (! $dispatcher->wantsNotification($follower, 'new_post_from_author')) {
                        continue;
                    }

                    $follower->notify(new NewPostFromFollowedAuthorNotification(
                        postId:      $post->id,
                        actorId:     $author->id,
                        actorName:   $author->name,
                        actorAvatar: $authorAvatar,
                        postTitle:   $post->title,
                        url:         $url,
                    ));
                }
            });
    }
}
