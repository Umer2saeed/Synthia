<?php

namespace App\Notifications\App;

use Illuminate\Support\Str;

class NewPostCommentNotification extends BaseAppNotification
{
    public function __construct(
        public readonly int $commentId,
        public readonly int $actorId,
        public readonly string $actorName,
        public readonly ?string $actorAvatar,
        public readonly string $postTitle,
        public readonly string $excerpt,
        public readonly string $url,
    ) {}

    public function notificationType(): string
    {
        return 'new_post_comment';
    }

    protected function payload(object $notifiable): array
    {
        return [
            'actor_id'   => $this->actorId,
            'actor_name' => $this->actorName,
            'avatar'     => $this->actorAvatar,
            'comment_id' => $this->commentId,
            'title'      => "{$this->actorName} commented on your post",
            'body'       => Str::limit($this->excerpt, 100) . " — \"{$this->postTitle}\"",
            'url'        => $this->url,
        ];
    }
}
