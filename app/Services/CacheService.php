<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use App\Support\CacheKeys;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class CacheService
{
    public const TTL_SHORT  = 300;
    public const TTL_MEDIUM = 1800;
    public const TTL_LONG   = 3600;

    /**
     * All categories ordered by published post count, cached as plain arrays
     * so sidebar, navbar, and footer run 0 SQL queries on cache hit.
     */
    private function getCachedCategoryRows(): array
    {
        return Cache::remember(
            CacheKeys::SIDEBAR_CATEGORIES,
            self::TTL_LONG,
            fn() => Category::withCount(['posts' => fn($q) => $q->published()])
                ->orderByDesc('posts_count')
                ->get()
                ->map(fn(Category $cat) => [
                    'id'          => $cat->id,
                    'name'        => $cat->name,
                    'slug'        => $cat->slug,
                    'image'       => $cat->image,
                    'image_url'   => $cat->image_url,
                    'posts_count' => (int) $cat->posts_count,
                ])
                ->all()
        );
    }

    public function getSidebarCategories(int $limit = 10): Collection
    {
        return collect($this->getCachedCategoryRows())
            ->filter(fn(array $cat) => $cat['posts_count'] > 0)
            ->take($limit)
            ->map(fn(array $cat) => (object) $cat)
            ->values();
    }

    public function getFooterCategories(int $limit = 5): Collection
    {
        return collect($this->getCachedCategoryRows())
            ->take($limit)
            ->map(fn(array $cat) => (object) $cat)
            ->values();
    }

    public function getNavbarCategories(int $limit = 8): Collection
    {
        return collect($this->getCachedCategoryRows())
            ->take($limit)
            ->map(fn(array $cat) => (object) $cat)
            ->values();
    }

    public function getSidebarTags(int $limit = 20): Collection
    {
        $rows = Cache::remember(
            CacheKeys::SIDEBAR_TAGS,
            self::TTL_LONG,
            fn() => Tag::withCount(['posts' => fn($q) => $q->published()])
                ->having('posts_count', '>', 0)
                ->orderByDesc('posts_count')
                ->limit($limit)
                ->get(['id', 'name', 'slug'])
                ->map(fn(Tag $tag) => [
                    'id'          => $tag->id,
                    'name'        => $tag->name,
                    'slug'        => $tag->slug,
                    'posts_count' => (int) $tag->posts_count,
                ])
                ->all()
        );

        return collect($rows)->map(fn(array $tag) => (object) $tag);
    }

    public function getFeaturedPosts(int $limit = 3): Collection
    {
        $ids = Cache::remember(
            CacheKeys::HOME_FEATURED_POSTS,
            self::TTL_LONG,
            fn() => Post::published()
                ->where('is_featured', true)
                ->latest('published_at')
                ->limit($limit)
                ->pluck('id')
                ->all()
        );

        return $this->hydratePostCardsByIds($ids);
    }

    public function getLatestPosts(int $limit = 9): Collection
    {
        $ids = Cache::remember(
            CacheKeys::HOME_LATEST_POSTS,
            self::TTL_MEDIUM,
            fn() => Post::published()
                ->latest('published_at')
                ->limit($limit)
                ->pluck('id')
                ->all()
        );

        return $this->hydratePostCardsByIds($ids);
    }

    public function getPostBySlug(string $slug): ?Post
    {
        return Post::with(['user', 'category', 'tags'])
            ->published()
            ->where('slug', $slug)
            ->first();
    }

    public function getRelatedPosts(Post $post, int $limit = 3): Collection
    {
        $ids = Cache::remember(
            CacheKeys::postRelated($post->id),
            self::TTL_MEDIUM,
            fn() => Post::published()
                ->where('category_id', $post->category_id)
                ->where('id', '!=', $post->id)
                ->latest('published_at')
                ->limit($limit)
                ->pluck('id')
                ->all()
        );

        if (empty($ids)) {
            return collect();
        }

        $order = array_flip($ids);

        return Post::with(['user', 'category'])
            ->whereIn('id', $ids)
            ->get()
            ->sortBy(fn(Post $p) => $order[$p->id] ?? PHP_INT_MAX)
            ->values();
    }

    public function getDashboardStats(): array
    {
        return Cache::remember(
            CacheKeys::DASHBOARD_STATS,
            self::TTL_SHORT,
            function () {
                $now = now();

                // Single GROUP BY query powers all three status counts + chart data.
                $postsByStatus = Post::selectRaw('status, count(*) as count')
                    ->groupBy('status')
                    ->pluck('count', 'status')
                    ->toArray();

                return [
                    'totalPosts'       => Post::withTrashed()->count(),
                    'postsThisMonth'   => Post::whereMonth('created_at', $now->month)
                        ->whereYear('created_at', $now->year)
                        ->count(),
                    'totalComments'    => Comment::approved()->count(),
                    'commentsThisWeek' => Comment::approved()
                        ->where('created_at', '>=', $now->copy()->subDays(7))
                        ->count(),
                    'totalUsers'       => User::count(),
                    'usersThisMonth'   => User::whereMonth('created_at', $now->month)
                        ->whereYear('created_at', $now->year)
                        ->count(),
                    'totalCategories'  => Category::count(),
                    'totalTags'        => Tag::count(),
                    'pendingComments'  => Comment::pending()->count(),
                    'draftPosts'       => (int) ($postsByStatus['draft'] ?? 0),
                    'scheduledPosts'   => (int) ($postsByStatus['scheduled'] ?? 0),
                    'publishedPosts'   => (int) ($postsByStatus['published'] ?? 0),
                    'postsByStatus'    => $postsByStatus,
                    'topCategories'    => Category::withCount('posts')
                        ->orderByDesc('posts_count')
                        ->limit(5)
                        ->get()
                        ->toArray(),
                    'topTags'          => Tag::withCount('posts')
                        ->orderByDesc('posts_count')
                        ->limit(8)
                        ->get()
                        ->toArray(),
                ];
            }
        );
    }

    private function hydratePostCardsByIds(array $ids): Collection
    {
        if (empty($ids)) {
            return collect();
        }

        // O(1) lookup map to preserve the cached ID ordering in PHP.
        $order = array_flip($ids);

        return Post::with(['user', 'category', 'tags'])
            ->withCount([
                'claps',
                'comments',
                'bookmarks' => fn($q) => $q->where('user_id', auth()->id() ?? 0),
            ])
            ->whereIn('id', $ids)
            ->published()
            ->get()
            ->sortBy(fn(Post $post) => $order[$post->id] ?? PHP_INT_MAX)
            ->values();
    }

    public function clearPostCaches(Post $post): void
    {
        Cache::forget(CacheKeys::postBySlug($post->slug));

        if ($post->wasChanged('slug') && $post->getOriginal('slug')) {
            Cache::forget(CacheKeys::postBySlug($post->getOriginal('slug')));
        }

        Cache::forget(CacheKeys::postRelated($post->id));
        Cache::forget(CacheKeys::HOME_FEATURED_POSTS);
        Cache::forget(CacheKeys::HOME_LATEST_POSTS);
        Cache::forget(CacheKeys::DASHBOARD_STATS);

        for ($i = 1; $i <= 20; $i++) {
            Cache::forget(CacheKeys::blogPage($i));
        }
    }

    public function clearSidebarCaches(): void
    {
        Cache::forget(CacheKeys::SIDEBAR_CATEGORIES);
        Cache::forget(CacheKeys::SIDEBAR_TAGS);
    }

    public function clearDashboardCache(): void
    {
        Cache::forget(CacheKeys::DASHBOARD_STATS);
    }

    public function clearAll(): void
    {
        $this->clearSidebarCaches();
        Cache::forget(CacheKeys::HOME_FEATURED_POSTS);
        Cache::forget(CacheKeys::HOME_LATEST_POSTS);
        Cache::forget(CacheKeys::DASHBOARD_STATS);

        for ($i = 1; $i <= 20; $i++) {
            Cache::forget(CacheKeys::blogPage($i));
        }
    }
}
