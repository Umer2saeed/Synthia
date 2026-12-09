<?php

namespace App\Notifications;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class NewReplyNotification extends Notification implements ShouldQueue
{
    use Queueable;

    // If the reply is deleted before the email is sent, drop the job quietly instead of failing
    public $deleteWhenMissingModels = true;

    public function __construct(public Comment $reply) {}

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $reply = $this->reply->loadMissing(['user', 'post']);

        return (new MailMessage)
            ->subject($reply->user->name . ' replied to your comment')
            ->greeting('Hi ' . $notifiable->name . ',')
            ->line($reply->user->name . ' replied to your comment on "' . $reply->post->title . '":')
            ->line('"' . Str::limit($reply->content, 200) . '"')
            ->action('View the reply', route('blog.post', $reply->post->slug) . '#comment-' . $reply->id)
            ->line('You are receiving this because you commented on ' . config('app.name') . '.');
    }
}
