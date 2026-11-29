<?php

namespace App\Services\AI;

use App\Contracts\AI\AIProvider;
use App\DTOs\AI\AIResponse;

class OpenAIService implements AIProvider
{
    public function generate(
        string $prompt,
        ?string $systemInstruction = null,
        ?array $responseSchema = null
    ): AIResponse {

        return new AIResponse(
            provider: 'openai_mock',
            model: 'mock-openai-model',
            content: 'Simulated OpenAI response: ' . $prompt,
            inputTokens: null,
            outputTokens: null,
            totalTokens: null,
            status: 'simulated'
        );
    }
}
