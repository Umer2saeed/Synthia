<?php

namespace App\Console\Commands;

use App\Models\Comment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

class CommentsDoctor extends Command
{
    protected $signature = 'comments:doctor';
    protected $description = 'Checks that the comment reply system is installed completely';

    public function handle(): int
    {
        $read = fn (string $path) => is_file($path) ? file_get_contents($path) : '';

        $partial = $read(resource_path('views/frontend/partials/_comment.blade.php'));
        $page    = $read(resource_path('views/frontend/post.blade.php'));
        $blog    = $read(app_path('Http/Controllers/Frontend/BlogController.php'));
        $route   = Route::getRoutes()->getByName('comments.store');

        $checks = [
            ['comments.parent_id column exists',                 Schema::hasColumn('comments', 'parent_id'),                         'php artisan migrate'],
            ['Comment::replies() and parent() exist',            method_exists(Comment::class, 'replies') && method_exists(Comment::class, 'parent'), 'Add the relations to app/Models/Comment.php (step 1.3)'],
            ['Comment::scopeVisibleTo() exists',                 method_exists(Comment::class, 'scopeVisibleTo'),                    'Add scopeVisibleTo() to app/Models/Comment.php (step 1.3)'],
            ['config/comments.php is loaded',                    config('comments.trusted_roles') !== null,                          'Create config/comments.php, then: php artisan config:clear'],
            ['CommentThreadService exists',                      class_exists(\App\Services\CommentThreadService::class),            'Create app/Services/CommentThreadService.php (step 1.4)'],
            ['CommentPublisher exists',                          class_exists(\App\Services\CommentPublisher::class),                'Create app/Services/CommentPublisher.php (step 1.4)'],
            ['NewReplyNotification exists',                      class_exists(\App\Notifications\NewReplyNotification::class),       'Create app/Notifications/NewReplyNotification.php (step 1.4)'],
            ['comments.store uses PostCommentController',        $route && str_contains($route->getActionName(), 'PostCommentController'), 'Update the comments.store route in routes/web.php (step 1.5)'],
            ['BlogController::show() uses CommentThreadService', str_contains($blog, 'CommentThreadService'),                        'Edit show() in BlogController (step 1.6)'],
            ['Comment partial has reply slot + replies box',     str_contains($partial, 'reply-slot') && str_contains($partial, 'data-replies-for'), 'Replace _comment.blade.php with the full partial from the earlier message'],
            ['Replies box hides itself when empty',              str_contains($partial, "\$replies->isEmpty() ? 'hidden'"),           'Apply edit 1.8a to _comment.blade.php'],
            ['Post page has the reply script',                   str_contains($page, 'data-reply-ui'),                               'Paste the reply block from step 2.2 into post.blade.php'],
            ['Post page related loop keeps $post intact',        ! preg_match('/@foreach\(\s*\$relatedPosts\s+as\s+\$post\s*\)/', $page), 'Rename the related-posts loop variable to $relatedPost'],
        ];

        $failed = 0;

        foreach ($checks as [$label, $ok, $fix]) {
            if ($ok) {
                $this->line("  <info>✓</info> {$label}");
            } else {
                $failed++;
                $this->line("  <error>✗</error> {$label}");
                $this->line("      → {$fix}");
            }
        }

        $this->newLine();
        $failed === 0
            ? $this->info('All checks passed. The reply system is installed completely.')
            : $this->error("{$failed} check(s) failed. Fix them in the order shown above.");

        return $failed === 0 ? self::SUCCESS : self::FAILURE;
    }
}
