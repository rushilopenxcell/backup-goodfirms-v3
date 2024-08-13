<?php

namespace App\Http\Requests\Review;

use Illuminate\Foundation\Http\FormRequest;

class ServiceRatingForm extends FormRequest
{
    public function attributes(): array
    {
        return [
            'ability' => 'scheduling and timing',
            'reliability' => 'communication'
        ];
    }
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
            'category_id' => 'sometimes|required|array',
            'category_id.*' => 'sometimes|required|exists:categories,id',
            'conclusion' => 'sometimes|required|string|max:100',
            'feedback_summary' => 'sometimes|required|string|max:1000',
            'strength' => 'sometimes|required|string|max:500',
            'weakness' => 'sometimes|required|string|max:500',
            'quality' => 'sometimes|required|numeric|between:1,5',
            'ability' => 'sometimes|required|numeric|between:1,5',
            'reliability' => 'sometimes|required|numeric|between:1,5',
            'overall' => 'sometimes|required|numeric|between:1,5',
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
            'quality.between' => 'Invalid rating value.',
            'ability.between' => 'Invalid rating value.',
            'reliability.between' => 'Invalid rating value.',
            'overall.between' => 'Invalid rating value.',
        ];
    }
}
