<?php
declare(strict_types=1);


namespace App\Http\Requests\Api\V1\Task;

use App\Http\Requests\Api\V1\BaseApiV1Request;
use App\Models\Task;
use App\Enums\TaskStatusEnum;

class BulkUpdateTaskStatusRequest extends BaseApiV1Request
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'task_ids' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],
            'task_ids.*' => [
                'required',
                'integer',
                'exists:tasks,id',
            ],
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
            'task_ids.required' => 'Task IDs are required.',
            'task_ids.array' => 'Task IDs must be an array.',
            'task_ids.min' => 'At least one task ID is required.',
            'task_ids.max' => 'Maximum 100 tasks can be updated at once.',
            'task_ids.*.required' => 'Each task ID is required.',
            'task_ids.*.integer' => 'Each task ID must be an integer.',
            'task_ids.*.exists' => 'One or more tasks do not exist.',
            'status.required' => 'Status is required.',
            'status.string' => 'Status must be a string.',
            'status.in' => 'Status must be one of: ' . implode(', ', TaskStatusEnum::values()),
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $taskIds = $this->input('task_ids', []);
            $userId = auth()->id();
            $isAdmin = auth()->user()->isAdmin();

            if (!$isAdmin) {
                $userTaskIds = Task::whereIn('id', $taskIds)
                    ->where('user_id', $userId)
                    ->pluck('id')
                    ->toArray();

                $invalidTaskIds = array_diff($taskIds, $userTaskIds);

                if (!empty($invalidTaskIds)) {
                    $validator->errors()->add(
                        'task_ids',
                        'You can only update your own tasks. Invalid task IDs: ' . implode(', ', $invalidTaskIds)
                    );
                }
            }
        });
    }
}