<?php

namespace App\Services\AI;

use App\Contracts\AI\AIProvider;

class OpenAIService implements AIProvider
{
    public function generate(
        string $prompt,
        ?string $systemInstruction = null,
        ?array $responseSchema = null
    ): array {

        // Simulated response (No real API call)
        return [
            'provider' => 'openai_mock',

            'model' => 'mock-openai-model',

            'message' => [
                'role' => 'assistant',
                'content' => 'Simulated OpenAI response: ' . $prompt,
            ],

            'usage' => [
                'input_tokens' => null,
                'output_tokens' => null,
                'total_tokens' => null,
            ],

            'status' => 'simulated',
        ];
    }
}
