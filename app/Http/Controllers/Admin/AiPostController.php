<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Services\Ai\AiUsageLimiter;
use App\Services\Ai\PostAiService;
use App\Services\CacheService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AiPostController extends Controller
{
    public function summarize(
        Request $request,
        PostAiService $postAi,
        AiUsageLimiter $limiter,
        CacheService $cache,
    ): JsonResponse {
        $validated = $request->validate([
            'title'   => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'post_id' => ['nullable', 'integer', 'exists:posts,id'],
        ]);

        try {
            $result = $postAi->summarize(
                title:       $validated['title'],
                htmlContent: $validated['content'],
                user:        $request->user(),
            );

            // If editing an existing post, also persist ai_metadata right away so the show page stays rich.
            if (! empty($validated['post_id'])) {
                $post = Post::find($validated['post_id']);

                if ($post && (
                        $request->user()->can('edit all posts')
                        || ($request->user()->can('edit own posts') && $post->user_id === $request->user()->id)
                    )) {
                    $post->forceFill([
                        'ai_metadata' => array_merge($post->ai_metadata ?? [], $result['metadata']),
                    ])->saveQuietly();
                    $cache->clearPostCaches($post);
                }
            }

            return response()->json([
                'success'   => true,
                'summary'   => $result['summary'],
                'metadata'  => $result['metadata'],
                'remaining' => $limiter->remaining($request->user()),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
