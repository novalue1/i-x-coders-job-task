<?php
declare(strict_types=1);

namespace App\Http\Requests\Api\V1\User;

use App\Http\Requests\Api\V1\BaseApiV1Request;
use App\Models\User;
use App\Enums\UserStatusEnum;

class UpdateStatusRequest extends BaseApiV1Request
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
            'status' => [
                'required',
                'string',
                'in:' . implode(',', UserStatusEnum::values()),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'User status is required.',
            'status.string' => 'User status must be a string.',
            'status.in' => 'User status must be one of: ' . implode(', ', UserStatusEnum::values()),
        ];
    }

    public function attributes(): array
    {
        return [
            'status' => 'user status',
        ];
    }
}
