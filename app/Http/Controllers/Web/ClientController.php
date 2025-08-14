<?php
declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Web\BaseWebController;
use App\Services\User\UserService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class ClientController extends BaseWebController
{
    public function __construct(private readonly UserService $userService) {}

    public function dashboard(): View
    {
        $user = Auth::user();
        $totalTasks = $user->tasks()->count();
        $completedTasks = $user->completedTasks()->count();
        $pendingTasks = $user->pendingTasks()->count();
        $inProgressTasks = $user->inProgressTasks()->count();
        
        $statistics = [
            'total_tasks' => $totalTasks,
            'pending_tasks' => $pendingTasks,
            'in_progress_tasks' => $inProgressTasks,
            'completed_tasks' => $completedTasks,
            'completion_rate' => $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100, 1) : 0,
        ];
        
        $recentTasks = $user->tasks()->latest()->limit(5)->get();
        
        return view('client.dashboard', compact('statistics', 'recentTasks'));
    }

    public function profile(): View
    {
        $user = Auth::user();
        $user->load(['tasks' => function ($query) {
            $query->latest()->limit(10);
        }]);
        
        $totalTasks = $user->tasks()->count();
        $completedTasks = $user->completedTasks()->count();
        $statistics = [
            'total_tasks' => $totalTasks,
            'pending_tasks' => $user->pendingTasks()->count(),
            'in_progress_tasks' => $user->inProgressTasks()->count(),
            'completed_tasks' => $completedTasks,
            'completion_rate' => $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100, 1) : 0,
        ];
        
        return view('client.profile.show', compact('user', 'statistics'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
        ]);
        
        $this->userService->updateUser($user->id, $request->validated());
        return redirect()->route('client.profile.show')->with('success', 'Profile updated successfully!');
    }

    public function profileStatistics(): View
    {
        $user = Auth::user();
        $totalTasks = $user->tasks()->count();
        $completedTasks = $user->completedTasks()->count();
        $statistics = [
            'total_tasks' => $totalTasks,
            'pending_tasks' => $user->pendingTasks()->count(),
            'in_progress_tasks' => $user->inProgressTasks()->count(),
            'completed_tasks' => $completedTasks,
            'completion_rate' => $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100, 1) : 0,
        ];
        
        return view('client.profile.statistics', compact('statistics'));
    }
}