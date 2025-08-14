<?php
declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Web\BaseWebController;
use App\Http\Requests\Web\CreateUserRequest;
use App\Http\Requests\Web\UpdateUserRequest;
use App\Http\Requests\Web\UserFilterRequest;
use App\Http\Requests\Web\UpdateRoleRequest;
use App\Http\Requests\Web\UpdateStatusRequest;
use App\Models\User;
use App\Services\User\UserService;
use App\Enums\UserRoleEnum;
use App\Dtos\User\UserFilterDto;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class CmsUserController extends BaseWebController
{
    public function __construct(private readonly UserService $userService) {}

    public function index(UserFilterRequest $request): View
    {
        $this->authorize('viewAny', User::class);
        $filters = UserFilterDto::fromArray($request->validated());
        $users = $this->userService->getUsersWithTaskCounts($filters);
        $roleOptions = User::getRoleOptions();
        $statistics = $this->userService->getUsersStatistics();
        
        return view('cms.users.index', [
            'users' => $users,
            'roleOptions' => $roleOptions,
            'statistics' => $statistics,
            'filters' => $filters->toArray(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', User::class);
        $roleOptions = User::getRoleOptions();
        return view('cms.users.create', compact('roleOptions'));
    }

    public function store(CreateUserRequest $request): RedirectResponse
    {
        $this->authorize('create', User::class);
        $this->userService->createUser($request->getValidatedData());
        return redirect()->route('cms.users.index')->with('success', 'User created successfully!');
    }

    public function show(User $user): View
    {
        $this->authorize('view', $user);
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
        
        return view('cms.users.show', compact('user', 'statistics'));
    }

    public function edit(User $user): View
    {
        $this->authorize('update', $user);
        $roleOptions = User::getRoleOptions();
        return view('cms.users.edit', compact('user', 'roleOptions'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);
        $this->userService->updateUser($user->id, $request->getValidatedData());
        return redirect()->route('cms.users.index')->with('success', 'User updated successfully!');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);
        if ($user->id === Auth::id()) {
            return redirect()->route('cms.users.index')->with('error', 'You cannot delete your own account!');
        }
        
        $this->userService->deleteUser($user->id);
        return redirect()->route('cms.users.index')->with('success', 'User deleted successfully!');
    }

    public function toggleRole(User $user): RedirectResponse
    {
        $this->authorize('update', $user);
        if ($user->id === Auth::id()) {
            return redirect()->route('cms.users.index')->with('error', 'You cannot change your own role!');
        }
        
        $updatedUser = $this->userService->toggleUserRole($user->id);
        $roleLabel = $updatedUser->role->isAdmin() ? 'Admin' : 'User';
        return redirect()->route('cms.users.index')->with('success', "User role changed to {$roleLabel} successfully!");
    }

    public function statistics(): View
    {
        $this->authorize('viewAny', User::class);
        $statistics = $this->userService->getUsersStatistics();
        $recentUsers = $this->userService->getRecentUsers(10);
        
        return view('cms.users.statistics', compact('statistics', 'recentUsers'));
    }

    public function userTasks(User $user): View
    {
        $this->authorize('view', $user);
        $tasks = $user->tasks()->with('user')->latest()->paginate(15);
        
        return view('cms.users.tasks', compact('user', 'tasks'));
    }

    public function userStatistics(User $user): View
    {
        $this->authorize('view', $user);
        $totalTasks = $user->tasks()->count();
        $completedTasks = $user->completedTasks()->count();
        $statistics = [
            'total_tasks' => $totalTasks,
            'pending_tasks' => $user->pendingTasks()->count(),
            'in_progress_tasks' => $user->inProgressTasks()->count(),
            'completed_tasks' => $completedTasks,
            'completion_rate' => $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100, 1) : 0,
        ];
        
        return view('cms.users.user-statistics', compact('user', 'statistics'));
    }

    public function updateRole(UpdateRoleRequest $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);
        $updatedUser = $this->userService->updateUserRole($user->id, $request->validated('role'));
        return redirect()->back()->with('success', 'User role updated successfully!');
    }

    public function updateStatus(UpdateStatusRequest $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);
        $updatedUser = $this->userService->updateUserStatus($user->id, $request->validated('status'));
        return redirect()->back()->with('success', 'User status updated successfully!');
    }
}