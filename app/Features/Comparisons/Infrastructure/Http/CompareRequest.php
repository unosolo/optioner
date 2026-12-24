<?php

namespace App\Features\Comparisons\Infrastructure\Http;

use Illuminate\Foundation\Http\FormRequest;

class CompareRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Route authentication is enforced in api.php.
    }

    public function rules(): array
    {
        return [
            'need' => ['required', 'string', 'min:5', 'max:500'],
            'options' => ['required', 'array', 'min:2', 'max:3'],
            'options.*.name' => ['required', 'string', 'max:100'],
            'options.*.specs' => ['sometimes', 'array'],
        ];
    }
}
