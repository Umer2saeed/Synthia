<?php

namespace App\Notifications\App;

class NewPostFromFollowedAuthorNotification extends BaseAppNotification
{
    public function __construct(
        public readonly int $postId,
        public readonly int $actorId,
        public readonly string $actorName,
        public readonly ?string $actorAvatar,
        public readonly string $postTitle,
        public readonly string $url,
    ) {}

    public function notificationType(): string
    {
        return 'new_post_from_author';
    }

    protected function payload(object $notifiable): array
    {
        return [
            'post_id'    => $this->postId,
            'actor_id'   => $this->actorId,
            'actor_name' => $this->actorName,
            'avatar'     => $this->actorAvatar,
            'title'      => "{$this->actorName} published a new post",
            'body'       => $this->postTitle,
            'url'        => $this->url,
        ];
    }
}
