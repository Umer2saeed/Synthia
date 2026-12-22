<?php

namespace App\Console\Commands;

use App\Jobs\GeneratePostAiSummaryJob;
use App\Models\Post;
use App\Services\Ai\PostAiService;
use Illuminate\Console\Command;

class BackfillPostAiSummaries extends Command
{
    protected $signature   = 'ai:backfill-summaries {--limit=10 : Max posts to queue}';
    protected $description = 'Queue AI summary generation for published posts missing ai_summary';

    public function handle(): int
    {
        $limit = max(1, (int) $this->option('limit'));

        $posts = Post::published()
            ->where(fn ($q) => $q->whereNull('ai_summary')->orWhere('ai_summary', ''))
            ->latest('published_at')
            ->limit($limit)
            ->get(['id', 'title', 'content']);

        $queued = 0;

        foreach ($posts as $post) {
            if (mb_strlen(strip_tags((string) $post->content)) < PostAiService::MIN_CONTENT_CHARS) {
                continue;
            }

            GeneratePostAiSummaryJob::dispatch($post->id);
            $queued++;
            $this->line("  Queued: #{$post->id} {$post->title}");
        }

        $this->info("Done. Queued {$queued} post(s) on the 'low' queue.");

        return self::SUCCESS;
    }
}
