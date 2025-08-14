<?php

declare(strict_types=1);

namespace App\Http\Requests\Web;

use App\Http\Requests\BaseWebRequest;
use App\Enums\TaskStatusEnum;

class UpdateTaskStatusRequest extends BaseWebRequest
{
    public function authorize(): bool
    {
        $task = $this->route('task');
        return auth()->check() && (auth()->user()->isAdmin() || $task->user_id === auth()->id());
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
