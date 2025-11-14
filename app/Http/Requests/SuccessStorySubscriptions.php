<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SuccessStorySubscriptions extends FormRequest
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
            'organization'         => 'required',
            'company_profile_id'   => 'required_if:organization,==,company',
            'software_id'          => 'required_if:organization,==,software',
            'fullName'             => 'required',
            'email'                => ['required', 'email', 'unique:success_story_subscriptions'],
            'website'              => 'required|url',
            'phone'                => 'nullable|regex:/^[+1-9]{2,}[0-9-\s]+$/i',
            'message'              => 'required'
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
            "company_profile_id.required_if"    => 'Please select company when organization is company.',
            "software_id.required_if"           => 'Please select software when organization is software.',
            "fullName.required"                 => 'Please enter full name',
            "email.required"                    => 'Please enter your email address',
            "email.email"                       => 'Please enter valid email address',
            'email.unique'                      => 'You’ve already applied for a success story with Goodfirms.',
            "email.regex"                       => 'Please enter valid email',
            "website.required"                  => 'Please enter website',
            "website.url"                       => 'Please enter a valid URL',
            "phone.regex"                       => 'Please enter valid contact no',
            "message.required"                  => 'Please enter message'
        ];
    }
}
