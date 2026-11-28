<?php

namespace App\Contracts\AI;

interface AIProvider
{
    public function generate(
        string $prompt,
        ?string $systemInstruction = null,
        ?array $responseSchema = null
    ): array;
}
