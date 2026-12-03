<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePostRequest;
use App\Http\Requests\Admin\UpdatePostRequest;
use App\Jobs\OptimizePostCoverJob;
use App\Jobs\SendPostPublishedNotificationJob;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Post;
use App\Models\PostDraft;
use App\Models\Series;
use App\Models\SeriesPost;
use App\Models\Tag;
use App\Services\SanitizationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Services\RevisionService;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PostController extends Controller
{
    private const SORTABLE = ['title', 'category', 'views', 'created_at'];
    /*
    |--------------------------------------------------------------------------
    | index() — List posts
    |--------------------------------------------------------------------------
    | Admins and editors see ALL posts.
    | Authors only see THEIR OWN posts.
    | This is enforced here in the query, not just in the view.
    */
//    public function index(Request $request)
//    {
//        $query = Post::with(['user', 'category', 'tags'])->withCount(['comments'])->latest();
//
//        if (!auth()->user()->can('edit all posts')) {
//            $query->where('user_id', auth()->id());
//        }
//
//        // Filters
//        if ($request->filled('status')) {
//            $query->where('status', $request->status);
//        }
//
//        if ($request->filled('search')) {
//            $query->where('title', 'like', '%' . $request->search . '%');
//        }
//
//        $posts = $query->paginate(10)->withQueryString();
//
//        return view('admin.posts.index', compact('posts'));
//    }

    public function index(Request $request)
    {
        // Only whitelisted columns can be sorted, so nothing in the URL can reach the SQL.
        $sort = in_array($request->query('sort'), self::SORTABLE, true) ? $request->query('sort') : 'created_at';
        $dir  = $request->query('dir') === 'asc' ? 'asc' : 'desc';

        $query = Post::query()
            ->select('posts.*')
            ->with(['user', 'category', 'tags'])
            ->withCount(['comments']);

        if ($sort === 'category') {
            // The join is only added when sorting by category name.
            $query->leftJoin('categories', 'categories.id', '=', 'posts.category_id')
                ->orderBy('categories.name', $dir);
        } else {
            $query->orderBy('posts.' . $sort, $dir);
        }

        // Tie-breaker: rows with the same value never repeat or vanish between pages.
        $query->orderBy('posts.id', 'desc');

        if (! auth()->user()->can('edit all posts')) {
            $query->where('posts.user_id', auth()->id());
        }

        if ($request->filled('status')) {
            $query->where('posts.status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('posts.title', 'like', '%' . $request->search . '%');
        }

        $posts = $query->paginate(10)->withQueryString();

        return view('admin.posts.index', compact('posts'));
    }

    /*
    |--------------------------------------------------------------------------
    | create() — Show create form
    |--------------------------------------------------------------------------
    | Any user with 'create posts' can reach this.
    | Already protected by 'access admin panel' middleware on the route.
    */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $tags       = Tag::orderBy('name')->get();
        $seriesList = Series::orderBy('title')->get(['id', 'title']);

        $autosaveDraft = PostDraft::where('user_id', auth()->id())
            ->whereNull('post_id')
            ->first();

        // The status chosen in Settings. Authors cannot publish, so they always start on draft.
        $defaultStatus = app(\App\Services\SettingsService::class)->get('default_post_status', 'draft');

        if ($defaultStatus === 'published' && ! auth()->user()->can('publish posts')) {
            $defaultStatus = 'draft';
        }

        return view('admin.posts.create', compact('categories', 'tags', 'autosaveDraft', 'seriesList', 'defaultStatus'));
    }

    /*
    |--------------------------------------------------------------------------
    | store() — Save new post
    |--------------------------------------------------------------------------
    | KEY RULE: Authors cannot publish. If an author submits with
    | status = 'published' or 'scheduled', we override it to 'draft'.
    | Only users with 'publish posts' permission can set those statuses.
    */
    public function store(StorePostRequest $request)
    {
        $t0 = microtime(true);                                          // [timing] remove later

        $validated = $request->validated();

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('posts', 'public');
        }

        if (empty($validated['slug'])) {
            $validated['slug'] = Post::generateUniqueSlug($validated['title']);
        }

        $validated['user_id']     = auth()->id();
        $validated['is_featured'] = $request->boolean('is_featured');

        $validated['content'] = app(SanitizationService::class)->cleanRichText($validated['content'] ?? '');

        $t1 = microtime(true);                                          // [timing]

        /*
        | One transaction for all writes: one commit instead of one per statement.
        | The queue jobs are dispatched AFTER it, once the data really exists.
        */
        $post = DB::transaction(function () use ($validated, $request) {
            $post = Post::create($validated);
            $post->tags()->sync($request->input('tags', []));

            $this->syncPostSeries($post, $request);

            ActivityLog::record(
                action:      ActivityLog::ACTION_POST_CREATED,
                description: 'Created post "' . $post->title . '"',
                model:       $post,
            );

            if ($post->status === 'published') {
                ActivityLog::record(
                    action:      ActivityLog::ACTION_POST_PUBLISHED,
                    description: 'Published post "' . $post->title . '"',
                    model:       $post,
                );
            }

            PostDraft::where('user_id', auth()->id())->whereNull('post_id')->delete();

            return $post;
        });

        $t2 = microtime(true);                                          // [timing]

        if (! empty($validated['cover_image'])) {
            OptimizePostCoverJob::dispatch($post, $validated['cover_image']);
        }

        Log::info(sprintf(                                              // [timing]
            '[save-timing] store: prepare+sanitize %d ms | database %d ms | total %d ms',
            ($t1 - $t0) * 1000, ($t2 - $t1) * 1000, (microtime(true) - $t0) * 1000
        ));

        return redirect()->route('admin.posts.index')
            ->with('success', 'Post created successfully.');
    }


    /*
    |--------------------------------------------------------------------------
    | show() — View single post detail
    |--------------------------------------------------------------------------
    */
    public function show(Post $post)
    {
        $post->load(['user', 'category', 'tags']);
        return view('admin.posts.show', compact('post'));
    }

    /*
    |--------------------------------------------------------------------------
    | edit() — Show edit form
    |--------------------------------------------------------------------------
    | Authors can only edit their own posts.
    | Admins and editors can edit any post.
    */
    public function edit(Post $post)
    {
        $this->authorizePostAccess($post, 'edit');

        $categories = Category::orderBy('name')->get();
        $tags       = Tag::orderBy('name')->get();
        $postTagIds = $post->tags->pluck('id')->toArray();
        $seriesList  = Series::orderBy('title')->get(['id', 'title']); // ← add

        /*
        | Current series assignment for this post — if any.
        */
        $postSeries = $post->series->first();
        $postSeriesOrder = $postSeries
            ? \App\Models\SeriesPost::where('series_id', $postSeries->id)
                ->where('post_id', $post->id)
                ->value('order')
            : null;

        $autosaveDraft = PostDraft::where('user_id', auth()->id())
            ->where('post_id', $post->id)
            ->first();

        return view('admin.posts.edit', compact(
            'post', 'categories', 'tags', 'postTagIds', 'autosaveDraft', 'postSeries', 'postSeriesOrder', 'seriesList'));
    }

    /*
    |--------------------------------------------------------------------------
    | update() — Save changes to existing post
    |--------------------------------------------------------------------------
    | Same ownership check as edit().
    | Same publish + featured enforcement as store().
    */

    public function update(UpdatePostRequest $request, Post $post)
    {
        $t0 = microtime(true);                                          // [timing] remove later

        $previousStatus = $post->status;

        $validated = $request->validated();

        $oldCover = null;
        if ($request->hasFile('cover_image')) {
            $oldCover = $post->cover_image;
            $validated['cover_image'] = $request->file('cover_image')->store('posts', 'public');
        } else {
            unset($validated['cover_image']);
        }

        if (empty($validated['slug'])) {
            $validated['slug'] = Post::generateUniqueSlug($validated['title'], $post->id);
        }

        $validated['content'] = app(SanitizationService::class)->cleanRichText($validated['content'] ?? '');

        $t1 = microtime(true);                                          // [timing]

        DB::transaction(function () use ($post, $validated, $request, $previousStatus) {
            // The revision must be taken BEFORE the update, so it holds the old content.
            app(RevisionService::class)->snapshot($post);

            $post->update($validated);
            $post->tags()->sync($request->input('tags', []));

            $this->syncPostSeries($post, $request);

            ActivityLog::record(
                action:      ActivityLog::ACTION_POST_UPDATED,
                description: 'Updated post "' . $post->title . '"',
                model:       $post,
            );

            // Compare with the status captured before the save (getOriginal() is already overwritten here).
            if ($previousStatus !== 'published' && $post->status === 'published') {
                ActivityLog::record(
                    action:      ActivityLog::ACTION_POST_PUBLISHED,
                    description: 'Published post "' . $post->title . '"',
                    model:       $post,
                );
            }

            PostDraft::where('user_id', auth()->id())->where('post_id', $post->id)->delete();
        });

        $t2 = microtime(true);                                          // [timing]

        // The old cover file is only removed after the database save succeeded.
        if ($oldCover) {
            Storage::disk('public')->delete($oldCover);
        }

        if ($request->hasFile('cover_image') && ! empty($validated['cover_image'])) {
            OptimizePostCoverJob::dispatch($post->fresh(), $validated['cover_image']);
        }

        $nowPublished    = $post->status === 'published';
        $wasNotPublished = $previousStatus !== 'published';
        $isNotOwnPost    = $post->user_id !== auth()->id();

        if ($nowPublished && $wasNotPublished && $isNotOwnPost) {
            SendPostPublishedNotificationJob::dispatch($post->fresh());
        }

        Log::info(sprintf(                                              // [timing]
            '[save-timing] update: prepare+sanitize %d ms | database %d ms | total %d ms',
            ($t1 - $t0) * 1000, ($t2 - $t1) * 1000, (microtime(true) - $t0) * 1000
        ));

        return redirect()->route('admin.posts.index')->with('success', 'Post updated successfully.');
    }

    private function syncPostSeries(\App\Models\Post $post, Request $request): void
    {
        $seriesId = $request->input('series_id');
        $order    = (int) $request->input('series_order', 1);

        /*
        | Remove from any existing series first.
        */
        SeriesPost::where('post_id', $post->id)->delete();

        if ($seriesId) {
            SeriesPost::create([
                'series_id' => $seriesId,
                'post_id'   => $post->id,
                'order'     => max(1, $order),
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | destroy() — Soft delete post
    |--------------------------------------------------------------------------
    | Authors can only delete their own posts.
    | Admins and editors can delete any post.
    */
    public function destroy(Post $post)
    {
        $this->authorizePostAccess($post, 'delete');

        $post->delete();

        ActivityLog::record(
            action:      ActivityLog::ACTION_POST_DELETED,
            description: 'Moved post "' . $post->title . '" to trash',
            model:       $post,
        );

        return redirect()->route('admin.posts.index')
            ->with('success', 'Post moved to trash.');
    }

    /*
    |--------------------------------------------------------------------------
    | authorizePostAccess() — Reusable ownership + permission check
    |--------------------------------------------------------------------------
    | Called by edit(), update(), destroy() to avoid repeating the same
    | logic three times.
    |
    | $action is either 'edit' or 'delete'.
    |
    | Logic:
    |   - If user has 'edit all posts' or 'delete all posts' → allow (admin/editor)
    |   - If user owns the post → allow (author)
    |   - Otherwise → abort 403
    */
    private function authorizePostAccess(Post $post, string $action): void
    {
        $allPermission = $action === 'edit' ? 'edit all posts' : 'delete all posts';
        $ownPermission = $action === 'edit' ? 'edit own posts' : 'delete own posts';

        $canAll = auth()->user()->can($allPermission);
        $canOwn = auth()->user()->can($ownPermission) && $post->user_id === auth()->id();

        if (!$canAll && !$canOwn) {
            abort(403, 'You do not have permission to ' . $action . ' this post.');
        }
    }

    /*
|--------------------------------------------------------------------------
| trash() — List all soft-deleted posts
|--------------------------------------------------------------------------
| Post::onlyTrashed() returns ONLY records where deleted_at is not null.
| This is the opposite of the default which excludes soft deleted records.
|
| Only admin and editor can see all trashed posts.
| Authors can only see their own trashed posts.
*/
    public function trash(Request $request)
    {
        $query = Post::onlyTrashed()
            ->with(['user', 'category'])
            ->latest('deleted_at'); // most recently trashed first

        /*
        | Same ownership scoping as index() —
        | authors only see their own trashed posts.
        */
        if (!auth()->user()->can('delete all posts')) {
            $query->where('user_id', auth()->id());
        }

        // Search within trash
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $posts = $query->paginate(10)->withQueryString();

        return view('admin.posts.trash', compact('posts'));
    }

    /*
    |--------------------------------------------------------------------------
    | restore() — Restore a soft-deleted post
    |--------------------------------------------------------------------------
    | Post::onlyTrashed()->findOrFail() is needed because the default
    | Post::findOrFail() EXCLUDES soft deleted records — it would 404.
    |
    | After restore() the post goes back to its previous status (draft,
    | published, etc.) exactly as it was before deletion.
    */
    public function restore(Request $request, int $id)
    {
        /*
        | We use int $id instead of Post $id because Laravel's model binding
        | automatically excludes soft deleted records. We need to find the
        | trashed record manually using onlyTrashed().
        */
        $post = Post::onlyTrashed()->findOrFail($id);

        /*
        | Ownership check — same logic as edit() and destroy().
        | Authors can only restore their own posts.
        */
        $this->authorizePostAccess($post, 'delete');

        $post->restore();

        ActivityLog::record(
            action:      ActivityLog::ACTION_POST_RESTORED,
            description: 'Restored post "' . $post->title . '" from trash',
            model:       $post,
        );

        return redirect()->route('admin.posts.trash')
            ->with('success', "Post \"{$post->title}\" restored successfully.");
    }

    /*
    |--------------------------------------------------------------------------
    | forceDelete() — Permanently delete a post with no recovery
    |--------------------------------------------------------------------------
    | forceDelete() bypasses soft deletes and removes the record from the
    | database permanently. The cover image file is also deleted from storage
    | since there is no way to recover the post anyway.
    |
    | This is a destructive action — we add extra confirmation in the view.
    */
    public function forceDelete(int $id)
    {
        $post = Post::onlyTrashed()->findOrFail($id);

        $this->authorizePostAccess($post, 'delete');

        /*
        | Delete the cover image from storage before removing the DB record.
        | If we delete the record first and then fail on storage, we get an
        | orphaned file. Deleting the file first is safer.
        */
        if ($post->cover_image) {
            Storage::disk('public')->delete($post->cover_image);
        }

        /*
        | Detach all tag relationships from the pivot table.
        | forceDelete() does NOT automatically clean up pivot records
        | because the cascade only works on soft deletes, not force deletes
        | in all database configurations.
        */
        $post->tags()->detach();

        $post->forceDelete();

        return redirect()->route('admin.posts.trash')
            ->with('success', "Post permanently deleted.");
    }
}
