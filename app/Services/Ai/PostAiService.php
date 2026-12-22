<?php

namespace App\Services\Ai;

use App\Models\User;
use App\Services\SanitizationService;
use Illuminate\Support\Str;
use RuntimeException;

class PostAiService
{
    public const MIN_CONTENT_CHARS = 150;
    private const MAX_INPUT_CHARS  = 12000;

    public function __construct(
        private readonly AiService $ai,
        private readonly SanitizationService $sanitizer,
    ) {}

    /**
     * Generate a concise summary (<= 500 chars) and structured metadata for a post.
     *
     * @return array{summary: string, metadata: array<string, mixed>}
     */
    public function summarize(string $title, string $htmlContent, ?User $user = null): array
    {
        $plainText = $this->sanitizer->cleanText($htmlContent);

        if (mb_strlen($plainText) < self::MIN_CONTENT_CHARS) {
            throw new RuntimeException(
                'Write at least ' . self::MIN_CONTENT_CHARS . ' characters of post content before generating an AI summary.'
            );
        }

        $wordCount   = str_word_count($plainText);
        $readingMins = max(1, (int) ceil($wordCount / 200));
        $trimmed     = Str::limit($plainText, self::MAX_INPUT_CHARS, '...');

        $systemPrompt = 'You are an editorial assistant for a modern tech and ideas blogging platform. '
            . 'Return ONLY valid JSON with keys: '
            . '"summary" (string, 2 crisp sentences, max 420 characters, plain text, no markdown, no quotes around the whole text), '
            . '"tone" (string, 1-2 words such as Informative, Practical, Analytical, Conversational), '
            . '"key_topics" (array of 3 to 5 short topic strings).';

        $prompt = "Article Title: {$title}\n\nArticle Content:\n{$trimmed}";

        $data = $this->ai->generateJson(
            prompt:       $prompt,
            systemPrompt: $systemPrompt,
            options:      ['max_tokens' => 400, 'temperature' => 0.3],
            user:         $user,
            feature:      'post_summary',
        );

        $summary = $this->sanitizer->cleanText((string) ($data['summary'] ?? ''));
        $summary = Str::limit($summary, 495, '...');

        if ($summary === '') {
            throw new RuntimeException('AI could not produce a valid summary.');
        }

        $topics = collect($data['key_topics'] ?? [])
            ->filter(fn ($t) => is_string($t) && trim($t) !== '')
            ->map(fn (string $t) => Str::limit($this->sanitizer->cleanText($t), 40, ''))
            ->take(5)
            ->values()
            ->all();

        $tone = Str::limit($this->sanitizer->cleanText((string) ($data['tone'] ?? 'Informative')), 30, '');

        return [
            'summary'  => $summary,
            'metadata' => [
                'tone'                 => $tone ?: 'Informative',
                'key_topics'           => $topics,
                'reading_time_minutes' => $readingMins,
                'word_count'           => $wordCount,
                'model'                => config('ai.drivers.' . config('ai.driver', 'gemini') . '.model'),
                'content_hash'         => sha1($title . '|' . $plainText),
                'generated_at'         => now()->toIso8601String(),
            ],
        ];
    }
}
