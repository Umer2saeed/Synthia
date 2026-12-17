<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\CommentFlag;
use App\Services\CommentPublisher;
use App\Services\NotificationDispatcher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ModerationController extends Controller
{
    public function __construct(
        private CommentPublisher $publisher,
        private NotificationDispatcher $notifications,
    ) {}

    public function index()
    {
        $pendingComments = Comment::where('is_approved', false)
            ->with(['user', 'post:id,title,slug', 'parent.user'])
            ->withCount('flags')
            ->orderByDesc('created_at')
            ->paginate(20, ['*'], 'pending_page');

        $flaggedComments = Comment::where('is_approved', true)
            ->whereHas('flags')
            ->with(['user', 'post:id,title,slug', 'flags.user', 'parent.user'])
            ->withCount('flags')
            ->orderByDesc('flags_count')
            ->paginate(20, ['*'], 'flagged_page');

        $pendingCount = Comment::where('is_approved', false)->count();
        $flaggedCount = Comment::where('is_approved', true)->whereHas('flags')->count();

        return view('admin.moderation.index', compact(
            'pendingComments', 'flaggedComments', 'pendingCount', 'flaggedCount'
        ));
    }

    public function approve(Comment $comment): RedirectResponse
    {
        $wasPending = ! $comment->is_approved;

        $comment->update(['is_approved' => true]);
        $comment->flags()->delete();

        if ($wasPending) {
            $this->publisher->published($comment);
            // Event 3: Notify the commenter that a moderator approved their comment
            $this->notifications->notifyCommentApproved($comment, auth()->id());
            // Event 6: Quietly decrement/clear staff moderation count
            $this->notifications->syncPendingModeration(showToast: false);
        }

        return back()->with('success', 'Comment approved.');
    }

    public function reject(Comment $comment): RedirectResponse
    {
        $wasPending = ! $comment->is_approved;
        $comment->delete();

        if ($wasPending) {
            $this->notifications->syncPendingModeration(showToast: false);
        }

        return back()->with('success', 'Comment removed.');
    }

    public function dismiss(Comment $comment): RedirectResponse
    {
        $comment->flags()->delete();

        return back()->with('success', 'Flags dismissed. The comment stays published.');
    }

    public function bulk(Request $request): RedirectResponse
    {
        $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'ids'    => ['required', 'array', 'min:1'],
            'ids.*'  => ['integer', 'exists:comments,id'],
        ]);

        if ($request->action === 'approve') {
            $pending = Comment::whereIn('id', $request->ids)->where('is_approved', false)->get();

            CommentFlag::whereIn('comment_id', $request->ids)->delete();
            Comment::whereIn('id', $pending->pluck('id'))->update(['is_approved' => true]);

            $moderatorId = auth()->id();
            $pending->each(function (Comment $c) use ($moderatorId) {
                $this->publisher->published($c);
                $this->notifications->notifyCommentApproved($c, $moderatorId);
            });

            if ($pending->isNotEmpty()) {
                $this->notifications->syncPendingModeration(showToast: false);
            }

            return back()->with('success', $pending->count() . ' comment(s) approved.');
        }

        $hadPending = Comment::whereIn('id', $request->ids)->where('is_approved', false)->exists();
        $count      = Comment::whereIn('id', $request->ids)->delete();

        if ($hadPending) {
            $this->notifications->syncPendingModeration(showToast: false);
        }

        return back()->with('success', "{$count} comment(s) removed.");
    }
}
