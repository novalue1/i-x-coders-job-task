<?php
declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

abstract class BaseRequest extends FormRequest
{
    protected function getCommonRules(): array
    {
        return [
        ];
    }

    protected function getCommonMessages(): array
    {
        return [
            'required' => 'The :attribute field is required.',
            'string' => 'The :attribute must be a string.',
            'email' => 'The :attribute must be a valid email address.',
            'max' => 'The :attribute may not be greater than :max characters.',
            'min' => 'The :attribute must be at least :min characters.',
            'integer' => 'The :attribute must be an integer.',
            'boolean' => 'The :attribute field must be true or false.',
            'array' => 'The :attribute must be an array.',
            'exists' => 'The selected :attribute is invalid.',
            'unique' => 'The :attribute has already been taken.',
            'in' => 'The selected :attribute is invalid.',
        ];
    }

    public function getSanitizedInput(): array
    {
        $input = $this->validated();
        
        array_walk_recursive($input, function (&$value) {
            if (is_string($value)) {
                $value = trim($value);
                $value = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
            }
        });

        return $input;
    }

    public function getPaginationParams(): array
    {
        return [
            'page' => (int) $this->query('page', 1),
            'per_page' => min((int) $this->query('per_page', 15), 100),
            'sort_by' => $this->query('sort_by', 'created_at'),
            'sort_order' => in_array($this->query('sort_order'), ['asc', 'desc']) 
                ? $this->query('sort_order') 
                : 'desc',
        ];
    }

    public function getSearchParams(): array
    {
        return [
            'search' => $this->query('search', ''),
            'filters' => $this->query('filters', []),
        ];
    }
}