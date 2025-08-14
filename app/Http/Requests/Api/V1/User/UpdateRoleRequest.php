<?php
declare(strict_types=1);

namespace App\Http\Requests\Api\V1\User;

use App\Http\Requests\Api\V1\BaseApiV1Request;
use App\Models\User;
use App\Enums\UserRoleEnum;

class UpdateRoleRequest extends BaseApiV1Request
{
    public function authorize(): bool
    {
        $user = $this->route('user');
        
        return auth()->check() && 
               ($user->id !== auth()->id()) && 
               auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'role' => [
                'required',
                'string',
                'in:' . implode(',', UserRoleEnum::values()),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'role.required' => 'User role is required.',
            'role.string' => 'User role must be a string.',
            'role.in' => 'User role must be one of: ' . implode(', ', UserRoleEnum::values()),
        ];
    }

    public function attributes(): array
    {
        return [
            'role' => 'user role',
        ];
    }
}
