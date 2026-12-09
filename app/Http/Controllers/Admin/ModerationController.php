<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\CommentFlag;
use App\Services\CommentPublisher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ModerationController extends Controller
{
    public function __construct(private CommentPublisher $publisher) {}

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

        // Notify only when it really just became public
        if ($wasPending) {
            $this->publisher->published($comment);
        }

        return back()->with('success', 'Comment approved.');
    }

    // A true/false column has no "rejected" state, so rejecting removes the comment (and its replies).
    public function reject(Comment $comment): RedirectResponse
    {
        $comment->delete();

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

            $pending->each(fn (Comment $c) => $this->publisher->published($c));

            return back()->with('success', $pending->count() . ' comment(s) approved.');
        }

        $count = Comment::whereIn('id', $request->ids)->delete();

        return back()->with('success', "{$count} comment(s) removed.");
    }
}
