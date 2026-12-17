<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\StoreCommentRequest;
use App\Models\Comment;
use App\Models\Post;
use App\Services\CommentPublisher;
use App\Services\SettingsService;
use App\Services\SpamFilterService;
use App\Services\NotificationDispatcher;
use Illuminate\Http\JsonResponse;

class PostCommentController extends Controller
{
    public function __construct(private CommentPublisher $publisher) {}

    public function store(StoreCommentRequest $request): JsonResponse
    {
        if (! app(SettingsService::class)->bool('comments_open', true)) {
            return $this->fail('Comments are currently closed.', 403);
        }

        $request->validate(['parent_id' => ['nullable', 'integer']]);

        $content = $request->validated()['content'];
        $rootId  = null;

        if ($request->filled('parent_id')) {
            /*
            | Replies: the PARENT decides which post the reply belongs to, so a wrong post_id
            | from the browser can never misplace a reply.
            | A reply to a reply joins the top-level comment's thread (two levels, always).
            */
            $parent = Comment::where('is_approved', true)->find($request->input('parent_id'));

            if (! $parent) {
                return $this->fail('You can no longer reply to that comment. It may have been removed.', 422);
            }

            $rootId = $parent->parent_id ?? $parent->id;
            $post   = Post::published()->find($parent->post_id);
        } else {
            $post = Post::published()->find($request->validated()['post_id']);
        }

        if (! $post) {
            return $this->fail('This article is no longer available.', 404);
        }

        // The same text posted again within a minute is almost always a double click
        $duplicate = Comment::where('user_id', auth()->id())
            ->where('post_id', $post->id)
            ->where('parent_id', $rootId)
            ->where('content', $content)
            ->where('created_at', '>=', now()->subSeconds((int) config('comments.duplicate_window', 60)))
            ->exists();

        if ($duplicate) {
            return $this->fail('You already posted that.', 422);
        }

        $isApproved = $this->shouldAutoApprove($content);

        // forceFill: an incomplete $fillable can never silently drop parent_id again
        $comment = (new Comment())->forceFill([
            'user_id'     => auth()->id(),
            'post_id'     => $post->id,
            'parent_id'   => $rootId,
            'content'     => $content,
            'is_approved' => $isApproved,
        ]);
        $comment->save();

        $comment->load('user');
        $comment->setRelation('replies', collect());

        if ($isApproved) {
            $this->publisher->published($comment);
        } else {
            // Event 6: Alert staff that a new comment is awaiting moderation
            app(NotificationDispatcher::class)->syncPendingModeration(showToast: true);
        }

        $noun = $rootId ? 'reply' : 'comment';

        return response()->json([
            'success'   => true,
            'html'      => view('frontend.partials._comment', [
                'comment'           => $comment,
                'commentsOpen'      => true,
                'likedCommentIds'   => [],
                'flaggedCommentIds' => [],
            ])->render(),
            'count'     => $post->comments()->approved()->count(),
            'parent_id' => $rootId,
            'is_reply'  => (bool) $rootId,
            'pending'   => ! $isApproved,
            'message'   => $isApproved ? ucfirst($noun) . ' posted.' : "Your {$noun} is awaiting moderation.",
        ]);
    }

    /*
    | Spam always waits. Trusted roles (config/comments.php) publish immediately.
    | Everyone else follows the "Auto-approve comments" switch in Settings.
    */
    private function shouldAutoApprove(string $content): bool
    {
        if (app(SpamFilterService::class)->isSpam($content)) {
            return false;
        }

        if (auth()->user()->hasAnyRole(config('comments.trusted_roles', ['admin', 'editor']))) {
            return true;
        }

        return app(SettingsService::class)->bool('comments_auto_approve', false);
    }

    private function fail(string $message, int $status): JsonResponse
    {
        return response()->json(['success' => false, 'message' => $message], $status);
    }
}
