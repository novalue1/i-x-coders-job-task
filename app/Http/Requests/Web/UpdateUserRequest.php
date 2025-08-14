<?php

declare(strict_types=1);

namespace App\Http\Requests\Web;

use App\Http\Requests\BaseWebRequest;
use App\Models\User;
use App\Enums\UserRoleEnum;
use App\Enums\UserStatusEnum;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends BaseWebRequest
{
    public function authorize(): bool
    {
        $user = $this->route('user');
        $currentUser = Auth::user();
        return Auth::check() && ($currentUser instanceof User && $currentUser->isAdmin() || Auth::id() === $user->id);
    }

    public function rules(): array
    {
        $user = $this->route('user');
        
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'min:2',
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
            'role' => [
                'required',
                'string',
                Rule::in(UserRoleEnum::values()),
            ],
            'status' => [
                'required',
                'string',
                Rule::in(UserStatusEnum::values()),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'User name is required.',
            'name.string' => 'User name must be a string.',
            'name.max' => 'User name cannot exceed 255 characters.',
            'name.min' => 'User name must be at least 2 characters.',
            'email.required' => 'Email address is required.',
            'email.string' => 'Email address must be a string.',
            'email.email' => 'Please provide a valid email address.',
            'email.max' => 'Email address cannot exceed 255 characters.',
            'email.unique' => 'This email address is already in use.',
            'password.string' => 'Password must be a string.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
            'role.required' => 'User role is required.',
            'role.string' => 'User role must be a string.',
            'role.in' => 'User role must be one of: ' . implode(', ', UserRoleEnum::values()),
            'status.required' => 'User status is required.',
            'status.string' => 'User status must be a string.',
            'status.in' => 'User status must be one of: ' . implode(', ', UserStatusEnum::values()),
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'user name',
            'email' => 'email address',
            'password' => 'password',
            'role' => 'user role',
            'status' => 'user status',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim($this->name ?? ''),
            'email' => strtolower(trim($this->email ?? '')),
        ]);
    }

    public function getValidatedData(): array
    {
        $validated = $this->validated();
        
        if (empty($validated['password'])) {
            unset($validated['password']);
        }
        
        return $validated;
    }
}
