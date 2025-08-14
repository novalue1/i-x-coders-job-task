<?php

declare(strict_types=1);

namespace App\Http\Requests\Web;

use App\Enums\UserRoleEnum;
use App\Enums\UserStatusEnum;

class UserFilterRequest extends BaseFilterRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'role' => ['nullable', 'string', 'in:' . implode(',', UserRoleEnum::values())],
            'status' => ['nullable', 'string', 'in:' . implode(',', UserStatusEnum::values())],
            'verified' => ['nullable', 'boolean'],
        ]);
    }
    
    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'role.string' => 'Role must be a string.',
            'role.in' => 'Role must be one of: ' . implode(', ', UserRoleEnum::values()),
            'status.string' => 'Status must be a string.',
            'status.in' => 'Status must be one of: ' . implode(', ', UserStatusEnum::values()),
            'verified.boolean' => 'Verified must be a boolean value.',
        ]);
    }
    
    public function attributes(): array
    {
        return array_merge(parent::attributes(), [
            'role' => 'user role',
            'status' => 'user status',
            'verified' => 'verification status',
        ]);
    }
}
