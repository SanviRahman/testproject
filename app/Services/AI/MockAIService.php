<?php

namespace App\Services\AI;

class MockAIService
{
    public function generate(string $prompt): array
    {
        return [
            'provider' => 'mock',
            'model' => 'mock-model-v1',

            'message' => [
                'role' => 'assistant',
                'content' => 'This is a simulated AI response. Your prompt was: ' . $prompt,
            ],

            'usage' => [
                'input_tokens' => null,
                'output_tokens' => null,
            ],

            'status' => 'simulated',
        ];
    }
}
