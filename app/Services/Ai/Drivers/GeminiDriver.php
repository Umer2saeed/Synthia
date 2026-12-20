<?php

namespace App\Services\Ai\Drivers;

use App\Services\Ai\AiResponse;
use App\Services\Ai\Contracts\AiDriverInterface;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GeminiDriver implements AiDriverInterface
{
    public function __construct(
        private readonly string $apiKey,
        private readonly string $model,
        private readonly string $baseUrl,
        private readonly int $timeout,
        private readonly int $maxTokens,
    ) {}

    public function generateText(
        string $prompt,
        ?string $systemPrompt = null,
        array $options = [],
    ): AiResponse {
        if ($this->apiKey === '') {
            throw new RuntimeException('Gemini API key is not configured.');
        }

        $model = $options['model'] ?? $this->model;
        $url   = rtrim($this->baseUrl, '/') . "/models/{$model}:generateContent";

        $payload = [
            'contents' => [
                ['role' => 'user', 'parts' => [['text' => $prompt]]],
            ],
            'generationConfig' => array_filter([
                'temperature'      => $options['temperature'] ?? 0.5,
                'maxOutputTokens'  => $options['max_tokens'] ?? $this->maxTokens,
                'responseMimeType' => ! empty($options['json']) ? 'application/json' : null,
            ], fn ($v) => $v !== null),
        ];

        if ($systemPrompt) {
            $payload['system_instruction'] = [
                'parts' => [['text' => $systemPrompt]],
            ];
        }

        // Send key via header instead of URL query string so it never leaks into logs.
        $response = Http::timeout($this->timeout)
            ->retry(2, 400, throw: false)
            ->withHeaders(['x-goog-api-key' => $this->apiKey])
            ->acceptJson()
            ->post($url, $payload);

        if ($response->failed()) {
            $message = data_get($response->json(), 'error.message', 'Gemini request failed.');
            throw new RuntimeException("Gemini API error ({$response->status()}): {$message}");
        }

        $data = $response->json();
        $text = trim((string) data_get($data, 'candidates.0.content.parts.0.text', ''));

        if ($text === '') {
            throw new RuntimeException('Gemini returned an empty response.');
        }

        return new AiResponse(
            text:             $text,
            provider:         'gemini',
            model:            $model,
            promptTokens:     (int) data_get($data, 'usageMetadata.promptTokenCount', 0),
            completionTokens: (int) data_get($data, 'usageMetadata.candidatesTokenCount', 0),
            totalTokens:      (int) data_get($data, 'usageMetadata.totalTokenCount', 0),
        );
    }
}
