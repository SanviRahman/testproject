<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AI\MockAIService;
use Illuminate\Http\Request;

class MockAIController extends Controller
{
    public function generate(
        Request $request,
        MockAIService $mockAIService
    ) {
        $validated = $request->validate([
            'prompt' => ['required', 'string', 'max:2000'],
        ]);

        $response = $mockAIService->generate(
            $validated['prompt']
        );

        return response()->json([
            'success' => true,
            'data' => $response,
        ], 200);
    }
}
