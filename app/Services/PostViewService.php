<?php

namespace App\Services;

use App\Models\Post;
use App\Models\ReadingHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PostViewService
{
    public function record(Post $post, Request $request): bool
    {
        $ip  = $request->ip();
        $key = $this->buildThrottleKey($post->id, $ip);

        if (Cache::has($key)) {
            // Already counted within 24h, but still refresh the reader's "last read" time.
            $this->recordReadingHistory($post);
            return false;
        }

        Cache::put($key, true, now()->addHours(24));
        $post->increment('views');
        Cache::forget($this->buildViewCacheKey($post->id));

        $this->logView($post, $request);

        $this->recordReadingHistory($post);

        return true;
    }

    /*
    | Upsert a reading history row for the authenticated user.
    | Guests do not get reading history — no user_id available.
    */
    private function recordReadingHistory(Post $post): void
    {
        if (!auth()->check()) {
            return;
        }

        ReadingHistory::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'post_id' => $post->id,
            ],
            [
                'read_at' => now(),
            ]
        );
    }

    public function getViewCount(Post $post): int
    {
        return (int) Cache::remember(
            $this->buildViewCacheKey($post->id),
            now()->addMinutes(5),
            fn() => $post->fresh()->views ?? 0
        );
    }

    private function buildThrottleKey(int $postId, string $ip): string
    {
        return 'post_view_' . $postId . '_' . md5($ip);
    }

    private function buildViewCacheKey(int $postId): string
    {
        return 'post_views_count_' . $postId;
    }

    /*
    | Remember where this counted visit came from. Analytics must never break a page,
    | so any failure here is reported and ignored.
    */
    private function logView(Post $post, Request $request): void
    {
        try {
            $ref = app(ReferrerClassifier::class)->classify(
                $request->headers->get('referer'),
                $request->query('utm_medium'),
                $request->getHost()
            );

            DB::table('post_view_logs')->insert([
                'post_id'       => $post->id,
                'source'        => $ref['source'],
                'referrer_host' => $ref['host'],
                'viewed_at'     => now(),
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }

}
