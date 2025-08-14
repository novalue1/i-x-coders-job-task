<?php
declare(strict_types=1);

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Symfony\Component\HttpFoundation\Response;

abstract class BaseApiV1Request extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            response()->validationError(
                $this->formatValidationErrors($validator->errors()->toArray()),
                'Validation failed'
            )
        );
    }

    protected function failedAuthorization(): void
    {
        throw new HttpResponseException(
            response()->forbidden('This action is unauthorized.')
        );
    }

    private function formatValidationErrors(array $errors): array
    {
        $formatted = [];
        
        foreach ($errors as $field => $messages) {
            $formatted[$field] = is_array($messages) ? $messages : [$messages];
        }
        
        return $formatted;
    }
}
