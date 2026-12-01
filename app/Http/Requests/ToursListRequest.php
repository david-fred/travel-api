<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ToursListRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'priceFrom' => 'nullable|numeric',
            'priceTo' => 'nullable|numeric',
            'dateFrom' => 'nullable|date',
            'dateTo' => 'nullable|date',
            'sortBy' => 'nullable|in:price,starting_date',
            'sortOrder' => 'nullable|in:asc,desc',

        ];

    }

    public function messages(): array
    {
        return [
            'priceFrom.numeric' => 'Price from must be a number',
            'priceTo.numeric' => 'Price to must be a number',
            'dateFrom.date' => 'Date from must be a date',
            'dateTo.date' => 'Date to must be a date',
            'sortBy.in' => 'Sort by must be price or starting_date',
            'sortOrder.in' => 'Sort order must be asc or desc',
        ];
    }
}
