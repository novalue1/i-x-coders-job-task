<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Task;

use App\Http\Controllers\Api\V1\BaseApiV1Controller;
use App\Http\Requests\Api\V1\Task\CreateTaskRequest;
use App\Http\Requests\Api\V1\Task\UpdateTaskRequest;
use App\Http\Requests\Api\V1\Task\UpdateTaskStatusRequest;
use App\Http\Requests\Api\V1\Task\BulkUpdateTaskStatusRequest;
use App\Http\Resources\Api\V1\Task\TaskResource;
use App\Http\Resources\Api\V1\Task\CmsTaskResource;
use App\Services\Task\TaskService;
use App\Dtos\Task\TaskFilterDto;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;

class TaskController extends BaseApiV1Controller
{
    public function __construct(
        private readonly TaskService $taskService
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = TaskFilterDto::fromArray($request->all());
        
        if (Auth::user()->isAdmin()) {
            $tasks = $this->taskService->getAllTasks($filters);
        } else {
            $tasks = $this->taskService->getCurrentUserTasks($filters);
        }

        return CmsTaskResource::collection($tasks);
    }

    public function show(Task $task): TaskResource
    {
        $this->authorize('view', $task);
        
        return new TaskResource($task);
    }

    public function store(CreateTaskRequest $request): TaskResource
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();
        
        $task = $this->taskService->createTask($data);
        
        return new TaskResource($task);
    }

    public function update(UpdateTaskRequest $request, Task $task): TaskResource
    {
        $this->authorize('update', $task);
        
        $updatedTask = $this->taskService->updateTask($task->id, $request->validated());
        
        return new TaskResource($updatedTask);
    }

    public function destroy(Task $task): JsonResponse
    {
        $this->authorize('delete', $task);
        
        $this->taskService->deleteTask($task->id);
        
        return response()->json(['message' => 'Task deleted successfully'], 204);
    }

    public function updateStatus(UpdateTaskStatusRequest $request, Task $task): TaskResource
    {
        $this->authorize('update', $task);
        
        $updatedTask = $this->taskService->updateTaskStatus($task->id, $request->validated('status'));
        
        return new TaskResource($updatedTask);
    }

    public function bulkUpdateStatus(BulkUpdateTaskStatusRequest $request): JsonResponse
    {
        $taskIds = $request->validated('task_ids');
        $status = $request->validated('status');
        
        // Filter tasks that user can update
        $userTasks = Task::whereIn('id', $taskIds)
            ->where(function ($query) {
                $query->where('user_id', Auth::id())
                      ->orWhereHas('user', function ($q) {
                          $q->where('role', 'admin');
                      });
            })
            ->pluck('id')
            ->toArray();
        
        if (empty($userTasks)) {
            return response()->json(['message' => 'No tasks found that you can update'], 404);
        }
        
        $updatedCount = $this->taskService->bulkUpdateTaskStatus($userTasks, $status);
        
        return response()->json([
            'message' => "Successfully updated {$updatedCount} tasks",
            'updated_count' => $updatedCount
        ]);
    }

    public function search(Request $request): AnonymousResourceCollection
    {
        $query = $request->get('q', '');
        $filters = TaskFilterDto::fromArray($request->all());
        
        if (Auth::user()->isAdmin()) {
            $tasks = $this->taskService->searchTasks($query, $filters);
        } else {
            $tasks = $this->taskService->searchUserTasks(Auth::id(), $query, $filters);
        }
        
        return CmsTaskResource::collection($tasks);
    }

    public function statistics(): JsonResponse
    {
        $statistics = $this->taskService->getTaskStatistics();
        
        return response()->json($statistics);
    }

    public function myTasks(Request $request): AnonymousResourceCollection
    {
        $filters = TaskFilterDto::fromArray($request->all());
        $tasks = $this->taskService->getCurrentUserTasks($filters);
        
        return CmsTaskResource::collection($tasks);
    }
}