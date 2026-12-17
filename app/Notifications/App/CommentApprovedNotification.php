<?php

namespace App\Notifications\App;

class CommentApprovedNotification extends BaseAppNotification
{
    public function __construct(
        public readonly int $commentId,
        public readonly bool $isReply,
        public readonly string $postTitle,
        public readonly string $url,
    ) {}

    public function notificationType(): string
    {
        return 'comment_approved';
    }

    protected function payload(object $notifiable): array
    {
        $noun = $this->isReply ? 'reply' : 'comment';

        return [
            'actor_id'   => null,
            'actor_name' => config('app.name', 'Synthia'),
            'avatar'     => null,
            'comment_id' => $this->commentId,
            'title'      => "Your {$noun} was approved",
            'body'       => "Now visible on \"{$this->postTitle}\"",
            'url'        => $this->url,
        ];
    }
}
