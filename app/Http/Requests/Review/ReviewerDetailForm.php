<?php

namespace App\Http\Requests\Review;

use Illuminate\Foundation\Http\FormRequest;

class ReviewerDetailForm extends FormRequest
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
            'client_name' => 'required|string|max:50',
            'client_company_name' => 'required|string|max:150',
            'position' => 'required|string|max:100',
            'location' => 'required',
            'client_company_website' => 'nullable|url|max:150',
            'client_email' => 'required|email|regex:/^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i|max:150',
            'client_profile_link' => 'nullable|url',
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
            'client_company_website.url' => 'Please enter valid website url.',
            'client_email.email' => 'Email format is invalid.',
            'client_email.regex' => 'Email format is invalid.'
        ];
    }

  }
