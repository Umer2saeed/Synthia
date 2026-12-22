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

    public const ALLOWED_TONES = [
        'professional' => 'Clear, polished, authoritative, and publication-ready.',
        'casual'       => 'Warm, approachable, conversational, and easy to read.',
        'technical'    => 'Precise, structured, developer-friendly, and concrete.',
        'concise'      => 'Tighter, shorter, and punchier—cut filler without losing meaning.',
        'expand'       => 'More detailed and thorough—add helpful explanation and examples while staying on topic.',
    ];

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

    /**
     * Generate a structured HTML outline (H2/H3 + bullet points) from a post title.
     */
    public function generateOutline(string $title, ?string $notes = null, ?User $user = null): string
    {
        $cleanTitle = $this->sanitizer->cleanText($title);
        $cleanNotes = $notes ? Str::limit($this->sanitizer->cleanText($notes), 600, '') : '';

        if (mb_strlen($cleanTitle) < 5) {
            throw new RuntimeException('Please enter a post title (at least 5 characters) first.');
        }

        $systemPrompt = 'You are an editorial strategist for a modern blogging platform. '
            . 'Generate a clear, well-structured article outline as clean HTML ONLY. '
            . 'Rules: Use ONLY <h2>, <h3>, <p>, <ul>, <li>, and <strong> tags. '
            . 'NEVER use <h1>, markdown syntax, code fences, or inline styles. '
            . 'Include 4 to 6 logical <h2> sections with 2 to 4 concise bullet points under each.';

        $prompt = "Post Title: {$cleanTitle}";
        if ($cleanNotes !== '') {
            $prompt .= "\nAuthor Notes / Angle: {$cleanNotes}";
        }

        $response = $this->ai->generate(
            prompt:       $prompt,
            systemPrompt: $systemPrompt,
            options:      ['max_tokens' => 900, 'temperature' => 0.5],
            user:         $user,
            feature:      'post_outline',
        );

        $html = $this->sanitizeEditorHtml($response->text);

        if ($html === '') {
            throw new RuntimeException('AI could not generate a valid outline.');
        }

        return $html;
    }

    /**
     * Rewrite selected text or a full draft in a target editorial tone.
     */
    public function rewrite(string $text, string $tone, ?User $user = null): string
    {
        if (! array_key_exists($tone, self::ALLOWED_TONES)) {
            throw new RuntimeException('Invalid tone selected.');
        }

        $plain = $this->sanitizer->cleanText($text);

        if (mb_strlen($plain) < 20) {
            throw new RuntimeException('Select or write at least 20 characters before using AI rewrite.');
        }

        $trimmed         = Str::limit($plain, self::MAX_INPUT_CHARS, '...');
        $toneInstruction = self::ALLOWED_TONES[$tone];

        $systemPrompt = 'You are a skilled blog editor. Rewrite the provided text in the requested tone. '
            . 'Preserve all factual meaning and technical accuracy. '
            . 'Return ONLY clean HTML using <p>, <h2>, <h3>, <ul>, <ol>, <li>, <strong>, <em>, <blockquote>, <code>. '
            . 'NEVER use <h1>, markdown fences, or preamble like "Here is the rewritten text:".';

        $prompt = "Target Tone ({$tone}): {$toneInstruction}\n\nText to rewrite:\n{$trimmed}";

        $response = $this->ai->generate(
            prompt:       $prompt,
            systemPrompt: $systemPrompt,
            options:      ['max_tokens' => 1200, 'temperature' => 0.4],
            user:         $user,
            feature:      'post_rewrite_' . $tone,
        );

        $html = $this->sanitizeEditorHtml($response->text);

        if ($html === '') {
            throw new RuntimeException('AI could not rewrite the provided text.');
        }

        return $html;
    }

    /**
     * Suggest 5 SEO-friendly headline variations from the draft.
     *
     * @return list<string>
     */
    public function suggestTitles(string $currentTitle, string $htmlContent, ?User $user = null): array
    {
        $cleanTitle = $this->sanitizer->cleanText($currentTitle);
        $plainText  = $this->sanitizer->cleanText($htmlContent);

        if (mb_strlen($cleanTitle) < 5 && mb_strlen($plainText) < 50) {
            throw new RuntimeException('Enter a working title or some draft content first.');
        }

        $trimmed = Str::limit($plainText, 6000, '...');

        $systemPrompt = 'You are an SEO editor. Return ONLY valid JSON with a single key "titles": '
            . 'an array of 5 distinct, compelling, SEO-friendly blog post titles (each 45-70 characters, plain text, no numbering, no clickbait).';

        $prompt = "Current Title: {$cleanTitle}\n\nDraft Content:\n{$trimmed}";

        $data = $this->ai->generateJson(
            prompt:       $prompt,
            systemPrompt: $systemPrompt,
            options:      ['max_tokens' => 350, 'temperature' => 0.6],
            user:         $user,
            feature:      'post_suggest_titles',
        );

        $titles = collect($data['titles'] ?? [])
            ->filter(fn ($t) => is_string($t) && trim($t) !== '')
            ->map(fn (string $t) => Str::limit($this->sanitizer->cleanText($t), 120, ''))
            ->unique()
            ->take(5)
            ->values()
            ->all();

        if (empty($titles)) {
            throw new RuntimeException('AI could not generate title suggestions.');
        }

        return $titles;
    }

    /**
     * Match best existing DB tags first, plus optional new tag ideas.
     *
     * @param  array<int, array{id: int, name: string}>  $availableTags
     * @return array{matched_ids: list<int>, new_suggestions: list<string>}
     */
    public function suggestTags(string $title, string $htmlContent, array $availableTags, ?User $user = null): array
    {
        $cleanTitle = $this->sanitizer->cleanText($title);
        $plainText  = $this->sanitizer->cleanText($htmlContent);

        if (mb_strlen($cleanTitle) < 5 && mb_strlen($plainText) < 80) {
            throw new RuntimeException('Add a title or draft content before suggesting tags.');
        }

        $trimmed = Str::limit($plainText, 6000, '...');
        $tagList = collect($availableTags)
            ->map(fn (array $t) => "{$t['id']}: {$t['name']}")
            ->implode(', ');

        $systemPrompt = 'You are a taxonomy editor for a blog. '
            . 'Return ONLY valid JSON with keys: '
            . '"matched_ids" (array of 1 to 5 integer IDs chosen STRICTLY from the provided existing tags list), '
            . '"new_suggestions" (array of 0 to 3 short new tag names NOT already in the existing list).';

        $prompt = "Existing Tags (id: name): " . ($tagList ?: 'None')
            . "\n\nPost Title: {$cleanTitle}\n\nPost Content:\n{$trimmed}";

        $data = $this->ai->generateJson(
            prompt:       $prompt,
            systemPrompt: $systemPrompt,
            options:      ['max_tokens' => 300, 'temperature' => 0.2],
            user:         $user,
            feature:      'post_suggest_tags',
        );

        $validIds = array_column($availableTags, 'id');

        $matchedIds = collect($data['matched_ids'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->filter(fn (int $id) => in_array($id, $validIds, true))
            ->unique()
            ->take(5)
            ->values()
            ->all();

        $existingLower = array_map(fn ($t) => mb_strtolower($t['name']), $availableTags);

        $newSuggestions = collect($data['new_suggestions'] ?? [])
            ->filter(fn ($t) => is_string($t) && trim($t) !== '')
            ->map(fn (string $t) => Str::limit($this->sanitizer->cleanText($t), 30, ''))
            ->reject(fn (string $t) => in_array(mb_strtolower($t), $existingLower, true))
            ->unique()
            ->take(3)
            ->values()
            ->all();

        return [
            'matched_ids'     => $matchedIds,
            'new_suggestions' => $newSuggestions,
        ];
    }

    /**
     * Strip markdown fences, disallowed tags, and all HTML attributes so TipTap receives clean, XSS-safe HTML.
     */
    private function sanitizeEditorHtml(string $raw): string
    {
        // Strip markdown ```html ... ``` wrappers if the model added them.
        $cleaned = preg_replace('/^```(?:html)?\s*|\s*```$/m', '', trim($raw));

        // Allow only safe TipTap structural & inline formatting tags.
        $allowed = '<h2><h3><h4><p><ul><ol><li><strong><em><blockquote><code><pre><br>';
        $cleaned = strip_tags((string) $cleaned, $allowed);

        // Strip any attributes (onclick, style, class, etc.) from allowed tags.
        $cleaned = (string) preg_replace('/<(\w+)\s+[^>]*>/', '<$1>', $cleaned);

        return trim($cleaned);
    }
}
