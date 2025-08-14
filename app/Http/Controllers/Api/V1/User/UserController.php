<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\User;

use App\Http\Controllers\Api\V1\BaseApiV1Controller;
use App\Http\Requests\Api\V1\User\CreateUserRequest;
use App\Http\Requests\Api\V1\User\UpdateUserRequest;
use App\Http\Requests\Api\V1\User\UpdateRoleRequest;
use App\Http\Requests\Api\V1\User\UpdateStatusRequest;
use App\Http\Resources\Api\V1\User\MinimalUserResource;
use App\Services\User\UserService;
use App\Dtos\User\UserFilterDto;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;

class UserController extends BaseApiV1Controller
{
    public function __construct(
        private readonly UserService $userService
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', User::class);
        
        $filters = UserFilterDto::fromArray($request->all());
        $users = $this->userService->getUsersWithTaskCounts($filters);
        
        return MinimalUserResource::collection($users);
    }

    public function show(User $user): MinimalUserResource
    {
        $this->authorize('view', $user);
        
        return new MinimalUserResource($user);
    }

    public function store(CreateUserRequest $request): MinimalUserResource
    {
        $this->authorize('create', User::class);
        
        $user = $this->userService->createUser($request->validated());
        
        return new MinimalUserResource($user);
    }

    public function update(UpdateUserRequest $request, User $user): MinimalUserResource
    {
        $this->authorize('update', $user);
        
        $updatedUser = $this->userService->updateUser($user->id, $request->validated());
        
        return new MinimalUserResource($updatedUser);
    }

    public function destroy(User $user): JsonResponse
    {
        $this->authorize('delete', $user);
        
        if ($user->id === Auth::id()) {
            return response()->json(['message' => 'You cannot delete your own account'], 403);
        }
        
        $this->userService->deleteUser($user->id);
        
        return response()->json(['message' => 'User deleted successfully'], 204);
    }

    public function updateRole(UpdateRoleRequest $request, User $user): MinimalUserResource
    {
        $this->authorize('update', $user);
        
        $updatedUser = $this->userService->updateUserRole($user->id, $request->validated('role'));
        
        return new MinimalUserResource($updatedUser);
    }

    public function updateStatus(UpdateStatusRequest $request, User $user): MinimalUserResource
    {
        $this->authorize('update', $user);
        
        $updatedUser = $this->userService->updateUserStatus($user->id, $request->validated('status'));
        
        return new MinimalUserResource($updatedUser);
    }

    public function userTasks(Request $request, User $user): JsonResponse
    {
        $this->authorize('view', $user);
        
        $tasks = $user->tasks()->with('user')->paginate(15);
        
        return response()->json($tasks);
    }

    public function userStatistics(User $user): JsonResponse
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
        
        return response()->json($statistics);
    }

    public function statistics(): JsonResponse
    {
        $this->authorize('viewAny', User::class);
        
        $statistics = $this->userService->getUsersStatistics();
        
        return response()->json($statistics);
    }

    public function me(): MinimalUserResource
    {
        return new MinimalUserResource(Auth::user());
    }

    public function updateProfile(Request $request): MinimalUserResource
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
        ]);
        
        $updatedUser = $this->userService->updateUser($user->id, $request->validated());
        
        return new MinimalUserResource($updatedUser);
    }

    public function myTasks(Request $request): JsonResponse
    {
        $user = Auth::user();
        $tasks = $user->tasks()->with('user')->paginate(15);
        
        return response()->json($tasks);
    }

    public function myStatistics(): JsonResponse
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
        
        return response()->json($statistics);
    }
}
