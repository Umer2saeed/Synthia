<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use App\Models\Clap;
use App\Models\Bookmark;
use App\Models\Reaction;
use App\Models\Series;
use App\Models\SeriesPost;
use App\Models\PostRevision;
use App\Models\PostTrendingScore;



class Post extends Model
{
    use HasFactory, SoftDeletes;

    /*
    |--------------------------------------------------------------------------
    | $with — Always eager load these relationships automatically
    |--------------------------------------------------------------------------
    | These relationships load automatically on EVERY Post query.
    | Post::all(), Post::find(1), Post::paginate() — all include these.
    |
    | WHY only user and category here?
    | These are needed on virtually every page that shows a post.
    | We do NOT add tags here because not every page needs tags,
    | and loading tags on queries that do not need them wastes memory.
    | Tags are added explicitly with with('tags') where needed.
    |
    | IMPORTANT: $with runs even on admin queries. Keep it minimal.
    | Over-eager loading (too many relationships in $with) is also bad.
    */
    protected $with = ['user', 'category'];
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'content',
        'views',
        'cover_image',
        'status',
        'is_featured',
        'ai_summary',
        'ai_metadata',
        'published_at',
    ];

    /*
    |--------------------------------------------------------------------------
    | Casts
    |--------------------------------------------------------------------------
    | Automatically cast DB column types to PHP types when reading the model.
    | 'ai_metadata' is stored as JSON in the DB but will be decoded to an array.
    | 'published_at' is a timestamp — cast to Carbon instance for easy formatting.
    | 'is_featured' cast to boolean so we get true/false instead of 0/1.
    */
    protected $casts = [
        'ai_metadata'  => 'array',
        'published_at' => 'datetime',
        'is_featured'  => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Model Boot — Auto Slug Generation
    |--------------------------------------------------------------------------
    | The `booted()` method runs lifecycle hooks. Here we auto-generate a
    | unique slug from the title before creating or updating if none is given.
    */
    protected static function booted(): void
    {
        static::creating(function ($post) {
            if (empty($post->slug)) {
                $post->slug = static::generateUniqueSlug($post->title);
            }
        });

        static::updating(function ($post) {
            if (empty($post->slug)) {
                $post->slug = static::generateUniqueSlug($post->title, $post->id);
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Unique Slug Generator
    |--------------------------------------------------------------------------
    | Generates a slug from the title, then checks DB for duplicates.
    | If "my-post" exists, it tries "my-post-1", "my-post-2", etc.
    | We exclude the current post ID on update to avoid false conflicts.
    */
    protected static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $slug = Str::slug($title);
        $original = $slug;
        $count = 1;

        while (
        static::where('slug', $slug)
            ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $original . '-' . $count++;
        }

        return $slug;
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * A post belongs to a single user (the author).
     * Foreign key: posts.user_id → users.id
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * A post belongs to one category.
     * Foreign key: posts.category_id → categories.id
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Tags Relationship
    |--------------------------------------------------------------------------
    | A post can have many tags, and a tag can belong to many posts.
    | This is managed through the post_tag pivot table.
    |
    | withTimestamps() is NOT called here because your post_tag migration
    | does not include created_at/updated_at columns.
    |
    | Usage:
    |   $post->tags                          → collection of tags
    |   $post->tags->pluck('name')           → ['laravel', 'php']
    |   $post->tags()->sync([1, 3, 5])       → replace all tags
    |   $post->tags()->attach($tagId)        → add a tag
    |   $post->tags()->detach($tagId)        → remove a tag
    */
    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'post_tag');
    }


    /**
     * A post has many comments.
     * Foreign key: comments.post_id
     *
     * Usage:
     *   $post->comments                    → all comments (approved + pending)
     *   $post->comments()->approved()->get() → only approved comments
     *   $post->comments()->count()          → total comment count
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }


    /*
    |--------------------------------------------------------------------------
    | Scopes (Query Helpers)
    |--------------------------------------------------------------------------
    | Local scopes let you chain reusable query conditions cleanly.
    | Usage: Post::published()->get() or Post::featured()->latest()->get()
    */

    /** Only return published posts */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /** Only return featured posts */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /** Only return draft posts */
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors (Computed Attributes)
    |--------------------------------------------------------------------------
    | Accessors let you add virtual read-only attributes to a model.
    | Access like: $post->cover_image_url
    */

    /*
| Cover image URL, or the default placeholder when the post has no cover.
| No exists() check: that was one disk lookup per post on every list page.
*/
    public function getCoverImageUrlAttribute(): string
    {
        return $this->cover_image
            ? asset('storage/' . $this->cover_image)
            : asset('images/default-cover.svg');
    }

    /**
     * Returns a human-readable label for the status badge.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'published' => 'Published',
            'scheduled'  => 'Scheduled',
            default      => 'Draft',
        };
    }

    /*
|--------------------------------------------------------------------------
| Claps Relationship
|--------------------------------------------------------------------------
| A post has many clap records — one per user who has clapped.
| The total clap count is the SUM of all count values, not the
| number of rows. This is because each user can clap multiple times
| and their total is stored in a single row.
|
| Example:
|   User A clapped 5 times → one row with count=5
|   User B clapped 3 times → one row with count=3
|   Total claps on post = 5+3 = 8 (not 2 rows)
*/
    public function claps()
    {
        return $this->hasMany(Clap::class);
    }

    /*
    |--------------------------------------------------------------------------
    | totalClaps() — Sum of all clap counts on this post
    |--------------------------------------------------------------------------
    | We use sum('count') not count() because each row stores how many
    | times that user clapped — not just whether they clapped.
    |
    | Usage: $post->totalClaps()
    */
    public function totalClaps(): int
    {
        return $this->claps()->sum('count');
    }

    /*
    |--------------------------------------------------------------------------
    | userClaps() — How many times the current user has clapped
    |--------------------------------------------------------------------------
    | Returns 0 if:
    |   - No user is logged in
    |   - The logged-in user has never clapped on this post
    |
    | Usage: $post->userClaps()
    */
    public function userClaps(): int
    {
        if (!auth()->check()) {
            return 0;
        }

        $clap = $this->claps()
            ->where('user_id', auth()->id())
            ->first();

        return $clap ? $clap->count : 0;
    }

    /*
|--------------------------------------------------------------------------
| Bookmarks Relationship
|--------------------------------------------------------------------------
| A post can be bookmarked by many users.
| Each bookmark is one row in the bookmarks table.
|
| Usage:
|   $post->bookmarks          → collection of all bookmark records
|   $post->bookmarks()->count() → how many users bookmarked this post
*/
    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class);
    }

    /*
    |--------------------------------------------------------------------------
    | isBookmarkedBy() — Check if a specific user bookmarked this post
    |--------------------------------------------------------------------------
    | Returns true or false.
    |
    | Usage in controllers:
    |   $post->isBookmarkedBy(auth()->user())
    |
    | Usage in views:
    |   @if($post->isBookmarkedBy(auth()->user()))
    |
    | WHY a method instead of a property?
    | Because we need to pass the user — a property cannot take arguments.
    */
    public function isBookmarkedBy(?User $user): bool
    {
        if (!$user) {
            return false; // guests can never have bookmarks
        }

        /*
        | exists() is more efficient than count() > 0 or first() !== null
        | because it stops as soon as it finds one matching row.
        | The SQL it runs:
        | SELECT EXISTS(SELECT 1 FROM bookmarks WHERE post_id=X AND user_id=Y)
        */
        return $this->bookmarks()
            ->where('user_id', $user->id)
            ->exists();
    }

    /*
|--------------------------------------------------------------------------
| formattedViews() — Human-readable view count
|--------------------------------------------------------------------------
| 1234    → "1,234"
| 12345   → "12.3K"
| 1234567 → "1.2M"
*/
    public function getFormattedViewsAttribute(): string
    {
        $views = $this->views ?? 0;

        if ($views >= 1_000_000) {
            return round($views / 1_000_000, 1) . 'M';
        }

        if ($views >= 10_000) {
            return round($views / 1_000, 1) . 'K';
        }

        return number_format($views);
    }


    /*
| reactions() relationship
*/
    public function reactions(): HasMany
    {
        return $this->hasMany(Reaction::class);
    }

    /*
    |--------------------------------------------------------------------------
    | getReactionCounts() — Get count of each reaction type for this post
    |--------------------------------------------------------------------------
    | Returns an array like:
    |   ['like' => 5, 'insightful' => 2, 'love' => 8, 'funny' => 1]
    |
    | We use a single query with groupBy instead of four separate
    | COUNT queries — much more efficient.
    */
    public function getReactionCounts(): array
    {
        $counts = $this->reactions()
            ->selectRaw('type, COUNT(*) as count')
            ->groupBy('type')
            ->pluck('count', 'type')
            ->toArray();

        /*
        | Ensure all four types are present even if count is 0.
        | This prevents "undefined index" errors in the blade view.
        */
        return array_merge(
            ['like' => 0, 'insightful' => 0, 'love' => 0, 'funny' => 0],
            $counts
        );
    }


    /*
    | A post can belong to multiple series.
    | We return the first series for convenience on the post page.
    */
    public function series(): BelongsToMany
    {
        return $this->belongsToMany(Series::class, 'series_posts')
            ->withPivot('order')
            ->orderByPivot('order', 'asc');
    }

    /*
    | Get the first series this post belongs to (most posts are in one series).
    | Returns null if this post is not part of any series.
    */
    public function getFirstSeriesAttribute(): ?Series
    {
        return $this->series->first();
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(PostRevision::class)->orderByDesc('created_at');
    }


    public function trendingScore(): HasOne
    {
        return $this->hasOne(PostTrendingScore::class);
    }

    public function isTrending(): bool
    {
        return $this->trendingScore()->exists();
    }
}
