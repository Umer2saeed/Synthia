<?php

namespace App\Services\Ai;

use App\Models\User;
use App\Services\Ai\Contracts\AiDriverInterface;
use App\Services\Ai\Drivers\GeminiDriver;
use App\Services\Ai\Drivers\OpenAiCompatibleDriver;
use App\Services\SettingsService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class AiService
{
    private ?AiDriverInterface $driver = null;

    public function __construct(
        private readonly AiUsageLimiter $limiter,
        private readonly SettingsService $settings,
    ) {}

    public function isEnabled(): bool
    {
        return config('ai.enabled', true) && $this->settings->bool('ai_enabled', true);
    }

    public function generate(
        string $prompt,
        ?string $systemPrompt = null,
        array $options = [],
        ?User $user = null,
        string $feature = 'general',
    ): AiResponse {
        if (! $this->isEnabled()) {
            throw new RuntimeException('AI features are currently disabled.');
        }

        $this->limiter->ensureWithinLimit($user);

        $response = $this->driver()->generateText($prompt, $systemPrompt, $options);

        $this->limiter->recordHit($user);
        $this->logUsage($response, $user, $feature);

        return $response;
    }

    /**
     * Request structured JSON output and decode it safely into an associative array.
     */
    public function generateJson(
        string $prompt,
        ?string $systemPrompt = null,
        array $options = [],
        ?User $user = null,
        string $feature = 'general',
    ): array {
        $options['json'] = true;
        $response        = $this->generate($prompt, $systemPrompt, $options, $user, $feature);

        // Strip markdown code fences if the model wrapped the JSON output.
        $raw     = preg_replace('/^```(?:json)?\s*|\s*```$/m', '', trim($response->text));
        $decoded = json_decode($raw, true);

        if (! is_array($decoded)) {
            throw new RuntimeException('AI returned invalid JSON.');
        }

        return $decoded;
    }

    private function driver(): AiDriverInterface
    {
        if ($this->driver !== null) {
            return $this->driver;
        }

        $name    = (string) config('ai.driver', 'gemini');
        $cfg     = config("ai.drivers.{$name}", []);
        $timeout = (int) config('ai.timeout', 30);

        return $this->driver = match ($name) {
            'gemini' => new GeminiDriver(
                apiKey:    (string) ($cfg['api_key'] ?? ''),
                model:     (string) ($cfg['model'] ?? 'gemini-3.5-flash-lite'),
                baseUrl:   (string) ($cfg['base_url'] ?? 'https://generativelanguage.googleapis.com/v1beta'),
                timeout:   $timeout,
                maxTokens: (int) ($cfg['max_tokens'] ?? 1024),
            ),
            'openai', 'groq' => new OpenAiCompatibleDriver(
                providerName: $name,
                apiKey:       (string) ($cfg['api_key'] ?? ''),
                model:        (string) ($cfg['model'] ?? 'gpt-4o-mini'),
                baseUrl:      (string) ($cfg['base_url'] ?? 'https://api.openai.com/v1'),
                timeout:      $timeout,
                maxTokens:    (int) ($cfg['max_tokens'] ?? 1024),
            ),
            default => throw new RuntimeException("Unsupported AI driver: {$name}"),
        };
    }

    private function logUsage(AiResponse $response, ?User $user, string $feature): void
    {
        try {
            DB::table('ai_usage_logs')->insert([
                'user_id'           => $user?->id,
                'feature'           => $feature,
                'provider'          => $response->provider,
                'model'             => $response->model,
                'prompt_tokens'     => $response->promptTokens,
                'completion_tokens' => $response->completionTokens,
                'total_tokens'      => $response->totalTokens,
                'created_at'        => now(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('AiService: failed to log AI usage', ['error' => $e->getMessage()]);
        }
    }
}
