<?php

namespace App\Console\Commands;

use App\Mail\WeeklyReportMail;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use App\Services\SettingsService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendWeeklyReport extends Command
{
    protected $signature   = 'report:weekly {--force : Send even if disabled in settings}';
    protected $description = 'Send the weekly platform report to admin';

    public function handle(): int
    {
        $settings = app(SettingsService::class);

        if (! $settings->bool('weekly_report_enabled', true) && ! $this->option('force')) {
            $this->info('Weekly report is disabled in Settings. Use --force to override.');
            return Command::SUCCESS;
        }

        $adminEmail = $this->resolveAdminEmail($settings);

        if (! $adminEmail) {
            $this->error('No admin email found. Cannot send report.');
            return Command::FAILURE;
        }

        Mail::to($adminEmail)->send(new WeeklyReportMail($this->buildStats()));

        $this->info("Weekly report sent to {$adminEmail}.");

        return Command::SUCCESS;
    }

    private function buildStats(): array
    {
        $since = now()->subWeek();

        $topPost = Post::published()
            ->where('published_at', '>=', $since)
            ->orderByDesc('views')
            ->with('user')
            ->first();

        return [
            'new_posts'        => Post::published()->where('published_at', '>=', $since)->count(),
            'new_users'        => User::where('created_at', '>=', $since)->count(),
            'total_views'      => Post::published()->sum('views'),
            'pending_comments' => Comment::pending()->count(),
            'top_post'         => $topPost ? [
                'title'        => $topPost->title,
                'views'        => $topPost->views,
                'author'       => $topPost->user->name ?? '—',
                'published_at' => $topPost->published_at->format('d M Y'),
                'url'          => route('blog.post', $topPost->slug),
            ] : null,
        ];
    }

    /*
    | Priority: 1) email set on the Settings page  2) MAIL_ADMIN_ADDRESS in .env  3) first admin user
    */
    private function resolveAdminEmail(SettingsService $settings): ?string
    {
        return $settings->get('weekly_report_email')
            ?: config('mail.admin_address')
                ?: User::role('admin')->orderBy('id')->first()?->email;
    }
}
