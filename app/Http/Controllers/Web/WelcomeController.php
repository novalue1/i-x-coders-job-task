<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Web\BaseWebController;
use App\Services\Task\TaskService;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class WelcomeController extends BaseWebController
{
    public function __construct(private readonly TaskService $taskService) {}

    public function index(): View
    {
        $user = Auth::user();
        $statistics = null;

        if ($user) {
            $statistics = $this->taskService->getTasksStatistics($user->id);
        }

        return view('welcome', compact('user', 'statistics'));
    }
}
