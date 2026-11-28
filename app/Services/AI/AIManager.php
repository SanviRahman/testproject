<?php

namespace App\Services\AI;

use App\Contracts\AI\AIProvider;
use InvalidArgumentException;

class AIManager
{
    // Select AI Provider
    public function driver(?string $provider = null): AIProvider
    {
        $provider = $provider ?? config('ai.default');

        $providers = config('ai.providers', []);

        $class = $providers[$provider] ?? null;

        if (!is_string($class) ||
            !is_subclass_of($class, AIProvider::class)) {

            throw new InvalidArgumentException(
                "Unsupported AI provider: {$provider}"
            );
        }

        return app($class);
    }

    // Generate AI Response
    public function generate(
        string $prompt,
        ?string $systemInstruction = null,
        ?array $responseSchema = null,
        ?string $provider = null
    ): array {

        return $this->driver($provider)->generate(
            $prompt,
            $systemInstruction,
            $responseSchema
        );
    }
}
