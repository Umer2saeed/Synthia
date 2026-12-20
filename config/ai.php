<?php

return [
    'enabled' => (bool) env('AI_ENABLED', true),
    'driver'  => env('AI_DRIVER', 'gemini'),
    'timeout' => (int) env('AI_TIMEOUT', 30),

    'drivers' => [
        'gemini' => [
            'api_key'    => env('GEMINI_API_KEY'),
            'model'      => env('GEMINI_MODEL', 'gemini-3.5-flash-lite'),
            'base_url'   => 'https://generativelanguage.googleapis.com/v1beta',
            'max_tokens' => 1024,
        ],
        'openai' => [
            'api_key'    => env('OPENAI_API_KEY'),
            'model'      => env('OPENAI_MODEL', 'gpt-4o-mini'),
            'base_url'   => 'https://api.openai.com/v1',
            'max_tokens' => 1024,
        ],
        'groq' => [
            'api_key'    => env('GROQ_API_KEY'),
            'model'      => env('GROQ_MODEL', 'llama-3.3-70b-versatile'),
            'base_url'   => 'https://api.groq.com/openai/v1',
            'max_tokens' => 1024,
        ],
    ],

    // Daily request caps per role (-1 = unlimited). Protects against abuse and runaway API bills.
    'daily_limits' => [
        'admin'  => -1,
        'editor' => 100,
        'author' => 40,
        'reader' => 10,
    ],
];
