<?php
declare(strict_types=1);

namespace App\Http\Requests\Api\V1\Task;

use App\Http\Requests\Api\V1\BaseApiV1Request;
use App\Models\Task;
use App\Enums\TaskStatusEnum;

class UpdateTaskStatusRequest extends BaseApiV1Request
{
    public function authorize(): bool
    {
        $task = $this->route('task');
        
        return auth()->check() && 
               ($task->user_id === auth()->id() || auth()->user()->isAdmin());
    }

    public function rules(): array
    {
        return [
            'status' => [
                'required',
                'string',
                'in:' . implode(',', TaskStatusEnum::values()),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Task status is required.',
            'status.string' => 'Task status must be a string.',
            'status.in' => 'Task status must be one of: ' . implode(', ', TaskStatusEnum::values()),
        ];
    }

    public function attributes(): array
    {
        return [
            'status' => 'task status',
        ];
    }
}
