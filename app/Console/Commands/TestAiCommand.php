<?php

namespace App\Console\Commands;

use App\Services\Ai\AiService;
use Illuminate\Console\Command;

class TestAiCommand extends Command
{
    protected $signature   = 'ai:test';
    protected $description = 'Verify the configured AI driver, API key, and token logging';

    public function handle(AiService $ai): int
    {
        $this->info('Testing AI driver: ' . config('ai.driver') . ' ...');

        try {
            $res = $ai->generate(
                prompt:       'Reply in one short sentence confirming you are connected to Synthia.',
                systemPrompt: 'You are a concise assistant.',
                options:      ['max_tokens' => 60, 'temperature' => 0.2],
                feature:      'cli_test',
            );

            $this->line("  Provider : {$res->provider}");
            $this->line("  Model    : {$res->model}");
            $this->line("  Tokens   : {$res->totalTokens} (in: {$res->promptTokens}, out: {$res->completionTokens})");
            $this->info("  Reply    : {$res->text}");

            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error('AI test failed: ' . $e->getMessage());

            return self::FAILURE;
        }
    }
}
