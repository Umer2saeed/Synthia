<?php

namespace App\Notifications\App;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

abstract class BaseAppNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Unique notification type key (e.g. 'comment_reply', 'new_follower').
     */
    abstract public function notificationType(): string;

    public function broadcastType(): string
    {
        return $this->notificationType();
    }

    /**
     * Payload stored in DB `notifications.data` and broadcast via Reverb.
     * Always use relative URLs and avatar paths so links work across hosts.
     */
    abstract protected function payload(object $notifiable): array;

    public function via(object $notifiable): array
    {
        return ['database', 'broadcast'];
    }

    public function toArray(object $notifiable): array
    {
        return array_merge([
            'type'       => $this->notificationType(),
            'show_toast' => true,
            'created_at' => now()->toIso8601String(),
        ], $this->payload($notifiable));
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage($this->toArray($notifiable));
    }
}
