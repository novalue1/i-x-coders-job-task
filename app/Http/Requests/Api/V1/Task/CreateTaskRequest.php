<?php
declare(strict_types=1);

namespace App\Http\Requests\Api\V1\Task;

use App\Http\Requests\Api\V1\BaseApiV1Request;
use App\Models\Task;
use App\Enums\TaskStatusEnum;

class CreateTaskRequest extends BaseApiV1Request
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'max:255',
                'min:3',
            ],
            'description' => [
                'required',
                'string',
                'max:5000',
                'min:10',
            ],
            'status' => [
                'sometimes',
                'string',
                'in:' . implode(',', TaskStatusEnum::values()),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Task title is required.',
            'title.string' => 'Task title must be a string.',
            'title.max' => 'Task title cannot exceed 255 characters.',
            'title.min' => 'Task title must be at least 3 characters.',
            'description.required' => 'Task description is required.',
            'description.string' => 'Task description must be a string.',
            'description.max' => 'Task description cannot exceed 5000 characters.',
            'description.min' => 'Task description must be at least 10 characters.',
            'status.string' => 'Task status must be a string.',
            'status.in' => 'Task status must be one of: ' . implode(', ', TaskStatusEnum::values()),
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'task title',
            'description' => 'task description',
            'status' => 'task status',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'title' => trim($this->title ?? ''),
            'description' => trim($this->description ?? ''),
            'status' => $this->status ?? TaskStatusEnum::PENDING->value,
            'user_id' => auth()->id(),
        ]);
    }

    public function getValidatedData(): array
    {
        $validated = $this->validated();
        
        return array_merge($validated, [
            'user_id' => auth()->id(),
            'status' => $validated['status'] ?? TaskStatusEnum::PENDING->value,
        ]);
    }
}