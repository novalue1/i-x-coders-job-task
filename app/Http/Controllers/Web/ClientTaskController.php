<?php
declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Web\BaseWebController;
use App\Http\Requests\Web\CreateTaskRequest;
use App\Http\Requests\Web\UpdateTaskRequest;
use App\Http\Requests\Web\UpdateTaskStatusRequest;
use App\Http\Requests\Web\TaskFilterRequest;
use App\Models\Task;
use App\Services\Task\TaskService;
use App\Dtos\Task\TaskFilterDto;
use App\Enums\TaskStatusEnum;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class ClientTaskController extends BaseWebController
{
    public function __construct(private readonly TaskService $taskService) {}

    public function index(TaskFilterRequest $request): View
    {
        $user = Auth::user();
        $filters = TaskFilterDto::fromArray($request->validated());
        $tasks = $this->taskService->getUserTasks($user->id, $filters);
        $statusOptions = TaskStatusEnum::options();
        $statistics = $this->taskService->getTasksStatistics($user->id);
        
        return view('client.tasks.index', compact('tasks', 'statusOptions', 'statistics', 'filters'));
    }

    public function create(): View
    {
        $statusOptions = TaskStatusEnum::options();
        return view('client.tasks.create', compact('statusOptions'));
    }

    public function store(CreateTaskRequest $request): RedirectResponse
    {
        $this->taskService->createTask($request->getValidatedData());
        return redirect()->route('client.tasks.index')->with('success', 'Task created successfully!');
    }

    public function show(Task $task): View
    {
        $this->authorize('view', $task);
        return view('client.tasks.show', compact('task'));
    }

    public function edit(Task $task): View
    {
        $this->authorize('update', $task);
        $statusOptions = TaskStatusEnum::options();
        return view('client.tasks.edit', compact('task', 'statusOptions'));
    }

    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $this->authorize('update', $task);
        $this->taskService->updateTask($task->id, $request->getValidatedData());
        return redirect()->route('client.tasks.index')->with('success', 'Task updated successfully!');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $this->authorize('delete', $task);
        $this->taskService->deleteTask($task->id);
        return redirect()->route('client.tasks.index')->with('success', 'Task deleted successfully!');
    }

    public function updateStatus(UpdateTaskStatusRequest $request, Task $task): RedirectResponse
    {
        $this->authorize('update', $task);
        $this->taskService->updateTaskStatus($task->id, $request->validated('status'));
        return redirect()->back()->with('success', 'Task status updated successfully!');
    }

    public function statistics(): View
    {
        $user = Auth::user();
        $statistics = $this->taskService->getTasksStatistics($user->id);
        $statusStats = $this->taskService->getTasksCountByStatus($user->id);
        
        return view('client.tasks.statistics', compact('statistics', 'statusStats'));
    }
}