<?php

namespace App\Jobs;

use App\Models\Post;
use App\Services\Ai\AiService;
use App\Services\Ai\PostAiService;
use App\Services\CacheService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GeneratePostAiSummaryJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 2;
    public int $backoff = 30;

    public function __construct(
        public readonly int $postId,
        public readonly bool $force = false,
    ) {
        $this->onQueue('low');
    }

    public function handle(AiService $ai, PostAiService $postAi, CacheService $cache): void
    {
        if (! $ai->isEnabled()) {
            return;
        }

        $post = Post::find($this->postId);

        if (! $post) {
            return;
        }

        // Never overwrite an existing manual or previously generated summary unless forced.
        if (! $this->force && filled($post->ai_summary)) {
            return;
        }

        try {
            $result = $postAi->summarize($post->title, (string) $post->content);

            // saveQuietly prevents re-firing PostObserver and creating unnecessary revision/cache churn.
            $post->forceFill([
                'ai_summary'  => $result['summary'],
                'ai_metadata' => array_merge($post->ai_metadata ?? [], $result['metadata']),
            ])->saveQuietly();

            $cache->clearPostCaches($post);
        } catch (\Throwable $e) {
            Log::warning('GeneratePostAiSummaryJob failed', [
                'post_id' => $this->postId,
                'error'   => $e->getMessage(),
            ]);
        }
    }
}
