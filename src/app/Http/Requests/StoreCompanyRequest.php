<?php

declare (strict_types=1);

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreCompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'    => ['required', 'string', 'max:256'],
            'edrpou'  => ['required', 'string', 'max:10'],
            'address' => ['required', 'string'],
        ];
    }

    /**
     * Return validation errors as JSON
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'status'  => 'validation_errors',
                'errors'  => $validator->errors(),
            ], 422)
        );
    }
}
