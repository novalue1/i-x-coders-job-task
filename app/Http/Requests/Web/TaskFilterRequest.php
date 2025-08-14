<?php

declare(strict_types=1);

namespace App\Http\Requests\Web;

use App\Enums\TaskStatusEnum;
use App\Enums\TaskPriorityEnum;

class TaskFilterRequest extends BaseFilterRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'status' => ['nullable', 'string', 'in:' . implode(',', TaskStatusEnum::values())],
            'priority' => ['nullable', 'string', 'in:' . implode(',', TaskPriorityEnum::values())],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);
    }

    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'status.string' => 'Status must be a string.',
            'status.in' => 'Status must be one of: ' . implode(', ', TaskStatusEnum::values()),
            'priority.string' => 'Priority must be a string.',
            'priority.in' => 'Priority must be one of: ' . implode(', ', TaskPriorityEnum::values()),
            'user_id.integer' => 'User ID must be a number.',
            'user_id.exists' => 'Selected user does not exist.',
            'date_from.date' => 'Date from must be a valid date.',
            'date_to.date' => 'Date to must be a valid date.',
            'date_to.after_or_equal' => 'Date to must be after or equal to date from.',
        ]);
    }

    public function attributes(): array
    {
        return array_merge(parent::attributes(), [
            'status' => 'task status',
            'priority' => 'task priority',
            'user_id' => 'user',
            'date_from' => 'start date',
            'date_to' => 'end date',
        ]);
    }
}
