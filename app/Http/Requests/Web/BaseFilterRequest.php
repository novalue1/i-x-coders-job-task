<?php

declare(strict_types=1);

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;

class BaseFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:255'],
            'sort_by' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['nullable', 'string', 'in:' . implode(',', \App\Enums\SortOrderEnum::values())],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
            'cursor' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'search.string' => 'Search term must be a string.',
            'search.max' => 'Search term cannot exceed 255 characters.',
            'sort_by.string' => 'Sort field must be a string.',
            'sort_by.max' => 'Sort field cannot exceed 100 characters.',
            'sort_order.string' => 'Sort order must be a string.',
            'sort_order.in' => 'Sort order must be one of: ' . implode(', ', \App\Enums\SortOrderEnum::values()),
            'per_page.integer' => 'Per page must be a number.',
            'per_page.min' => 'Per page must be at least 1.',
            'per_page.max' => 'Per page cannot exceed 100.',
            'cursor.string' => 'Cursor must be a string.',
        ];
    }

    
    public function attributes(): array
    {
        return [
            'search' => 'search term',
            'sort_by' => 'sort field',
            'sort_order' => 'sort order',
            'per_page' => 'per page',
            'cursor' => 'cursor',
        ];
    }
}
