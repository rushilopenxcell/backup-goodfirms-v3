<?php

namespace App\Http\Requests\Review;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SoftwareUsageForm extends FormRequest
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
        $data = $this->request->all();
        return [
            'category_id' => 'required|array',
            'category_id.*' => 'required|exists:mongodb.software-category,_id',
            'use_in_time' => 'sometimes|required|numeric|min:0',
            'use_time_format' => 'sometimes|required|string',
            'software_pricing' =>  'required|string',
            'frequent_use' => 'sometimes|required|string',
            'is_integrated' => 'required|string',
            'integrate_software' => 'required_if:is_integrated,yes|array',
            'switched_from' =>  'required|string',
            'used_software' => 'required_if:switched_from,yes|array',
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
            'required' => 'This field is required.'
        ];
    }
}
