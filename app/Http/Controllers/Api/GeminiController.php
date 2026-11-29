<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AI\AIManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GeminiController extends Controller
{
    public function generate(
        Request $request,
        AIManager $aiManager
    ) {
        $validated = $request->validate([
            'prompt' => ['required', 'string', 'max:4000'],
        ]);

// Load prompt configuration
        $promptConfig = config('ai_prompts.task_priority');

// Build dynamic user prompt
        $userPrompt = sprintf(
            $promptConfig['user_template'],
            $validated['prompt']
        );

        // Generate AI response using Prompt Catalog
        $result = $aiManager->generate(
            $userPrompt,
            $promptConfig['system_instruction'],
            $promptConfig['response_schema']
        );

        // Check AI status
        if ($result->status !== 'completed') {
            return response()->json([
                'success' => false,
                'message' => 'AI generation was not completed.',
            ], 502);
        }

        // Decode JSON
        $decoded = json_decode(
            $result->content,
            true
        );

        // Check JSON structure
        if (
            json_last_error() !== JSON_ERROR_NONE ||
            ! is_array($decoded) ||
            array_is_list($decoded)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid JSON received from AI.',
            ], 502);
        }

        // Validate AI output
        $validator = Validator::make($decoded, [
            'priority' => [
                'required',
                'string',
                'in:low,medium,high',
            ],
            'reason'   => [
                'required',
                'string',
                'max:500',
            ],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'AI response validation failed.',
            ], 502);
        }

        return response()->json([
            'success' => true,

            'data'    => $validator->validated(),

            'meta'    => [
                'provider' => $result->provider,
                'model'    => $result->model,
                'usage'    => [
                    'input_tokens'  => $result->inputTokens,
                    'output_tokens' => $result->outputTokens,
                    'total_tokens'  => $result->totalTokens,
                ],
            ],
        ], 200);
    }
}
