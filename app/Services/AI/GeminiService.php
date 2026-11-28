<?php

namespace App\Services\AI;

use App\Contracts\AI\AIProvider;
use Illuminate\Support\Facades\Http;

class GeminiService implements AIProvider
{
    public function generate(
        string $prompt,
        ?string $systemInstruction = null,
        ?array $responseSchema = null
    ): array {

        // Prepare API payload
        $payload = [
            'model' => config('services.gemini.model'),
            'input' => $prompt,
        ];

        // Add system instruction
        if ($systemInstruction !== null) {
            $payload['system_instruction'] = $systemInstruction;
        }

        // Add JSON Schema
        if ($responseSchema !== null) {
            $payload['response_format'] = [
                'type' => 'text',
                'mime_type' => 'application/json',
                'schema' => $responseSchema,
            ];
        }

        // API Request
        $baseUrl = rtrim(
            config('services.gemini.base_url'),
            '/'
        );

        $response = Http::acceptJson()
            ->withHeaders([
                'x-goog-api-key' => config('services.gemini.api_key'),
            ])
            ->timeout(60)
            ->post($baseUrl . '/interactions', $payload);

        $response->throw();

        $data = $response->json();

        // Extract AI response
        $generatedText = '';

        foreach ($data['steps'] ?? [] as $step) {

            if (($step['type'] ?? null) !== 'model_output') {
                continue;
            }

            foreach ($step['content'] ?? [] as $content) {

                if (($content['type'] ?? null) === 'text') {
                    $generatedText .= $content['text'] ?? '';
                }
            }
        }

        // Normalize response
        return [
            'provider' => 'gemini',

            'model' => $data['model'] ?? config('services.gemini.model'),

            'message' => [
                'role' => 'assistant',
                'content' => $generatedText,
            ],

            'usage' => [
                'input_tokens' => $data['usage']['total_input_tokens'] ?? null,
                'output_tokens' => $data['usage']['total_output_tokens'] ?? null,
                'total_tokens' => $data['usage']['total_tokens'] ?? null,
            ],

            'status' => $data['status'] ?? 'unknown',
        ];
    }
}
