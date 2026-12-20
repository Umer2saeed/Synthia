<?php

namespace App\Services\Ai;

readonly class AiResponse
{
    public function __construct(
        public string $text,
        public string $provider,
        public string $model,
        public int $promptTokens = 0,
        public int $completionTokens = 0,
        public int $totalTokens = 0,
    ) {}
}
