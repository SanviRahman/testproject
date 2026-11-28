<?php

return [

    // Default AI Provider
    'default'   => env('AI_PROVIDER', 'gemini'),

    // Available AI Providers
    'providers' => [
        'gemini' => \App\Services\AI\GeminiService::class,
        'openai' => \App\Services\AI\OpenAIService::class,
    ],

];
