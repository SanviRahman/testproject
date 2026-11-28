
<?php

    use App\Http\Controllers\Api\HealthController;
    use App\Http\Controllers\Api\TaskController;
    use App\Http\Requests\StoreTaskRequest;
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
});
