<?php

namespace App\Http\Requests\Review;

use Illuminate\Foundation\Http\FormRequest;

class SoftwareRatingForm extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => '    required|string|max:100',
            'summary' => '  required|string|max:1000',
            'strength' => ' required|string|max:500',
            'weakness' => ' required|string|max:500',
            'ease_of_use' => '  required|numeric|between:1,5',
            'features_functionality' => '   required|numeric|between:1,5',
            'customer_support' => ' required|numeric|between:1,5',
            'overall' => '  required|numeric|between:1,5',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'required' => 'This field is required.',
            'ease_of_use.between' => 'Invalid rating value.',
            'features_functionality.between' => 'Invalid rating value.',
            'customer_support.between' => 'Invalid rating value.',
            'overall.between' => 'Invalid rating value.',
        ];
    }
}
