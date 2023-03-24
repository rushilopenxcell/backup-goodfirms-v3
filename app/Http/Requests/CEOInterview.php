<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CEOInterview extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'email' => [
                'required',
                'email',
                'unique:ceo_interviews'
            ]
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
            'email.required' => 'Please enter your email address',
            'email.email' => 'Please enter valid email address',
            'email.unique' => 'We’ve already received your request once. If you haven\'t heard back from us, or for changes or updates in the interview you can write to us at: swadha@goodfirms.com'
        ];
    }
}
