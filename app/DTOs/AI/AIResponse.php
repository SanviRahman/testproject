<?php

namespace App\DTOs\AI;

use InvalidArgumentException;

final readonly class AIResponse
{
    public function __construct(
        public string $provider,
        public string $model,
        public string $content,
        public ?int $inputTokens,
        public ?int $outputTokens,
        public ?int $totalTokens,
        public string $status,
    ) {
        if (!in_array($status, [
            'completed',
            'simulated',
            'failed',
        ], true)) {
            throw new InvalidArgumentException(
                'Invalid AI response status.'
            );
        }
    }

    public function toArray(): array
    {
        return [
            'provider' => $this->provider,

            'model' => $this->model,

            'message' => [
                'role' => 'assistant',
                'content' => $this->content,
            ],

            'usage' => [
                'input_tokens' => $this->inputTokens,
                'output_tokens' => $this->outputTokens,
                'total_tokens' => $this->totalTokens,
            ],

            'status' => $this->status,
        ];
    }
}
