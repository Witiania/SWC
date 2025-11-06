<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\TaskFilterRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Project;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TaskController extends Controller
{
    public function __construct(private readonly TaskService $taskService)
    {
    }

    public function index(TaskFilterRequest $request, Project $project): AnonymousResourceCollection
    {
        $tasks = $this->taskService->list(
            project: $project,
            filters: $request->validated(),
            perPage: $request->integer('per_page', 15)
        );

        return TaskResource::collection($tasks);
    }

    public function store(StoreTaskRequest $request, Project $project): JsonResponse
    {
        $task = $this->taskService->create(
            project: $project,
            data: $request->validated(),
            attachment: $request->file('attachment')
        );

        return response()->json([
            'message' => 'Task created successfully.',
            'data' => TaskResource::make($task),
        ], 201);
    }

    public function show(Task $task): JsonResponse
    {
        return response()->json([
            'data' => TaskResource::make($task->loadMissing('assignee')),
        ]);
    }

    public function update(UpdateTaskRequest $request, Task $task): JsonResponse
    {
        $task = $this->taskService->update(
            task: $task,
            data: $request->validated(),
            attachment: $request->file('attachment')
        );

        return response()->json([
            'message' => 'Task updated successfully.',
            'data' => TaskResource::make($task),
        ]);
    }

    public function destroy(Task $task): JsonResponse
    {
        $this->taskService->delete($task);

        return response()->json([
            'message' => 'Task deleted successfully.',
        ]);
    }
}


