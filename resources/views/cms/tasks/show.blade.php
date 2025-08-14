<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Task Details') }}
            </h2>
            <div class="flex space-x-3">
                @can('update', $task)
                    <a href="{{ route('tasks.edit', $task) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-md transition duration-150 ease-in-out">
                        Edit Task
                    </a>
                @endcan
                <a href="{{ route('tasks.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-medium py-2 px-4 rounded-md transition duration-150 ease-in-out">
                    Back to Tasks
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Task Header -->
                    <div class="border-b border-gray-200 pb-4 mb-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h1 class="text-2xl font-bold text-gray-900">{{ $task->title }}</h1>
                                <p class="text-sm text-gray-500 mt-1">Created by {{ $task->user->name }} on {{ $task->created_at->format('M d, Y \a\t g:i A') }}</p>
                            </div>
                            <div class="flex items-center space-x-3">
                                <span class="px-3 py-1 text-sm font-medium rounded-full 
                                    @if($task->status->value === 'completed') bg-green-100 text-green-800
                                    @elseif($task->status->value === 'in-progress') bg-blue-100 text-blue-800
                                    @else bg-yellow-100 text-yellow-800 @endif">
                                    {{ $task->status->label() }}
                                </span>
                                @can('update', $task)
                                    <form method="POST" action="{{ route('tasks.update-status', $task) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="text-sm border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                                            @foreach(\App\Enums\TaskStatusEnum::options() as $value => $label)
                                                <option value="{{ $value }}" {{ $task->status->value === $value ? 'selected' : '' }}>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    </div>

                    <!-- Task Description -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Description</h3>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-gray-700 whitespace-pre-wrap">{{ $task->description }}</p>
                        </div>
                    </div>

                    <!-- Task Details -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Task Information</h3>
                            <dl class="space-y-3">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Status</dt>
                                    <dd class="text-sm text-gray-900">{{ $task->status->label() }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Created</dt>
                                    <dd class="text-sm text-gray-900">{{ $task->created_at->format('M d, Y \a\t g:i A') }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
                                    <dd class="text-sm text-gray-900">{{ $task->updated_at->format('M d, Y \a\t g:i A') }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Assigned To</dt>
                                    <dd class="text-sm text-gray-900">{{ $task->user->name }}</dd>
                                </div>
                            </dl>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Quick Actions</h3>
                            <div class="space-y-3">
                                @can('update', $task)
                                    @if($task->status->value !== 'completed')
                                        <form method="POST" action="{{ route('tasks.update-status', $task) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="completed">
                                            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-md transition duration-150 ease-in-out">
                                                Mark as Completed
                                            </button>
                                        </form>
                                    @endif

                                    @if($task->status->value === 'pending')
                                        <form method="POST" action="{{ route('tasks.update-status', $task) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="in-progress">
                                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md transition duration-150 ease-in-out">
                                                Start Task
                                            </button>
                                        </form>
                                    @endif
                                @endcan

                                @can('delete', $task)
                                    <form method="POST" action="{{ route('tasks.destroy', $task) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-md transition duration-150 ease-in-out" onclick="return confirm('Are you sure you want to delete this task?')">
                                            Delete Task
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    </div>

                    <!-- Task History -->
                    <div class="border-t border-gray-200 pt-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Task History</h3>
                        <div class="space-y-3">
                            <div class="flex items-center space-x-3">
                                <div class="flex-shrink-0">
                                    <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm text-gray-900">Task created</p>
                                    <p class="text-xs text-gray-500">{{ $task->created_at->format('M d, Y \a\t g:i A') }}</p>
                                </div>
                            </div>
                            @if($task->updated_at->gt($task->created_at))
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0">
                                        <div class="w-2 h-2 bg-green-600 rounded-full"></div>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm text-gray-900">Task updated</p>
                                        <p class="text-xs text-gray-500">{{ $task->updated_at->format('M d, Y \a\t g:i A') }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
