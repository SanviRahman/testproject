<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AI\DemoApiService;
use Illuminate\Http\Request;

class DemoApiController extends Controller
{
    public function createPost(
        Request $request,
        DemoApiService $demoApiService
    ) {
        $validated = $request->validate([
            'prompt' => ['required', 'string', 'max:2000'],
        ]);

        $result = $demoApiService->createDemoPost(
            $validated['prompt']
        );

        return response()->json([
            'success' => true,
            'message' => 'Demo API request completed successfully.',
            'data' => $result,
        ], 201);
    }
}
