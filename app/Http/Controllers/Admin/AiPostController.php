<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Tag;
use App\Services\Ai\AiUsageLimiter;
use App\Services\Ai\PostAiService;
use App\Services\CacheService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function outline(
        Request $request,
        PostAiService $postAi,
        AiUsageLimiter $limiter,
    ): JsonResponse {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:255'],
            'notes' => ['nullable', 'string', 'max:600'],
        ]);

        try {
            $html = $postAi->generateOutline(
                title: $validated['title'],
                notes: $validated['notes'] ?? null,
                user:  $request->user(),
            );

            return response()->json([
                'success'   => true,
                'html'      => $html,
                'remaining' => $limiter->remaining($request->user()),
            ]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function rewrite(
        Request $request,
        PostAiService $postAi,
        AiUsageLimiter $limiter,
    ): JsonResponse {
        $validated = $request->validate([
            'text' => ['required', 'string', 'min:20', 'max:20000'],
            'tone' => ['required', 'string', Rule::in(array_keys(PostAiService::ALLOWED_TONES))],
        ]);

        try {
            $html = $postAi->rewrite(
                text: $validated['text'],
                tone: $validated['tone'],
                user: $request->user(),
            );

            return response()->json([
                'success'   => true,
                'html'      => $html,
                'remaining' => $limiter->remaining($request->user()),
            ]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function suggestTitles(
        Request $request,
        PostAiService $postAi,
        AiUsageLimiter $limiter,
    ): JsonResponse {
        $validated = $request->validate([
            'title'   => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
        ]);

        try {
            $titles = $postAi->suggestTitles(
                currentTitle: (string) ($validated['title'] ?? ''),
                htmlContent:  (string) ($validated['content'] ?? ''),
                user:         $request->user(),
            );

            return response()->json([
                'success'   => true,
                'titles'    => $titles,
                'remaining' => $limiter->remaining($request->user()),
            ]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function suggestTags(
        Request $request,
        PostAiService $postAi,
        AiUsageLimiter $limiter,
    ): JsonResponse {
        $validated = $request->validate([
            'title'   => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
        ]);

        try {
            $tags = Tag::orderBy('name')->get(['id', 'name']);

            $result = $postAi->suggestTags(
                title:         (string) ($validated['title'] ?? ''),
                htmlContent:   (string) ($validated['content'] ?? ''),
                availableTags: $tags->map(fn (Tag $t) => ['id' => $t->id, 'name' => $t->name])->all(),
                user:          $request->user(),
            );

            $matchedTags = $tags
                ->whereIn('id', $result['matched_ids'])
                ->map(fn (Tag $t) => ['id' => $t->id, 'name' => $t->name])
                ->values()
                ->all();

            return response()->json([
                'success'         => true,
                'matched_tags'    => $matchedTags,
                'new_suggestions' => $result['new_suggestions'],
                'remaining'       => $limiter->remaining($request->user()),
            ]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }
}
