<?php

namespace App\Notifications\App;

class NewFollowerNotification extends BaseAppNotification
{
    public function __construct(
        public readonly int $actorId,
        public readonly string $actorName,
        public readonly ?string $actorAvatar,
        public readonly string $url,
    ) {}

    public function notificationType(): string
    {
        return 'new_follower';
    }

    protected function payload(object $notifiable): array
    {
        return [
            'actor_id'   => $this->actorId,
            'actor_name' => $this->actorName,
            'avatar'     => $this->actorAvatar,
            'title'      => "{$this->actorName} started following you",
            'body'       => 'Visit their profile to see their activity.',
            'url'        => $this->url,
        ];
    }
}
