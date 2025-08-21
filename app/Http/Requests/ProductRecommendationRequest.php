<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRecommendationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'limit'     => ['sometimes', 'integer', 'min:1', 'max:50'],
            'max_price' => ['sometimes', 'numeric', 'gt:0'],
            'color'     => ['sometimes', 'string', 'max:50'],
        ];
    }
}
