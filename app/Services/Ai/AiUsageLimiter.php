<?php

namespace App\Services\Ai;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use RuntimeException;

class AiUsageLimiter
{
    public function ensureWithinLimit(?User $user): void
    {
        if (! $user) {
            return; // System/CLI/background job call
        }

        $limit = $this->limitFor($user);

        if ($limit < 0) {
            return; // Unlimited (admin)
        }

        $used = (int) Cache::get($this->cacheKey($user->id), 0);

        if ($used >= $limit) {
            throw new RuntimeException("Daily AI limit reached ({$limit} requests/day). Please try again tomorrow.");
        }
    }

    public function recordHit(?User $user): void
    {
        if (! $user || $this->limitFor($user) < 0) {
            return;
        }

        $key  = $this->cacheKey($user->id);
        $used = (int) Cache::get($key, 0);

        Cache::put($key, $used + 1, now()->endOfDay());
    }

    public function remaining(?User $user): ?int
    {
        if (! $user) {
            return null;
        }

        $limit = $this->limitFor($user);

        return $limit < 0 ? null : max(0, $limit - (int) Cache::get($this->cacheKey($user->id), 0));
    }

    private function limitFor(User $user): int
    {
        $limits = config('ai.daily_limits', []);

        foreach (['admin', 'editor', 'author', 'reader'] as $role) {
            if ($user->hasRole($role)) {
                return (int) ($limits[$role] ?? 10);
            }
        }

        return (int) ($limits['reader'] ?? 10);
    }

    private function cacheKey(int $userId): string
    {
        return 'ai_daily_usage:' . $userId . ':' . now()->toDateString();
    }
}
