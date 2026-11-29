<?php
namespace App\Services\AI;

use App\Contracts\AI\AIProvider;
use App\DTOs\AI\AIResponse;
use Illuminate\Support\Facades\Http;

class GeminiService implements AIProvider
{
    public function generate(
        string $prompt,
        ?string $systemInstruction = null,
        ?array $responseSchema = null
    ): AIResponse {

        $payload = [
            'model' => config('services.gemini.model'),
            'input' => $prompt,
        ];

        if ($systemInstruction !== null) {
            $payload['system_instruction'] = $systemInstruction;
        }

        if ($responseSchema !== null) {
            $payload['response_format'] = [
                'type'      => 'text',
                'mime_type' => 'application/json',
                'schema'    => $responseSchema,
            ];
        }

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

        $apiStatus = $data['status'] ?? 'failed';

        $status = in_array(
            $apiStatus,
            ['completed', 'failed'],
            true
        ) ? $apiStatus : 'failed';

        return new AIResponse(
            provider: 'gemini',
            model: $data['model'] ?? config('services.gemini.model'),
            content: $generatedText,
            inputTokens: isset($data['usage']['total_input_tokens'])
                ? (int) $data['usage']['total_input_tokens']
                : null,
            outputTokens: isset($data['usage']['total_output_tokens'])
                ? (int) $data['usage']['total_output_tokens']
                : null,
            totalTokens: isset($data['usage']['total_tokens'])
                ? (int) $data['usage']['total_tokens']
                : null,
            status: $status
        );
    }

    public function requestToolCall(
        string $prompt,
        array $tools,
        ?string $systemInstruction = null
    ): array {

        $payload = [
            'model' => config('services.gemini.model'),
            'input' => $prompt,
            'tools' => $tools,
        ];

        if ($systemInstruction !== null) {
            $payload['system_instruction'] = $systemInstruction;
        }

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

        return $response->json();
    }

}
