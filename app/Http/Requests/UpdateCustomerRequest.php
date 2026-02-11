<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCustomerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $method = $this->method();
        if ($method === 'PUT') {
            return [
                'name' => ['required', 'string', 'max:255'],
                'type' => ['required', 'string', Rule::in(['I', 'B', 'i', 'b'])],
                'email' => ['required', 'email'],
                'address' => ['required', 'string', 'max:255'],
                'city' => ['required', 'string', 'max:255'],
                'state' => ['required', 'string', 'max:255'],
                'postalCode' => ['required', 'string', 'max:255'],
            ];
        } else {
            return [
                'name' => ['sometimes', 'string', 'max:255'],
                'type' => ['sometimes', 'string', Rule::in(['I', 'B', 'i', 'b'])],
                'email' => ['sometimes', 'email'],
                'address' => ['sometimes', 'string', 'max:255'],
                'city' => ['sometimes', 'string', 'max:255'],
                'state' => ['sometimes', 'string', 'max:255'],
                'postalCode' => ['sometimes', 'string', 'max:255'],
            ];
        }
    }

    protected function prepareForValidation()
    {
        if ($this->postalCode) {
            $this->merge([
                'postal_code' => $this->postalCode,
            ]);
        }
    }
}
