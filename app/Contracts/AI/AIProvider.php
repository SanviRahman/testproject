<?php

namespace App\Contracts\AI;

use App\DTOs\AI\AIResponse;

interface AIProvider
{
    public function generate(
        string $prompt,
        ?string $systemInstruction = null,
        ?array $responseSchema = null
    ): AIResponse;
}
