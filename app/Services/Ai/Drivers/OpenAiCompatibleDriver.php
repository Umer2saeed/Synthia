<?php

namespace App\Services\Ai\Drivers;

use App\Services\Ai\AiResponse;
use App\Services\Ai\Contracts\AiDriverInterface;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class OpenAiCompatibleDriver implements AiDriverInterface
{
    public function __construct(
        private readonly string $providerName,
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
            throw new RuntimeException(ucfirst($this->providerName) . ' API key is not configured.');
        }

        $model    = $options['model'] ?? $this->model;
        $messages = [];

        if ($systemPrompt) {
            $messages[] = ['role' => 'system', 'content' => $systemPrompt];
        }
        $messages[] = ['role' => 'user', 'content' => $prompt];

        $payload = [
            'model'       => $model,
            'messages'    => $messages,
            'temperature' => $options['temperature'] ?? 0.5,
            'max_tokens'  => $options['max_tokens'] ?? $this->maxTokens,
        ];

        if (! empty($options['json'])) {
            $payload['response_format'] = ['type' => 'json_object'];
        }

        $response = Http::timeout($this->timeout)
            ->retry(2, 400, throw: false)
            ->withToken($this->apiKey)
            ->acceptJson()
            ->post(rtrim($this->baseUrl, '/') . '/chat/completions', $payload);

        if ($response->failed()) {
            $message = data_get($response->json(), 'error.message', 'AI request failed.');
            throw new RuntimeException(ucfirst($this->providerName) . " API error ({$response->status()}): {$message}");
        }

        $data = $response->json();
        $text = trim((string) data_get($data, 'choices.0.message.content', ''));

        if ($text === '') {
            throw new RuntimeException(ucfirst($this->providerName) . ' returned an empty response.');
        }

        return new AiResponse(
            text:             $text,
            provider:         $this->providerName,
            model:            $model,
            promptTokens:     (int) data_get($data, 'usage.prompt_tokens', 0),
            completionTokens: (int) data_get($data, 'usage.completion_tokens', 0),
            totalTokens:      (int) data_get($data, 'usage.total_tokens', 0),
        );
    }
}
