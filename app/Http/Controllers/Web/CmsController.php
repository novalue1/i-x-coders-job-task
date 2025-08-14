<?php
declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Web\BaseWebController;
use App\Services\User\UserService;
use App\Services\Task\TaskService;
use Illuminate\View\View;

class CmsController extends BaseWebController
{
    public function __construct(
        private readonly UserService $userService,
        private readonly TaskService $taskService
    ) {}

    public function dashboard(): View
    {
        $userStats = $this->userService->getUsersStatistics();
        $taskStats = $this->taskService->getTasksStatistics();
        
        $recentUsers = $this->userService->getRecentUsers(5);
        $recentTasks = $this->taskService->getRecentTasks(5);

        return view('cms.dashboard', compact('userStats', 'taskStats', 'recentUsers', 'recentTasks'));
    }
}