<?php

namespace App\Services\Ai\Contracts;

use App\Services\Ai\AiResponse;

interface AiDriverInterface
{
    public function generateText(
        string $prompt,
        ?string $systemPrompt = null,
        array $options = [],
    ): AiResponse;
}
