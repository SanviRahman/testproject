
<?php

    use App\Http\Controllers\Api\HealthController;
    use App\Http\Controllers\Api\TaskController;
    use App\Http\Requests\StoreTaskRequest;
    use App\Http\Controllers\Api\MockAIController;
    use App\Http\Controllers\Api\DemoApiController;
    use App\Http\Controllers\Api\GeminiController;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Route;

    // Protected User API
    Route::get('/user', function (Request $request) {
    return $request->user();
    })->middleware('auth:sanctum');

    // Public Health API
    Route::get('/health', [HealthController::class, 'index']);

    // Protected Task APIs
    Route::middleware('auth:sanctum')->group(function () {

    // Validate Task Data
    Route::post('/tasks/validate', function (StoreTaskRequest $request) {
        return response()->json(['success' => true, 'data' => $request->validated()], 200);
    });

    // Task API Resource Routes
    Route::apiResource('tasks', TaskController::class)->only(['index', 'store', 'update', 'destroy']);

    // Mock AI API Route
    Route::post('/ai/mock', [MockAIController::class, 'generate'])->middleware('auth:sanctum');
    Route::middleware('auth:sanctum')->post('/demo/posts',[DemoApiController::class, 'createPost']);

    // Gemini AI API Route
    Route::middleware('auth:sanctum')->post('/ai/gemini',[GeminiController::class, 'generate']);
});
