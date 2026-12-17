<?php

namespace App\Notifications\App;

use Illuminate\Support\Str;

class PendingModerationNotification extends BaseAppNotification
{
    public function __construct(
        public readonly int $pendingCount,
        public readonly string $url,
        public readonly bool $showToast = true,
    ) {}

    public function notificationType(): string
    {
        return 'pending_moderation';
    }

    protected function payload(object $notifiable): array
    {
        $noun = Str::plural('comment', $this->pendingCount);

        return [
            'actor_id'      => null,
            'actor_name'    => 'Moderation',
            'avatar'        => null,
            'pending_count' => $this->pendingCount,
            'show_toast'    => $this->showToast,
            'title'         => "{$this->pendingCount} {$noun} waiting for approval",
            'body'          => 'Open the moderation queue to review.',
            'url'           => $this->url,
        ];
    }
}
