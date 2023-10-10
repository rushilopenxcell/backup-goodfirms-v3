<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ResearchPartner extends FormRequest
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
     * @return array
     */
    public function rules(): array
    {
        return [
            'is_registered' => [
                'required',
                'boolean'
            ],
            'organization_type' => [
                'bail',
                'required_if:is_registered,1',
                Rule::when($this->input('is_registered') == 1, Rule::in(['company', 'software'])),
                Rule::when($this->input('is_registered') == 0, Rule::in([null]))
            ],
            'company_profile_id' => [
                'required_if:organization_type,company',
                Rule::when($this->input('organization_type') !== 'company', Rule::in([null])),
                Rule::when($this->input('organization_type') === 'company', 'exists:company_profiles,id')
            ],
            'software_id' => [
                'required_if:organization_type,software',
                Rule::when($this->input('organization_type') !== 'software', Rule::in([null])),
                Rule::when($this->input('organization_type') === 'software', 'exists:mongodb.softwares,_id')
            ],
            'name' => [
                'required',
                'string',
                'max:50'
            ],
            'email' => [
                'required',
                'email',
                'unique:research_partners,email'
            ],
            'website' => [
                'required',
                'url',
                'max:150'
            ],
            'alternate_email' => [
                'nullable',
                'email',
                'different:email'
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
            'email.unique' => 'You’ve already applied for our research partner program.'
        ];
    }
}
