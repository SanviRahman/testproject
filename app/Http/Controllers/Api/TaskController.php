<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $tasks = $request->user()
            ->tasks()
            ->latest()
            ->get();

        return TaskResource::collection($tasks);
    }

    // Create a new task
    public function store(StoreTaskRequest $request)
    {
        $task = $request->user()->tasks()->create($request->validated());
        $task->refresh();

        return (new TaskResource($task))->response()->setStatusCode(201);

    }

    public function update(UpdateTaskRequest $request, int $id)
    {
        $task = Task::findOrFail($id);

        $this->authorize('update', $task);

        $task->update($request->validated());

        return new TaskResource($task->refresh());
    }

    public function destroy(Request $request, int $id)
    {
        $task = Task::findOrFail($id);

        $this->authorize('delete', $task);

        $task->delete();

        return response()->json([
            'success' => true,
            'message' => 'Task deleted successfully.',
        ], 200);
    }

}
